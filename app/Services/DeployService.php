<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class DeployService
{
    public function __construct(
        private ?string $basePath = null
    ) {
        $this->basePath ??= base_path('.deploy');
    }

    /**
     * Escreve sempre em deploy.txt na pasta configurada (sobrescreve se existir).
     */
    public function triggerDeploy(): void
    {
        File::ensureDirectoryExists($this->basePath);
        $path = $this->basePath.DIRECTORY_SEPARATOR.'deploy.txt';
        $line = 'Deploy triggered at '.now()->toIso8601String();
        File::put($path, $line);
    }
}
