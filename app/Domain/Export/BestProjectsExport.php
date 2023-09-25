<?php

namespace App\Domain\Export;

use App\Domain\Services\ProjectService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;
use League\Csv\Writer;

class BestProjectsExport
{
    private string $filePath;

    public function __construct(
        private ProjectService $projectService,
    ) {}

    private const HEADER = [
        'project_code'                 => 'Código do Projeto',
        'title'                        => 'Título do Projeto',
        'institution'                  => 'Nome da Instituição',
        'advisor_professor_name'       => 'Nome do Orientador',
        'co_advisor_professor_name'    => 'Nome do Co-orientador',
        'students_name'                => 'Nome dos estudantes',
        'knowledge_area_description'   => 'Área de conhecimento',
        'teaching_level_description'   => 'Nível de ensino',
        'project_category_description' => 'Tipo de pesquisa',
        'average_score'                => 'Nota média',
        'evaluations_quantity'         => 'Quantidade de avaliações',
    ];

    public function exportCsv()
    {
        $this->filePath = '/tmp/export';

        if (!is_dir($this->filePath)) {
            mkdir($this->filePath);
        }

        $now        = Carbon::now()->timestamp;
        $fileName   = "premiacao_projetos_{$now}";
        $pathExport = "{$this->filePath}/{$fileName}.csv";

        $file = Writer::createFromPath($pathExport, 'w');
        $file->setOutputBOM(Reader::BOM_UTF8);
        $file->setDelimiter(';');

        $projects = $this->projectService
            ->listBest();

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
        if (array_key_exists('co_advisor_professor_name', $data) && $data['co_advisor_professor_name'] == $data['advisor_professor_name']) {
            $data['co_advisor_professor_name'] = 'Não se aplica';
        }

        return [
            'project_code'                 => $data['project_code'] ?? '',
            'title'                        => $data['title'] ?? '',
            'institution'                  => $data['institution'] ?? '',
            'advisor_professor_name'       => $data['advisor_professor_name'] ?? '',
            'co_advisor_professor_name'    => $data['co_advisor_professor_name'] ?? '',
            'students_name'                => array_key_exists('students_name', $data)
                ? implode(', ', $data['students_name'])
                : '',
            'knowledge_area_description'   => $data['knowledge_area_description'] ?? '',
            'teaching_level_description'   => $data['teaching_level_description'] ?? '',
            'project_category_description' => $data['project_category_description'] ?? '',
            'average_score'                => $data['average_score'] ?? '',
            'evaluations_quantity'         => $data['evaluations_quantity'] ?? '',
        ];
    }
}