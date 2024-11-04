<?php

namespace App\Domain\Export;

use App\Domain\Services\ProjectService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;
use League\Csv\Writer;

class BestProjectsExport extends ExportAbstract
{
    protected string $exportType = 'projects_ranking';

    public function __construct(
        private ProjectService $projectService,
    ) {}

    protected const HEADER = [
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

    public function generateDataAndExport(): string
    {
        $data = $this->projectService
            ->listBest();

        return $this->exportCsv($data);
    }

    protected function formatData(array $data): array
    {
        if (array_key_exists('co_advisor_professor_name', $data) && $data['co_advisor_professor_name'] == $data['advisor_professor_name']) {
            $data['co_advisor_professor_name'] = 'Não se aplica';
        }

        $studentsName = array_key_exists('students_name', $data) ?
            is_null($data['students_name'])
                ? ''
                : implode(', ', $data['students_name'])
        : '';

        return [
            'project_code'                 => $data['project_code'] ?? '',
            'title'                        => $data['title'] ?? '',
            'institution'                  => $data['institution'] ?? '',
            'advisor_professor_name'       => $data['advisor_professor_name'] ?? '',
            'co_advisor_professor_name'    => $data['co_advisor_professor_name'] ?? '',
            'students_name'                => $studentsName,
            'knowledge_area_description'   => $data['knowledge_area_description'] ?? '',
            'teaching_level_description'   => $data['teaching_level_description'] ?? '',
            'project_category_description' => $data['project_category_description'] ?? '',
            'average_score'                => $data['average_score'] ?? '',
            'evaluations_quantity'         => $data['evaluations_quantity'] ?? '',
        ];
    }
}