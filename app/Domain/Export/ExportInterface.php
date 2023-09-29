<?php

namespace App\Domain\Export;

use League\Csv\Writer;

interface ExportInterface
{
    public function exportCsv(array $data): string;

    public function writeDataToCsv(Writer $file, array $data, array $header): void;

    public function generateDataAndExport(): string;
}