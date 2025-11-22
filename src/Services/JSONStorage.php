<?php

namespace App\Services;

class JSONStorage
{
    private string $storagePath;

    public function __construct()
    {
        $this->storagePath = PROJECT_ROOT . '/storage/';
    }

    public function read(string $filename): array
    {
        $filePath = $this->storagePath . $filename;
        if (!file_exists($filePath)) {
            return [];
        }

        $content = file_get_contents($filePath);
        return json_decode($content, true) ?? [];
    }

    public function write(string $filename, array $data): bool
    {
        $filePath = $this->storagePath . $filename;
        $content = json_encode($data, JSON_PRETTY_PRINT);
        return file_put_contents($filePath, $content) !== false;
    }
}
