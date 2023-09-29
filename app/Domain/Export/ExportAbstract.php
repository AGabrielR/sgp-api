<?php

namespace App\Domain\Export;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use League\Csv\CharsetConverter;
use League\Csv\Reader;
use League\Csv\Writer;

abstract class ExportAbstract implements ExportInterface
{
    protected const HEADER = [];

    protected string $filePath =  'public/tmp/export';

    protected string $exportType;

    public function exportCsv(array $data): string
    {
        if (!is_dir("$this->filePath/$this->exportType")) {
            File::makeDirectory("$this->filePath/$this->exportType", 0775, true, true);
        }

        $now        = Carbon::now()->timestamp;
        $fileName   = "{$this->exportType}_{$now}";
        $pathExport = "{$this->filePath}/{$this->exportType}/{$fileName}.csv";

        $file = Writer::createFromPath($pathExport, 'w');
        CharsetConverter::addTo($file, 'utf-8', 'iso-8859-15');
        $file->setOutputBOM(Reader::BOM_UTF8);
        $file->setDelimiter(';');

        $this->writeDataToCSV($file, $data, self::HEADER);

        $fileSaved = Reader::createFromPath($pathExport);

        Storage::put($pathExport, $fileSaved);

        return Storage::url($pathExport);
    }

    public function writeDataToCsv(Writer $file, array $data, array $header): void
    {
        if (!empty($header)) {
            $file->insertOne($header);
        }

        foreach ($data as $key => $row) {
            $data[$key] = $this->formatData($row);
        }

        if (!empty($data)) {
            $file->insertAll($data);
        }
    }

    protected abstract function formatData(array $data): array;

    public abstract function generateDataAndExport(): string;
}