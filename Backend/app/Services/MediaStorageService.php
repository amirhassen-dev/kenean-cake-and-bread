<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaStorageService
{
    public const DEFAULT_PUBLIC_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    public const SETTINGS_PUBLIC_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'svg', 'jfif', 'avif', 'ico', 'heic'];
    public const RECEIPT_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    public const RECEIPT_DIRECTORY = 'payment_screenshots';

    public function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    public function receiptsDisk(): string
    {
        return (string) config('filesystems.receipts_disk', 'local');
    }

    /**
     * Store a publicly accessible uploaded image on the configured media disk.
     *
     * @return array{path: string, url: string, disk: string, filename: string}
     */
    public function storePublicImage(
        UploadedFile $file,
        string $directory,
        string $prefix = 'img',
        array $allowedExtensions = self::DEFAULT_PUBLIC_EXTENSIONS
    ): array {
        $directory = trim($directory, '/');
        $rawExt = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $ext = in_array($rawExt, $allowedExtensions, true) ? $rawExt : 'jpg';
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        $filename = $prefix . '_' . time() . '_' . Str::random(8) . '.' . $ext;
        $disk = $this->mediaDisk();
        $path = Storage::disk($disk)->putFileAs($directory, $file, $filename, 'public');

        if ($path === false) {
            throw new \RuntimeException("Failed to store uploaded file in {$disk}:{$directory}.");
        }

        return [
            'path' => $path,
            'url' => $this->publicUrl($path, $disk),
            'disk' => $disk,
            'filename' => $filename,
        ];
    }

    /**
     * Decode and store a base64 data-URI image on the configured media disk.
     *
     * @return array{path: string, url: string, disk: string, filename: string}|null
     */
    public function storePublicBase64Image(
        string $dataUrl,
        string $directory,
        string $prefix = 'img',
        array $allowedExtensions = self::DEFAULT_PUBLIC_EXTENSIONS
    ): ?array {
        if (!preg_match('/^data:image\/([a-zA-Z0-9+]+);base64,/', $dataUrl, $matches)) {
            return null;
        }

        $commaPos = strpos($dataUrl, ',');
        if ($commaPos === false) {
            return null;
        }

        $decoded = base64_decode(substr($dataUrl, $commaPos + 1), true);
        if ($decoded === false) {
            $decoded = base64_decode(substr($dataUrl, $commaPos + 1));
            if ($decoded === false) {
                return null;
            }
        }

        $ext = strtolower($matches[1]);
        if ($ext === 'svg+xml') {
            $ext = 'svg';
        }
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }
        if (!in_array($ext, $allowedExtensions, true)) {
            $ext = 'jpg';
        }

        $directory = trim($directory, '/');
        $filename = $prefix . '_' . time() . '_' . Str::random(8) . '.' . $ext;
        $path = $directory . '/' . $filename;
        $disk = $this->mediaDisk();

        Storage::disk($disk)->put($path, $decoded, ['visibility' => 'public']);

        return [
            'path' => $path,
            'url' => $this->publicUrl($path, $disk),
            'disk' => $disk,
            'filename' => $filename,
        ];
    }

    /**
     * Resolve a stored public media path into a browser-usable URL.
     * For the local `public` disk, return a relative `/storage/...` path so
     * dev proxies and reverse proxies work without hardcoded hostnames.
     */
    public function publicUrl(string $path, ?string $disk = null): string
    {
        $disk = $disk ?: $this->mediaDisk();
        $cleanPath = ltrim($path, '/');

        if ($disk === 'public') {
            return '/storage/' . $cleanPath;
        }

        return Storage::disk($disk)->url($cleanPath);
    }

    /**
     * Delete a previously uploaded public file by its URL (/storage/... or legacy /uploads/...).
     * Only deletes files inside the allowed directory prefixes to prevent accidental traversal.
     */
    public function deletePublicByUrl(?string $url, array $allowedSubdirs = ['avatars', 'products', 'settings', 'custom_cakes']): void
    {
        if (!$url || !is_string($url)) {
            return;
        }

        $parsedPath = parse_url($url, PHP_URL_PATH) ?: $url;
        if (str_contains($parsedPath, '..') || str_contains($parsedPath, "\0")) {
            return;
        }

        if (str_starts_with($parsedPath, '/storage/')) {
            $relative = ltrim(substr($parsedPath, strlen('/storage/')), '/');
            if ($this->startsWithAllowedSubdir($relative, $allowedSubdirs)) {
                $storage = Storage::disk($this->mediaDisk());
                if ($storage->exists($relative)) {
                    $storage->delete($relative);
                }
            }
            return;
        }

        if (str_starts_with($parsedPath, '/uploads/')) {
            $relative = ltrim(substr($parsedPath, strlen('/uploads/')), '/');
            if ($this->startsWithAllowedSubdir($relative, $allowedSubdirs)) {
                $legacyFile = public_path('uploads/' . $relative);
                if (is_file($legacyFile)) {
                    @unlink($legacyFile);
                }
            }
        }
    }

    /**
     * Store a sensitive customer payment receipt on the private receipts disk.
     *
     * @return array{path: string, preview_url: string, disk: string, filename: string}
     */
    public function storePrivateReceipt(UploadedFile $file): array
    {
        $rawExt = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $ext = in_array($rawExt, self::RECEIPT_EXTENSIONS, true) ? $rawExt : 'jpg';
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        $filename = 'receipt_' . time() . '_' . Str::random(8) . '.' . $ext;
        $disk = $this->receiptsDisk();
        $path = Storage::disk($disk)->putFileAs(self::RECEIPT_DIRECTORY, $file, $filename, 'private');

        if ($path === false) {
            throw new \RuntimeException("Failed to store payment receipt in {$disk}:" . self::RECEIPT_DIRECTORY . '.');
        }

        return [
            'path' => $path,
            'preview_url' => $this->signedPreviewUrl($path),
            'disk' => $disk,
            'filename' => $filename,
        ];
    }

    /**
     * Delete a private receipt file from the receipts disk (safe against traversal).
     */
    public function deletePrivateReceipt(?string $storedPath): void
    {
        if (!$storedPath || !is_string($storedPath)) {
            return;
        }

        $clean = $this->extractSafeReceiptPath($storedPath);
        if (!$clean) {
            return;
        }

        $storage = Storage::disk($this->receiptsDisk());
        if ($storage->exists($clean)) {
            $storage->delete($clean);
        }
    }

    /**
     * Normalize client-submitted `payment_screenshot` input into a canonical value.
     * Extracts canonical `payment_screenshots/...` from signed preview URLs or
     * legacy `/uploads/payment_screenshots/...` paths when safe.
     */
    public function normalizeReceiptPath(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $trimmed = trim($input);
        if ($trimmed === '') {
            return null;
        }

        // If client passed the signed preview URL returned by upload-screenshot
        if (str_contains($trimmed, '/api/payments/receipt-preview')) {
            $query = parse_url($trimmed, PHP_URL_QUERY);
            if ($query) {
                parse_str($query, $params);
                if (!empty($params['path']) && is_string($params['path'])) {
                    return $this->extractSafeReceiptPath($params['path']) ?: null;
                }
            }
        }

        // Extract canonical path from private storage paths or migrated legacy paths
        $safePrivate = $this->extractSafeReceiptPath($trimmed);
        if ($safePrivate) {
            return $safePrivate;
        }

        // Preserve external URLs or legacy paths if explicitly passed (e.g. legacy tests)
        return $trimmed;
    }

    /**
     * Generate a short-lived signed relative URL for viewing a payment's receipt.
     */
    public function signedReceiptUrl(?int $paymentId, ?string $storedPath, int $ttlMinutes = 30): ?string
    {
        if (!$storedPath || !is_string($storedPath)) {
            return null;
        }

        // External absolute URLs (not our private receipt routes) pass through unchanged
        if (
            (str_starts_with($storedPath, 'http://') || str_starts_with($storedPath, 'https://'))
            && !str_contains($storedPath, '/api/payments/')
        ) {
            return $storedPath;
        }

        if ($paymentId && $paymentId > 0) {
            return URL::temporarySignedRoute(
                'payments.receipt',
                now()->addMinutes($ttlMinutes),
                ['payment' => $paymentId],
                absolute: false
            );
        }

        $safePath = $this->extractSafeReceiptPath($storedPath);
        if ($safePath) {
            return $this->signedPreviewUrl($safePath, $ttlMinutes);
        }

        return null;
    }

    /**
     * Generate a short-lived signed relative preview URL before an Order/Payment row exists.
     */
    public function signedPreviewUrl(string $path, int $ttlMinutes = 30): string
    {
        $clean = $this->extractSafeReceiptPath($path) ?? $path;

        return URL::temporarySignedRoute(
            'payments.receipt.preview',
            now()->addMinutes($ttlMinutes),
            ['path' => $clean],
            absolute: false
        );
    }

    /**
     * Stream a private receipt image with security headers.
     * Falls back temporarily to legacy public/uploads/payment_screenshots/* if not yet migrated.
     */
    public function streamPrivateReceipt(string $storedPath): StreamedResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $clean = $this->extractSafeReceiptPath($storedPath);
        if (!$clean) {
            abort(404, 'Receipt image not found.');
        }

        $filename = basename($clean);
        $headers = [
            'Cache-Control' => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ];

        $storage = Storage::disk($this->receiptsDisk());
        if ($storage->exists($clean)) {
            $mime = $storage->mimeType($clean) ?: $this->guessMimeFromExtension($filename);
            return $storage->response($clean, $filename, array_merge($headers, [
                'Content-Type' => $mime,
            ]));
        }

        // Temporary fallback for unmigrated legacy receipts in public/uploads/payment_screenshots
        $legacyFile = public_path('uploads/' . $clean);
        if (is_file($legacyFile)) {
            $mime = mime_content_type($legacyFile) ?: $this->guessMimeFromExtension($filename);
            return response()->file($legacyFile, array_merge($headers, [
                'Content-Type' => $mime,
            ]));
        }

        abort(404, 'Receipt image not found.');
    }

    /**
     * Extract and validate a safe `payment_screenshots/<filename>` relative path.
     */
    public function extractSafeReceiptPath(?string $raw): ?string
    {
        if (!$raw || !is_string($raw)) {
            return null;
        }

        $path = str_replace('\\', '/', trim($raw));
        if (str_contains($path, '..') || str_contains($path, "\0")) {
            return null;
        }

        if (str_starts_with($path, '/uploads/payment_screenshots/')) {
            $path = 'payment_screenshots/' . substr($path, strlen('/uploads/payment_screenshots/'));
        } elseif (str_starts_with($path, '/storage/payment_screenshots/')) {
            $path = 'payment_screenshots/' . substr($path, strlen('/storage/payment_screenshots/'));
        } elseif (str_starts_with($path, 'uploads/payment_screenshots/')) {
            $path = 'payment_screenshots/' . substr($path, strlen('uploads/payment_screenshots/'));
        }

        $path = ltrim($path, '/');
        if (!str_starts_with($path, self::RECEIPT_DIRECTORY . '/')) {
            return null;
        }

        $filename = basename($path);
        if ($filename === '' || self::RECEIPT_DIRECTORY . '/' . $filename !== $path) {
            return null;
        }

        return $path;
    }

    private function startsWithAllowedSubdir(string $relativePath, array $allowedSubdirs): bool
    {
        foreach ($allowedSubdirs as $subdir) {
            $prefix = trim($subdir, '/') . '/';
            if (str_starts_with($relativePath, $prefix)) {
                return true;
            }
        }
        return false;
    }

    private function guessMimeFromExtension(string $filename): string
    {
        return match (strtolower(pathinfo($filename, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => 'image/jpeg',
        };
    }
}
