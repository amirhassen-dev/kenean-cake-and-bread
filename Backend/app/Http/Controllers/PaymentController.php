<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Payment;
use App\Models\Order;
use App\Models\BranchInventory;
use App\Models\InventoryTransaction;
use App\Models\OrderStatusHistory;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\AppSetting;
use App\Services\RealtimeService;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * List payment transactions and metrics
     */
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || in_array($user->role, ['Customer', 'Super Admin'])) {
            return response()->json(['message' => 'Unauthorized access to payments.'], 403);
        }

        $scopedBranchId = $user->branch_id ?? \App\Models\Branch::where('manager_id', $user->user_id)->value('branch_id');
        if (!$scopedBranchId) {
            return response()->json([
                'payments' => [],
                'summary' => [
                    'online_revenue_today' => 0,
                    'pay_on_pickup_delivery' => 0,
                    'failed_today' => 0,
                    'refunds_this_week' => 0,
                ],
            ]);
        }

        $query = Payment::with(['order.branch', 'order.user'])->latest('created_at');

        if ($scopedBranchId) {
            $query->whereHas('order', function ($q) use ($scopedBranchId) {
                $q->where('branch_id', $scopedBranchId);
            });
        }

        $payments = $query->get()->map(function ($p) {
            $isTest = (bool) ($p->is_test || str_starts_with($p->transaction_reference ?? '', 'TEST-') || str_contains($p->payment_status, 'TEST'));
            return [
                'payment_id' => $p->payment_id,
                'transaction_ref' => $p->transaction_reference ?? '—',
                'order_number' => $p->order ? $p->order->order_number : '—',
                'order_id' => $p->order_id,
                'branch_name' => $p->order?->branch?->branch_name ?? '—',
                'customer_name' => $p->order?->customer_name ?? $p->order?->user?->full_name ?? 'Customer',
                'method' => $p->payment_method,
                'amount' => (float) $p->amount,
                'status' => $p->payment_status,
                'is_test' => $isTest,
                'created_at' => $p->created_at ? $p->created_at->format('H:i') : '—',
                'order_date' => $p->created_at ? $p->created_at->format('Y-m-d H:i') : '—',
                'refund_reason' => $p->refund_reason,
                'refund_amount' => $p->refund_amount ? (float) $p->refund_amount : null,
            ];
        });

        // Real metric calculations from database (scoped by branch for non-Super Admin)
        $today = Carbon::today();
        $week = Carbon::now()->startOfWeek();

        $scopeBranch = function ($q) use ($scopedBranchId) {
            if ($scopedBranchId) {
                $q->whereHas('order', fn ($oq) => $oq->where('branch_id', $scopedBranchId));
            }
            return $q;
        };

        $onlineRevenueToday = (float) $scopeBranch(Payment::whereIn('payment_method', ['Chapa', 'Telebirr'])
            ->where('payment_status', 'Paid')
            ->whereDate('updated_at', $today))
            ->sum('amount');

        $payOnPickupPending = (float) $scopeBranch(Payment::whereIn('payment_method', ['Pay on pickup', 'Pay on delivery'])
            ->where('payment_status', 'Pending'))
            ->sum('amount');

        $failedToday = $scopeBranch(Payment::where('payment_status', 'Failed')
            ->whereDate('updated_at', $today))
            ->count();

        $refundsThisWeek = (float) $scopeBranch(Payment::where('payment_status', 'Refunded')
            ->where('updated_at', '>=', $week))
            ->sum('refund_amount');

        return response()->json([
            'payments' => $payments,
            'summary' => [
                'online_revenue_today' => $onlineRevenueToday,
                'pay_on_pickup_delivery' => $payOnPickupPending,
                'failed_today' => $failedToday,
                'refunds_this_week' => $refundsThisWeek,
            ]
        ]);
    }

    /**
     * Issue refund for an order (Super Admin or Main Branch Manager)
     * Rule: Refunds are issued to the original payment method and recorded on the payment.
     * Reservation is released and order marked Cancelled.
     */
    public function refund(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'reason' => 'required|string|max:500',
        ]);

        $order = Order::with(['items', 'branch'])->where('order_number', $validated['order_number'])->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        $paymentQuery = Payment::where('order_id', $order->order_id);
        if ($request->filled('payment_id')) {
            $payment = $paymentQuery->where('payment_id', $request->input('payment_id'))->first();
        } else {
            $payment = $paymentQuery->orderBy('payment_id', 'desc')->first();
        }

        if (!$payment) {
            return response()->json(['message' => 'No payment record associated with this order.'], 404);
        }

        if ($payment->payment_status === 'Refunded') {
            return response()->json(['message' => 'This payment has already been refunded.'], 422);
        }

        if ((float) $validated['amount'] > (float) $payment->amount) {
            return response()->json([
                'message' => "Refund amount (ETB " . number_format($validated['amount'], 2) . ") cannot exceed the recorded payment amount (ETB " . number_format($payment->amount, 2) . ")."
            ], 422);
        }

        $user = $request->user();
        if (!$user || $user->role === 'Super Admin') {
            return response()->json(['message' => 'Refunds belong exclusively to branch management.'], 403);
        }
        $userBranchId = $user->branch_id ?? \App\Models\Branch::where('manager_id', $user->user_id)->value('branch_id');
        if (!$userBranchId || $order->branch_id != $userBranchId) {
            return response()->json(['message' => 'Access denied: You can only refund orders belonging to your assigned branch.'], 403);
        }

        DB::transaction(function () use ($order, $payment, $validated, $user) {
            $payment->payment_status = 'Refunded';
            $payment->refund_amount = $validated['amount'];
            $payment->refund_reason = $validated['reason'];
            $payment->save();

            // If order was not completed, release reserved stock
            if ($order->order_status !== 'Completed' && $order->order_status !== 'Cancelled') {
                foreach ($order->items as $item) {
                    $inv = BranchInventory::where('branch_id', $order->branch_id)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($inv) {
                        $inv->reserved_quantity = max(0, $inv->reserved_quantity - $item->quantity);
                        $inv->save();
                    }

                    InventoryTransaction::create([
                        'branch_id' => $order->branch_id,
                        'product_id' => $item->product_id,
                        'transaction_type' => 'order_cancelled',
                        'quantity' => 0,
                        'reference_type' => 'Order',
                        'reference_id' => $order->order_id,
                        'reason' => "Order {$order->order_number} refunded ETB {$validated['amount']}: {$validated['reason']}. Released reserved stock.",
                        'created_by' => $user?->user_id,
                    ]);
                }
            }

            $oldStatus = $order->order_status;
            $order->order_status = 'Cancelled';
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->order_id,
                'old_status' => $oldStatus,
                'new_status' => 'Cancelled',
                'changed_by' => $user?->user_id,
                'note' => "Refunded ETB " . number_format($validated['amount'], 0) . " to original payment method ({$payment->payment_method}): {$validated['reason']}",
                'changed_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $user?->user_id,
                'user_name' => $user ? ($user->full_name . ' (' . $user->role . ')') : 'Branch Admin',
                'action' => 'Refund issued',
                'record' => $order->order_number,
                'entity_type' => 'Payment',
                'entity_id' => (string) $payment->payment_id,
                'old_value' => 'ETB ' . number_format($order->total_amount, 0),
                'new_value' => 'Refunded ETB ' . number_format($validated['amount'], 0) . ' (' . $payment->payment_method . ')',
                'created_at' => now(),
            ]);

            $alreadyRefundNotified = Notification::where('branch_id', $order->branch_id)
                ->where('category', 'Orders')
                ->where('title', 'like', "%{$order->order_number}%")
                ->where('title', 'like', '%Refund%')
                ->exists();

            if (!$alreadyRefundNotified) {
                Notification::create([
                    'user_id' => null,
                    'branch_id' => $order->branch_id,
                    'category' => 'Orders',
                    'title' => "Refund Issued: {$order->order_number}",
                    'message' => "Order {$order->order_number} refunded ETB " . number_format($validated['amount'], 0) . ". Reason: {$validated['reason']}",
                    'link' => '/admin/orders',
                ]);
            }
        });

        return response()->json([
            'message' => 'Refund issued successfully and order updated.',
            'payment' => $payment->fresh(),
            'order' => $order->fresh(['items', 'statusHistory']),
        ]);
    }

    /**
     * Signed Webhook callback endpoint
     * Rules:
     * - Gateway confirmations arrive through a signed webhook.
     * - The order is confirmed ONLY on a verified webhook, never on the browser redirect.
     * - Duplicate callbacks are ignored using the transaction reference as an idempotency key.
     */
    public function webhook(Request $request)
    {
        $txRef = $request->input('tx_ref') ?? $request->input('transaction_reference') ?? $request->input('reference');
        $status = $request->input('status') ?? 'success';

        if (!$txRef) {
            return response()->json(['message' => 'Missing transaction reference'], 400);
        }

        // Webhook signature verification (Gateway webhooks are verified by HMAC-SHA256 / secret header)
        $secret = config('services.chapa.webhook_secret') ?: AppSetting::get('webhook_secret');
        if (empty($secret)) {
            return response()->json(['message' => 'Webhook signature verification is not configured.'], 503);
        }
        $signature = $request->header('x-chapa-signature')
            ?? $request->header('chapa-signature')
            ?? $request->header('signature')
            ?? $request->input('secret_hash');

        if (!$signature) {
            return response()->json(['message' => 'Invalid or missing webhook signature.'], 401);
        }

        // Support both direct secret token match and HMAC-SHA256 payload digest with timing-safe hash_equals
        $payload = $request->getContent();
        $expectedHmac = hash_hmac('sha256', $payload, $secret);
        $isValid = hash_equals($secret, $signature) || hash_equals($expectedHmac, $signature);

        if (!$isValid) {
            return response()->json(['message' => 'Invalid or missing webhook signature.'], 401);
        }

        // Find payment record by transaction reference
        $payment = Payment::with('order')->where('transaction_reference', $txRef)->first();
        if (!$payment) {
            return response()->json(['message' => "Transaction reference '{$txRef}' not found"], 404);
        }

        // Idempotency: duplicate callbacks are safely ignored
        if ($payment->payment_status === 'Paid') {
            return response()->json([
                'status' => 'success',
                'message' => 'Payment already processed (duplicate callback ignored)',
            ], 200);
        }

        // Amount & Currency Verification (Master Prompt Section 11)
        $callbackAmount = $request->input('amount') ?? $request->input('data.amount');
        if ($callbackAmount !== null && is_numeric($callbackAmount)) {
            if (abs((float) $callbackAmount - (float) $payment->amount) > 0.01) {
                \Illuminate\Support\Facades\Log::warning("Payment webhook amount mismatch for {$txRef}: expected {$payment->amount}, got {$callbackAmount}");
                return response()->json([
                    'message' => 'Payment amount mismatch: Expected ETB ' . number_format($payment->amount, 2) . ' but received ETB ' . number_format($callbackAmount, 2),
                ], 422);
            }
        }

        $callbackCurrency = $request->input('currency') ?? $request->input('data.currency');
        if ($callbackCurrency !== null && !empty(trim($callbackCurrency))) {
            if (strtoupper(trim($callbackCurrency)) !== 'ETB') {
                \Illuminate\Support\Facades\Log::warning("Payment webhook currency mismatch for {$txRef}: expected ETB, got {$callbackCurrency}");
                return response()->json([
                    'message' => 'Payment currency mismatch: Expected ETB but received ' . strtoupper(trim($callbackCurrency)),
                ], 422);
            }
        }

        DB::transaction(function () use ($payment, $status, $txRef) {
            if (in_array(strtolower($status), ['success', 'paid'])) {
                $payment->payment_status = 'Paid';
                $payment->save();

                $order = $payment->order;
                if ($order && $order->order_status === 'Pending') {
                    $order->order_status = 'Confirmed';
                    $order->save();

                    OrderStatusHistory::create([
                        'order_id' => $order->order_id,
                        'old_status' => 'Pending',
                        'new_status' => 'Confirmed',
                        'changed_by' => null,
                        'note' => "Confirmed via verified payment webhook ({$txRef})",
                        'changed_at' => now(),
                    ]);

                    AuditLog::create([
                        'user_id' => null,
                        'user_name' => 'Payment Gateway',
                        'action' => 'Payment confirmed via webhook',
                        'record' => $order->order_number,
                        'entity_type' => 'Payment',
                        'entity_id' => (string) $payment->payment_id,
                        'old_value' => 'Pending',
                        'new_value' => 'Paid (Confirmed)',
                        'created_at' => now(),
                    ]);

                    $alreadyConfirmedNotified = Notification::where('branch_id', $order->branch_id)
                        ->where('category', 'Orders')
                        ->where('title', 'like', "%{$order->order_number}%")
                        ->where('title', 'like', '%Payment confirmed%')
                        ->exists();

                    if (!$alreadyConfirmedNotified) {
                        Notification::create([
                            'user_id' => null,
                            'branch_id' => $order->branch_id,
                            'category' => 'Orders',
                            'title' => "Payment confirmed for {$order->order_number}",
                            'message' => "Order {$order->order_number} confirmed via {$payment->payment_method} (ETB " . number_format($payment->amount, 0) . ")",
                            'link' => '/admin/orders',
                        ]);
                    }
                }
            } elseif (in_array(strtolower($status), ['failed', 'cancelled'])) {
                $payment->payment_status = 'Failed';
                $payment->save();
            }
        });

        return response()->json([
            'status' => 'handled',
            'order_number' => $payment->order?->order_number,
            'payment_status' => $payment->fresh()->payment_status,
            'order_status' => $payment->order?->fresh()->order_status,
        ]);
    }

    /**
     * Simulate Payment endpoint (TEST MODE ONLY)
     * Supports: Telebirr, CBE Birr, Chapa
     * Actions: success, fail, cancel
     * Statuses: PAID_TEST, FAILED_TEST, CANCELLED_TEST
     */
    public function simulatePayment(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required',
            'payment_method' => 'required|string',
            'action' => 'required|string|in:success,fail,cancel',
            'phone' => 'nullable|string|max:50',
            'account' => 'nullable|string|max:50',
            'card_name' => 'nullable|string|max:100',
            'card_last4' => 'nullable|string|max:4',
            'reason' => 'nullable|string|max:255',
        ]);

        // Normalize payment method
        $rawMethod = $validated['payment_method'];
        $method = match (strtolower(str_replace([' ', '_', '-'], '', $rawMethod))) {
            'telebirr' => 'Telebirr',
            'cbebirr', 'cbe' => 'CBE Birr',
            'chapa', 'card', 'creditcard', 'debitcard' => 'Chapa',
            'cashonpickup', 'cash' => 'CASH_ON_PICKUP',
            default => $rawMethod,
        };

        $orderIdentifier = $validated['order_id'];
        $order = Order::with(['payment', 'branch', 'items'])->where(function ($q) use ($orderIdentifier) {
            if (is_numeric($orderIdentifier)) {
                $q->where('order_id', $orderIdentifier)->orWhere('order_number', $orderIdentifier);
            } else {
                $q->where('order_number', $orderIdentifier);
            }
        })->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        if ($order->order_status === 'Cancelled') {
            return response()->json(['message' => 'This order has already been cancelled.'], 422);
        }

        $payment = Payment::where('order_id', $order->order_id)->latest('payment_id')->first();
        if (!$payment) {
            $payment = Payment::create([
                'order_id' => $order->order_id,
                'payment_method' => $method,
                'amount' => $order->total_amount,
                'payment_status' => 'PENDING',
                'is_test' => true,
            ]);
        }

        $action = $validated['action'];

        if ($action === 'success') {
            // Already paid idempotency
            if (in_array($payment->payment_status, ['PAID_TEST', 'Paid'])) {
                return response()->json([
                    'status' => 'success',
                    'order_number' => $order->order_number,
                    'order_id' => $order->order_id,
                    'payment_status' => $payment->payment_status,
                    'order_status' => $order->order_status,
                    'transaction_reference' => $payment->transaction_reference,
                    'amount' => (float) $order->total_amount,
                    'payment_method' => $payment->payment_method,
                    'is_test' => true,
                    'message' => 'Payment already completed in TEST MODE.',
                ]);
            }

            $prefix = match ($method) {
                'Telebirr' => 'TEST-TEL-',
                'CBE Birr' => 'TEST-CBE-',
                'Chapa' => 'TEST-CHP-',
                default => 'TEST-PAY-',
            };

            $ref = $prefix . strtoupper(bin2hex(random_bytes(4)));

            DB::transaction(function () use ($order, $payment, $method, $ref, $validated) {
                $payment->payment_method = $method;
                $payment->payment_status = 'PAID_TEST';
                $payment->transaction_reference = $ref;
                $payment->is_test = true;
                $payment->test_details = [
                    'phone' => $validated['phone'] ?? null,
                    'account' => $validated['account'] ?? null,
                    'card_name' => $validated['card_name'] ?? null,
                    'card_last4' => $validated['card_last4'] ?? null,
                    'mode' => 'TEST_SIMULATION',
                    'simulated_at' => now()->toIso8601String(),
                ];
                $payment->save();

                if ($order->order_status === 'Pending') {
                    $order->order_status = 'Confirmed';
                    $order->save();

                    OrderStatusHistory::create([
                        'order_id' => $order->order_id,
                        'old_status' => 'Pending',
                        'new_status' => 'Confirmed',
                        'changed_by' => null,
                        'note' => "Simulated {$method} payment successful [TEST MODE - Ref: {$ref}]",
                        'changed_at' => now(),
                    ]);
                }

                AuditLog::create([
                    'user_id' => null,
                    'user_name' => $order->customer_name ?: 'Customer',
                    'action' => 'Simulated test payment succeeded',
                    'record' => $order->order_number,
                    'entity_type' => 'Payment',
                    'entity_id' => (string) $payment->payment_id,
                    'old_value' => 'PENDING',
                    'new_value' => "PAID_TEST via {$method} (Ref: {$ref})",
                    'created_at' => now(),
                ]);

                Notification::create([
                    'user_id' => null,
                    'branch_id' => $order->branch_id,
                    'category' => 'Orders',
                    'title' => "Simulated Payment: {$order->order_number}",
                    'message' => "Order {$order->order_number} marked PAID (TEST) via {$method} (ETB " . number_format($order->total_amount, 0) . ")",
                    'link' => '/admin/orders',
                ]);
            });

            RealtimeService::record('payment.approved', 'Payment', $payment->payment_id, $order->branch_id, null, $order->user_id, null, 'approved');
            RealtimeService::record('order.status_updated', 'Order', $order->order_id, $order->branch_id, null, $order->user_id, null, 'status_updated');

            return response()->json([
                'status' => 'success',
                'order_number' => $order->order_number,
                'order_id' => $order->order_id,
                'payment_status' => 'PAID_TEST',
                'order_status' => $order->fresh()->order_status,
                'transaction_reference' => $ref,
                'amount' => (float) $order->total_amount,
                'payment_method' => $method,
                'is_test' => true,
                'message' => "Simulated {$method} payment successful! Order marked as PAID (TEST).",
            ]);
        }

        if ($action === 'fail') {
            $reason = $validated['reason'] ?? 'Simulated payment failed (Insufficient test balance or declined).';
            $failRef = 'TEST-FAIL-' . strtoupper(bin2hex(random_bytes(3)));

            $payment->payment_method = $method;
            $payment->payment_status = 'FAILED_TEST';
            $payment->is_test = true;
            if (!$payment->transaction_reference || !str_starts_with($payment->transaction_reference, 'TEST-')) {
                $payment->transaction_reference = $failRef;
            }
            $payment->test_details = [
                'reason' => $reason,
                'mode' => 'TEST_SIMULATION',
                'simulated_at' => now()->toIso8601String(),
            ];
            $payment->save();

            OrderStatusHistory::create([
                'order_id' => $order->order_id,
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'changed_by' => null,
                'note' => "Simulated {$method} payment failed [TEST MODE: {$reason}]",
                'changed_at' => now(),
            ]);

            return response()->json([
                'status' => 'failed',
                'order_number' => $order->order_number,
                'order_id' => $order->order_id,
                'payment_status' => 'FAILED_TEST',
                'order_status' => $order->order_status,
                'amount' => (float) $order->total_amount,
                'payment_method' => $method,
                'is_test' => true,
                'reason' => $reason,
                'message' => "Simulated payment failed: {$reason}. You may retry payment.",
            ], 422);
        }

        if ($action === 'cancel') {
            $cancelRef = 'TEST-CANC-' . strtoupper(bin2hex(random_bytes(3)));

            $payment->payment_method = $method;
            $payment->payment_status = 'CANCELLED_TEST';
            $payment->is_test = true;
            if (!$payment->transaction_reference || !str_starts_with($payment->transaction_reference, 'TEST-')) {
                $payment->transaction_reference = $cancelRef;
            }
            $payment->test_details = [
                'mode' => 'TEST_SIMULATION',
                'cancelled_at' => now()->toIso8601String(),
            ];
            $payment->save();

            return response()->json([
                'status' => 'cancelled',
                'order_number' => $order->order_number,
                'order_id' => $order->order_id,
                'payment_status' => 'CANCELLED_TEST',
                'order_status' => $order->order_status,
                'payment_method' => $method,
                'is_test' => true,
                'message' => 'Simulated payment cancelled by customer.',
            ]);
        }

        return response()->json(['message' => 'Invalid action.'], 400);
    }

    /**
     * Save an uploaded receipt image on the private receipts storage disk
     * and return its canonical storage path and temporary signed preview URL.
     */
    private function storeReceiptImage(UploadedFile $file): array
    {
        return app(\App\Services\MediaStorageService::class)->storePrivateReceipt($file);
    }

    /**
     * Stream a temporary signed receipt preview before an Order/Payment exists.
     * Protected by `signed:relative` middleware.
     */
    public function previewReceipt(Request $request)
    {
        $path = (string) $request->query('path', '');
        return app(\App\Services\MediaStorageService::class)->streamPrivateReceipt($path);
    }

    /**
     * Stream a payment's private receipt image via a temporary signed URL.
     * Protected by `signed:relative` middleware.
     */
    public function showReceipt(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        if (!$payment->payment_screenshot) {
            abort(404, 'Receipt image not found.');
        }

        return app(\App\Services\MediaStorageService::class)->streamPrivateReceipt($payment->payment_screenshot);
    }

    /**
     * Upload customer payment receipt screenshot
     */
    public function uploadScreenshot(Request $request)
    {
        $fileKey = null;
        foreach (['screenshot', 'image', 'payment_screenshot', 'file'] as $candidate) {
            if ($request->hasFile($candidate)) {
                $fileKey = $candidate;
                break;
            }
        }

        if (!$fileKey) {
            return response()->json([
                'message' => 'Please select a payment receipt image (JPG, PNG, or WEBP, max 5MB).',
                'errors' => ['screenshot' => ['A payment receipt screenshot file is required.']],
            ], 422);
        }

        $request->validate([
            $fileKey => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $stored = $this->storeReceiptImage($request->file($fileKey));

        return response()->json([
            'url' => $stored['preview_url'],
            'preview_url' => $stored['preview_url'],
            'path' => $stored['path'],
            'message' => 'Payment receipt uploaded successfully.',
        ], 201);
    }

    /**
     * List payment verification queue for Branch Sellers / Cashiers
     */
    public function verifications(Request $request)
    {
        $user = $request->user();
        $scopedBranchId = $user ? $user->branch_id : null;

        $query = Payment::with(['order.branch', 'order.user', 'order.items.product', 'verifier'])
            ->whereNotNull('payment_screenshot');

        if ($scopedBranchId) {
            $query->where(function ($q) use ($scopedBranchId) {
                $q->where('branch_id', $scopedBranchId)
                  ->orWhereHas('order', fn ($oq) => $oq->where('branch_id', $scopedBranchId));
            });
        }

        $allRows = $query->latest('payment_id')->get();

        $pendingCount = $allRows->filter(fn ($p) => $p->payment_status === 'Pending Verification')->count();
        $approvedCount = $allRows->filter(fn ($p) => $p->payment_status === 'Paid')->count();
        $rejectedCount = $allRows->filter(fn ($p) => $p->payment_status === 'Rejected')->count();

        $statusFilter = strtolower($request->query('status', ''));
        if ($statusFilter === 'pending') {
            $allRows = $allRows->filter(fn ($p) => $p->payment_status === 'Pending Verification');
        } elseif ($statusFilter === 'approved') {
            $allRows = $allRows->filter(fn ($p) => $p->payment_status === 'Paid');
        } elseif ($statusFilter === 'rejected') {
            $allRows = $allRows->filter(fn ($p) => $p->payment_status === 'Rejected');
        }

        $verifications = $allRows->values()->map(function ($p) {
            return [
                'payment_id' => $p->payment_id,
                'order_id' => $p->order_id,
                'order_number' => $p->order ? $p->order->order_number : '—',
                'branch_id' => $p->order?->branch_id ?? $p->branch_id,
                'branch_name' => $p->order?->branch?->branch_name ?? '—',
                'customer_name' => $p->order?->customer_name ?? $p->order?->user?->full_name ?? 'Customer',
                'customer_phone' => $p->order?->customer_phone ?? $p->order?->user?->phone ?? '—',
                'method' => $p->payment_method,
                'amount' => (float) $p->amount,
                'payment_status' => $p->payment_status,
                'payment_screenshot' => $p->payment_screenshot,
                'receipt_url' => $p->receipt_url,
                'transaction_reference' => $p->transaction_reference ?? '—',
                'rejection_reason' => $p->rejection_reason,
                'verified_by' => $p->verified_by,
                'verifier_name' => $p->verifier?->full_name,
                'verified_at' => $p->verified_at ? $p->verified_at->format('Y-m-d H:i') : null,
                'created_at' => $p->created_at ? $p->created_at->format('Y-m-d H:i') : '—',
                'items' => $p->order?->items?->map(function ($item) {
                    return [
                        'item_id' => $item->item_id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product_name ?: $item->product?->product_name ?: 'Bakery Item',
                        'quantity' => (int) $item->quantity,
                        'unit_price' => (float) $item->unit_price,
                        'subtotal' => (float) $item->subtotal,
                    ];
                }) ?? [],
            ];
        });

        return response()->json([
            'verifications' => $verifications,
            'summary' => [
                'pending' => $pendingCount,
                'approved' => $approvedCount,
                'rejected' => $rejectedCount,
                'total' => $allRows->count(),
            ],
        ]);
    }

    /**
     * Approve customer payment screenshot (Restricted to Branch Seller)
     */
    public function approve(Request $request, $id)
    {
        $user = $request->user();
        $payment = Payment::with(['order.branch', 'order.user'])->findOrFail($id);

        $targetBranchId = $payment->order?->branch_id ?? $payment->branch_id;
        if ($user->branch_id != $targetBranchId) {
            return response()->json([
                'message' => 'Access denied: You can only verify payments belonging to your assigned branch.'
            ], 403);
        }

        if ($payment->payment_status === 'Paid') {
            return response()->json([
                'message' => 'Payment has already been approved and verified.'
            ], 422);
        }

        $order = $payment->order;

        DB::transaction(function () use ($payment, $order, $user, $targetBranchId) {
            $payment->payment_status = 'Paid';
            $payment->verified_by = $user->user_id;
            $payment->verified_at = now();
            $payment->rejection_reason = null;
            $payment->save();

            $oldOrderStatus = $order ? $order->order_status : 'Pending';
            if ($order) {
                $order->order_status = 'Preparing';
                $order->save();

                OrderStatusHistory::create([
                    'order_id' => $order->order_id,
                    'old_status' => $oldOrderStatus,
                    'new_status' => 'Preparing',
                    'changed_by' => $user->user_id,
                    'note' => "Payment verified & approved by {$user->full_name} ({$user->role}). Status moved to PREPARING.",
                    'changed_at' => now(),
                ]);

                AuditLog::create([
                    'user_id' => $user->user_id,
                    'user_name' => "{$user->full_name} ({$user->role})",
                    'action' => 'Payment approved',
                    'record' => $order->order_number,
                    'entity_type' => 'Payment',
                    'entity_id' => (string) $payment->payment_id,
                    'old_value' => $payment->getOriginal('payment_status') ?? 'Pending Verification',
                    'new_value' => 'PAID (Order status -> PREPARING)',
                    'created_at' => now(),
                ]);

                Notification::create([
                    'user_id' => $order->user_id,
                    'branch_id' => $order->branch_id,
                    'category' => 'Orders',
                    'title' => "Payment Approved: {$order->order_number}",
                    'message' => "Your payment of ETB " . number_format($payment->amount, 0) . " has been verified. Our kitchen is now preparing your order!",
                    'link' => "/orders/{$order->order_number}",
                ]);
            }
        });

        RealtimeService::record('payment.approved', 'Payment', $payment->payment_id, $targetBranchId, null, $order?->user_id, null, 'approved', ['order_id' => $order?->order_id, 'order_number' => $order?->order_number]);
        RealtimeService::record('order.status_updated', 'Order', $order?->order_id, $targetBranchId, null, $order?->user_id, null, 'status_updated', ['status' => 'Preparing', 'order_number' => $order?->order_number]);

        if ($order) {
            \App\Services\MailConfigService::sendGuestOrderAlertIfNeeded(
                $order,
                "Payment Approved: {$order->order_number}",
                'Your payment of ETB ' . number_format((float) $payment->amount, 0) . ' has been verified. Our kitchen is now preparing your order!'
            );
        }

        return response()->json([
            'message' => 'Payment verified & approved successfully. Order moved to Preparing.',
            'payment' => $payment->fresh(['verifier']),
            'order' => $order ? $order->fresh() : null,
        ]);
    }

    /**
     * Reject customer payment screenshot (Restricted to Branch Seller)
     */
    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:3|max:500',
        ]);

        $user = $request->user();
        $payment = Payment::with(['order.branch', 'order.user'])->findOrFail($id);

        $targetBranchId = $payment->order?->branch_id ?? $payment->branch_id;
        if ($user->branch_id != $targetBranchId) {
            return response()->json([
                'message' => 'Access denied: You can only reject payments belonging to your assigned branch.'
            ], 403);
        }

        $order = $payment->order;

        DB::transaction(function () use ($payment, $order, $user, $validated, $targetBranchId) {
            $payment->payment_status = 'Rejected';
            $payment->verified_by = $user->user_id;
            $payment->verified_at = now();
            $payment->rejection_reason = $validated['rejection_reason'];
            $payment->save();

            if ($order) {
                OrderStatusHistory::create([
                    'order_id' => $order->order_id,
                    'old_status' => $order->order_status,
                    'new_status' => $order->order_status,
                    'changed_by' => $user->user_id,
                    'note' => "Payment rejected by {$user->full_name} ({$user->role}). Reason: {$validated['rejection_reason']}",
                    'changed_at' => now(),
                ]);

                AuditLog::create([
                    'user_id' => $user->user_id,
                    'user_name' => "{$user->full_name} ({$user->role})",
                    'action' => 'Payment rejected',
                    'record' => $order->order_number,
                    'entity_type' => 'Payment',
                    'entity_id' => (string) $payment->payment_id,
                    'old_value' => $payment->getOriginal('payment_status') ?? 'Pending Verification',
                    'new_value' => "REJECTED: {$validated['rejection_reason']}",
                    'created_at' => now(),
                ]);

                Notification::create([
                    'user_id' => $order->user_id,
                    'branch_id' => $order->branch_id,
                    'category' => 'Orders',
                    'title' => "Payment Rejected for {$order->order_number}",
                    'message' => "Your payment proof was rejected: {$validated['rejection_reason']}. Please upload a new receipt in your account.",
                    'link' => "/orders/{$order->order_number}",
                ]);
            }
        });

        RealtimeService::record('payment.rejected', 'Payment', $payment->payment_id, $targetBranchId, null, $order?->user_id, null, 'rejected', ['order_id' => $order?->order_id, 'order_number' => $order?->order_number]);
        RealtimeService::record('order.status_updated', 'Order', $order?->order_id, $targetBranchId, null, $order?->user_id, null, 'status_updated', ['status' => $order?->order_status, 'order_number' => $order?->order_number]);

        if ($order) {
            \App\Services\MailConfigService::sendGuestOrderAlertIfNeeded(
                $order,
                "Payment Rejected for {$order->order_number}",
                "Your payment proof was rejected: {$validated['rejection_reason']}. Please upload a new receipt."
            );
        }

        return response()->json([
            'message' => 'Payment marked as rejected. Customer has been notified.',
            'payment' => $payment->fresh(['verifier']),
            'order' => $order ? $order->fresh() : null,
        ]);
    }

    /**
     * Customer re-uploads payment proof after rejection (supports multipart file or URL string)
     */
    public function reuploadProof(Request $request, $id)
    {
        $mediaStorage = app(\App\Services\MediaStorageService::class);
        $fileKey = null;
        foreach (['payment_screenshot', 'screenshot', 'image', 'file'] as $candidate) {
            if ($request->hasFile($candidate)) {
                $fileKey = $candidate;
                break;
            }
        }

        if ($fileKey) {
            $request->validate([
                $fileKey => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            ]);
        } else {
            $validated = $request->validate([
                'payment_screenshot' => 'required|string|max:500',
            ]);
        }

        $order = Order::with(['payment', 'branch'])->where(function ($q) use ($id) {
            if (is_numeric($id)) {
                $q->where('order_id', $id)->orWhere('order_number', $id);
            } else {
                $q->where('order_number', $id);
            }
        })->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        $payment = Payment::where('order_id', $order->order_id)->latest('payment_id')->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment record not found.'], 404);
        }

        $previousScreenshot = $payment->payment_screenshot;
        if ($fileKey) {
            $stored = $this->storeReceiptImage($request->file($fileKey));
            $screenshotUrl = $stored['path'];
        } else {
            $screenshotUrl = $mediaStorage->normalizeReceiptPath($validated['payment_screenshot']);
        }

        DB::transaction(function () use ($payment, $order, $screenshotUrl) {
            $payment->payment_screenshot = $screenshotUrl;
            $payment->payment_status = 'Pending Verification';
            $payment->rejection_reason = null;
            $payment->save();

            OrderStatusHistory::create([
                'order_id' => $order->order_id,
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'changed_by' => null,
                'note' => 'Customer submitted new payment proof screenshot for verification.',
                'changed_at' => now(),
            ]);

            Notification::create([
                'user_id' => null,
                'branch_id' => $order->branch_id,
                'category' => 'Orders',
                'title' => "New Payment Proof: {$order->order_number}",
                'message' => "Customer re-uploaded payment screenshot for order {$order->order_number}. Please verify.",
                'link' => '/admin/orders',
            ]);
        });

        if ($previousScreenshot && $previousScreenshot !== $screenshotUrl) {
            $mediaStorage->deletePrivateReceipt($previousScreenshot);
        }

        RealtimeService::record('payment.updated', 'Payment', $payment->payment_id, $order->branch_id, null, null, null, 'reuploaded');
        RealtimeService::record('order.status_updated', 'Order', $order->order_id, $order->branch_id, null, $order->user_id, null, 'status_updated');

        return response()->json([
            'message' => 'Payment proof submitted successfully. Your branch seller will verify it shortly.',
            'payment' => $payment->fresh(),
            'order' => $order->fresh(),
        ]);
    }
}
