<?php

namespace App\Models;

use App\Mail\NotificationAlertMail;
use App\Services\MailConfigService;
use App\Services\WebPushService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Notification extends Model
{
    use HasFactory;

    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'user_id',
        'branch_id',
        'category',
        'title',
        'message',
        'link',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($notification) {
            // Deduplication guard: prevent identical notifications for the same recipient/branch within 24 hours
            $duplicate = static::where('category', $notification->category)
                ->where('title', $notification->title)
                ->where(function ($q) use ($notification) {
                    if (is_null($notification->user_id)) {
                        $q->whereNull('user_id');
                    } else {
                        $q->where('user_id', $notification->user_id);
                    }
                })
                ->where(function ($q) use ($notification) {
                    if (is_null($notification->branch_id)) {
                        $q->whereNull('branch_id');
                    } else {
                        $q->where('branch_id', $notification->branch_id);
                    }
                })
                ->where('created_at', '>=', now()->subHours(24))
                ->exists();

            if ($duplicate) {
                return false;
            }
        });

        static::created(function ($notification) {
            $dispatch = function () use ($notification) {
                try {
                    $link = $notification->link ?: '/';
                    $fullUrl = str_starts_with($link, 'http')
                        ? $link
                        : MailConfigService::frontendUrl() . $link;

                    $payload = [
                        'title' => $notification->title,
                        'body' => $notification->message,
                        'url' => $link,
                        'tag' => 'kenean-notif-' . ($notification->notification_id ?? time()),
                        'category' => $notification->category,
                    ];

                    if ($notification->user_id) {
                        WebPushService::sendToUser((int) $notification->user_id, $payload);

                        $user = User::find($notification->user_id);
                        if (
                            $user
                            && !empty($user->email)
                            && !str_ends_with(strtolower($user->email), '@sweetbakes.local')
                            && in_array($notification->category, ['Orders', 'Custom Cakes', 'Payments'], true)
                        ) {
                            MailConfigService::send(
                                $user->email,
                                new NotificationAlertMail(
                                    title: $notification->title,
                                    bodyText: $notification->message,
                                    recipientName: $user->full_name,
                                    ctaUrl: $fullUrl,
                                    ctaLabel: 'View Update'
                                )
                            );
                        }
                    } elseif ($notification->branch_id) {
                        WebPushService::sendToBranch((int) $notification->branch_id, $payload);
                    }
                } catch (\Throwable $e) {
                    Log::warning('Notification delivery dispatch failed: ' . $e->getMessage());
                }
            };

            if (app()->runningUnitTests()) {
                $dispatch();
            } else {
                DB::afterCommit($dispatch);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
}
