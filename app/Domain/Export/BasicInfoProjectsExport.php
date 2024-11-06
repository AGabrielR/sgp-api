<?php

namespace App\Domain\Export;

use App\Domain\Services\ProjectService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use League\Csv\CharsetConverter;
use League\Csv\Reader;
use League\Csv\Writer;

class BasicInfoProjectsExport
{
    private string $filePath;

    public function __construct(
        private ProjectService $projectService,
    ) {}

    private const HEADER = [
        'project_code' => 'Código do Projeto',
        'title'        => 'Título do Projeto',
        'finish_code'  => 'Código finalizar avaliação',
    ];

    public function exportCsv()
    {
        $this->filePath = '/tmp/export';

        if (!is_dir($this->filePath)) {
            mkdir($this->filePath);
        }

        $now        = Carbon::now()->timestamp;
        $fileName   = "informacoes_projetos_{$now}";
        $pathExport = "{$this->filePath}/{$fileName}.csv";

        $file = Writer::createFromPath($pathExport, 'w');
        CharsetConverter::addTo($file, 'utf-8', 'iso-8859-15');
        $file->setDelimiter(';');

        $projects = $this->projectService
            ->listForAdmin(
                getRedisSession()['event']['event_uuid']
            )
            ->get()
            ->toArray();

        $this->writeDataToCSV($file, $projects, self::HEADER);

        $fileSaved = Reader::createFromPath($pathExport);

        Storage::put($pathExport, $fileSaved);

        return Storage::url($pathExport);
    }

    public function writeDataToCsv(Writer $file, array $data, array $header)
    {
        $file->insertOne($header);

        foreach ($data as $key => $row) {
            $data[$key] = $this->formatData($row);
        }

        if (!empty($data)) {
            $file->insertAll($data);
        }
    }

    private function formatData(array $data): array
    {
        return [
            'project_code' => $data['project_code'] ?? '',
            'title'        => $data['title'] ?? '',
            'finish_code'  => mb_substr(md5($data['project_code']), 0, 5),
        ];
    }
}