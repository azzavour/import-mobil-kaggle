<?php
namespace App\Services;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Illuminate\Support\Facades\File;

class KaggleApiService
{
    protected $storagePath;
    protected $datasetSlug = 'msnbehdani/mock-dataset-of-second-hand-car-sales';

    public function __construct() {
        $this->storagePath = storage_path('app/kaggle_temp');
        if (!File::isDirectory($this->storagePath)) {
            File::makeDirectory($this->storagePath, 0755, true);
        }
    }

    public function downloadAndExtractDataset() {
        $process = new Process(['kaggle', 'datasets', 'download', '-d', $this->datasetSlug, '-p', $this->storagePath, '--unzip']);
        $process->setTimeout(360)->run();
        if (!$process->isSuccessful()) throw new ProcessFailedException($process);
    }

    public function cleanup() {
        File::deleteDirectory($this->storagePath);
    }
}