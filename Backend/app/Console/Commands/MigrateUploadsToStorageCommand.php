<?php

namespace App\Console\Commands;

use App\Services\MediaStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MigrateUploadsToStorageCommand extends Command
{
    protected $signature = 'media:migrate-to-storage
                            {--dry-run : Preview files and database rows without writing changes}';

    protected $description = 'Copy legacy public/uploads files into Laravel Storage disks (public media + private receipts) and update database paths.';

    public function handle(MediaStorageService $mediaStorage): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $mediaDisk = $mediaStorage->mediaDisk();
        $receiptsDisk = $mediaStorage->receiptsDisk();

        $this->info($dryRun ? '=== DRY RUN: No files or DB rows will be modified ===' : '=== Migrating legacy public/uploads to Laravel Storage ===');
        $this->line("Media disk:    {$mediaDisk}");
        $this->line("Receipts disk: {$receiptsDisk}");

        $folderMappings = [
            'avatars' => ['disk' => $mediaDisk, 'visibility' => 'public'],
            'products' => ['disk' => $mediaDisk, 'visibility' => 'public'],
            'settings' => ['disk' => $mediaDisk, 'visibility' => 'public'],
            'payment_screenshots' => ['disk' => $receiptsDisk, 'visibility' => 'private'],
        ];

        $copied = 0;
        $skipped = 0;

        foreach ($folderMappings as $folder => $config) {
            $legacyDir = public_path('uploads/' . $folder);
            if (!is_dir($legacyDir)) {
                $this->line("[{$folder}] Legacy directory not found, skipping.");
                continue;
            }

            $files = glob($legacyDir . DIRECTORY_SEPARATOR . '*') ?: [];
            foreach ($files as $fullPath) {
                if (!is_file($fullPath)) {
                    continue;
                }

                $filename = basename($fullPath);
                $targetPath = $folder . '/' . $filename;
                $storage = Storage::disk($config['disk']);

                if ($storage->exists($targetPath)) {
                    $skipped++;
                    continue;
                }

                if ($dryRun) {
                    $this->line("  [DRY-RUN] Copy uploads/{$folder}/{$filename} -> {$config['disk']}:{$targetPath}");
                } else {
                    $stream = fopen($fullPath, 'rb');
                    if ($stream === false) {
                        $this->error("  Failed to read {$fullPath}");
                        continue;
                    }
                    try {
                        $storage->writeStream($targetPath, $stream, ['visibility' => $config['visibility']]);
                    } finally {
                        if (is_resource($stream)) {
                            fclose($stream);
                        }
                    }
                }
                $copied++;
            }
        }

        $this->info("Files {$this->verb($dryRun, 'to copy', 'copied')}: {$copied} (already present/skipped: {$skipped})");

        $dbMappings = [
            ['table' => 'users', 'column' => 'avatar_url', 'pk' => 'user_id', 'prefix' => '/uploads/avatars/', 'dest' => 'avatars/', 'type' => 'public'],
            ['table' => 'product_images', 'column' => 'image_url', 'pk' => 'image_id', 'prefix' => '/uploads/products/', 'dest' => 'products/', 'type' => 'public'],
            ['table' => 'banners', 'column' => 'image_url', 'pk' => 'banner_id', 'prefix' => '/uploads/settings/', 'dest' => 'settings/', 'type' => 'public'],
            ['table' => 'app_settings', 'column' => 'value', 'pk' => 'key', 'prefix' => '/uploads/settings/', 'dest' => 'settings/', 'type' => 'public'],
            ['table' => 'payments', 'column' => 'payment_screenshot', 'pk' => 'payment_id', 'prefix' => '/uploads/payment_screenshots/', 'dest' => 'payment_screenshots/', 'type' => 'private'],
        ];

        $totalUpdated = 0;

        foreach ($dbMappings as $map) {
            if (!Schema::hasTable($map['table']) || !Schema::hasColumn($map['table'], $map['column'])) {
                continue;
            }

            $rows = DB::table($map['table'])
                ->where($map['column'], 'like', $map['prefix'] . '%')
                ->get([$map['pk'], $map['column']]);

            foreach ($rows as $row) {
                $oldValue = (string) $row->{$map['column']};
                $filename = basename($oldValue);
                if ($filename === '' || str_contains($filename, '..')) {
                    continue;
                }

                $storagePath = $map['dest'] . $filename;
                $newValue = $map['type'] === 'public'
                    ? $mediaStorage->publicUrl($storagePath, $mediaDisk)
                    : $storagePath;

                if ($dryRun) {
                    $this->line("  [DRY-RUN] {$map['table']}.{$map['column']} [{$row->{$map['pk']}}]: {$oldValue} -> {$newValue}");
                } else {
                    DB::table($map['table'])
                        ->where($map['pk'], $row->{$map['pk']})
                        ->update([$map['column'] => $newValue]);
                }
                $totalUpdated++;
            }
        }

        $this->info("Database rows {$this->verb($dryRun, 'to update', 'updated')}: {$totalUpdated}");
        $this->line('Original files in Backend/public/uploads/ were kept intact as a rollback backup.');

        return self::SUCCESS;
    }

    private function verb(bool $dryRun, string $dryLabel, string $liveLabel): string
    {
        return $dryRun ? $dryLabel : $liveLabel;
    }
}
