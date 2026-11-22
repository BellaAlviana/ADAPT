<?php

use App\Services\RagIndexer;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rag:index {path} {--title=} {--key=} {--source-type=course_material}', function (RagIndexer $indexer) {
    $path = $this->argument('path');
    $resolvedPath = realpath($path) ?: realpath(base_path($path));
    if ($resolvedPath === false) {
        $this->error("Berkas sumber RAG tidak ditemukan: {$path}");

        return 1;
    }

    $title = $this->option('title') ?: pathinfo($resolvedPath, PATHINFO_FILENAME);
    $sourceKey = $this->option('key') ?: Str::slug($title);
    $result = $indexer->indexFile(
        $resolvedPath,
        $title,
        $sourceKey,
        $this->option('source-type')
    );

    $message = $result['indexed'] ? 'diindeks' : 'tidak berubah';
    $this->info("Dokumen {$message}: {$title} ({$result['chunks']} chunk).");

    return 0;
})->purpose('Membuat atau memperbarui embedding dokumen rujukan RAG');

Artisan::command('rag:index-directory {path=mahasiswa} {--extensions=md}', function (RagIndexer $indexer) {
    $path = $this->argument('path');
    $resolvedPath = realpath($path) ?: realpath(base_path($path));
    if ($resolvedPath === false || ! is_dir($resolvedPath)) {
        $this->error("Folder sumber RAG tidak ditemukan: {$path}");

        return 1;
    }

    $extensions = array_filter(array_map(
        static fn (string $extension) => strtolower(ltrim(trim($extension), '.')),
        explode(',', $this->option('extensions'))
    ));
    if ($extensions === []) {
        $this->error('Tentukan minimal satu ekstensi berkas untuk diindeks.');

        return 1;
    }

    $files = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($resolvedPath, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if ($file->isFile() && in_array(strtolower($file->getExtension()), $extensions, true)) {
            $files[] = $file->getPathname();
        }
    }
    sort($files, SORT_STRING);

    if ($files === []) {
        $this->error('Tidak ada berkas .'.implode('/.', $extensions)." di {$resolvedPath}.");

        return 1;
    }

    foreach ($files as $filePath) {
        $relativePath = ltrim(substr($filePath, strlen($resolvedPath)), DIRECTORY_SEPARATOR);
        $title = str_replace(['\\', '/'], ' > ', pathinfo($relativePath, PATHINFO_DIRNAME) === '.'
            ? pathinfo($relativePath, PATHINFO_FILENAME)
            : pathinfo($relativePath, PATHINFO_DIRNAME).DIRECTORY_SEPARATOR.pathinfo($relativePath, PATHINFO_FILENAME));
        $sourceKey = 'module-'.Str::slug(pathinfo($relativePath, PATHINFO_FILENAME).'-'.$relativePath);
        $result = $indexer->indexFile($filePath, $title, $sourceKey, 'course_module_markdown');
        $message = $result['indexed'] ? 'diindeks' : 'tidak berubah';
        $this->info("Dokumen {$message}: {$title} ({$result['chunks']} chunk).");
    }

    $this->info(count($files).' dokumen selesai diperiksa.');

    return 0;
})->purpose('Mengindeks seluruh dokumen Markdown dalam folder materi kuliah');
