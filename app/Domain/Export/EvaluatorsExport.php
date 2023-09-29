<?php

namespace App\Domain\Export;

use App\Domain\Services\EvaluationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use League\Csv\CharsetConverter;
use League\Csv\Reader;
use League\Csv\Writer;

class EvaluatorsExport extends ExportAbstract
{
    protected string $exportType = 'evaluators';

    public function __construct(
        private EvaluationService $evaluationService,
    ) {}

    public function generateDataAndExport(): string
    {
        $data = $this->evaluationService
            ->exportEvaluators();

        return $this->exportCsv($data);
    }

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
        $file->setDelimiter(',');

        $this->writeDataToCSV($file, $data, self::HEADER);

        $fileSaved = Reader::createFromPath($pathExport);

        Storage::put($pathExport, $fileSaved);

        return Storage::url($pathExport);
    }

    protected function formatData(array $data): array
    {
        return [
            'name'      => $data['name'] ?? '',
            'document'  => $data['cpf'] ?? '',
            'email'     => $data['email'] ?? '',
            'projects'  => $data['projects_evaluated'] ?? '',
            'telephone' => $data['telephone'] ?? '',
        ];
    }
}