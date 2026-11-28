<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('custom-orders:privatize-attachments', function () {
    $public = \Illuminate\Support\Facades\Storage::disk('public');
    $private = \Illuminate\Support\Facades\Storage::disk('local');

    foreach ($public->allFiles('custom-orders') as $path) {
        $stream = $public->readStream($path);
        if (! is_resource($stream)) {
            throw new \RuntimeException('Lampiran publik tidak dapat dibaca.');
        }
        try {
            if (! $private->put($path, $stream)) {
                throw new \RuntimeException('Lampiran privat gagal disimpan.');
            }
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
        if (! $public->delete($path)) {
            throw new \RuntimeException('Salinan publik gagal dihapus.');
        }
    }

    $this->info('Pemindahan lampiran selesai.');
})->purpose('Memindahkan lampiran custom order lama ke penyimpanan privat');
