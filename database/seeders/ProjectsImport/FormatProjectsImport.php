<?php

namespace Database\Seeders\ProjectsImport;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\ProjectCategoryEnum;
use App\Domain\Enum\ProjectTeachingLevelEnum;
use League\Csv\Reader;

class FormatProjectsImport
{
    public function format(): array
    {
        /** @var $formatAdvisorsCoAdvisors */
        $formatAdvisorsCoAdvisors = app(ImportAdvisors::class);
        $formatted = [];

        $filePath = getcwd() . '/database/seeders/ProjectsImport/relatorio_cx_2023.csv';

        if (!file_exists($filePath)) {
            return $formatted;
        }

        $data      = Reader::createFromPath($filePath);

        if (!$data->count()) {
            return $formatted;
        }

        $data->setHeaderOffset(0);
        $data->setDelimiter(',');

        foreach ($data as $row) {
            if (!$row['Sigla']) {
                continue;
            }

            $knowledgeArea   = KnowledgeAreasEnum::findByPrefix($row['Sigla']);
            $projectCategory = ProjectCategoryEnum::findByType(sanitize($row['TrabalhoTipo']));
            $teachingLevel   = ProjectTeachingLevelEnum::findBySanitizedName(sanitize($row['Serie']));
            $eventUuid       = getRedisSession()['event']['event_uuid'];
            $studentsName    = explode(';', $row['Alunos']);

            $advisorProfessorName      = $row['Orientador'];

            if ($row['Coorientador'] == 'NULL' || is_null($row['Coorientador'])) {
                $row['Coorientador'] = $row['Orientador'];
            }

            $coAdvisorProfessorName      = $row['Coorientador'];

            array_map(function ($value) {
                return mb_strtoupper(trim($value));
            }, $studentsName);

            $formatted[] = [
                'title'                     => trim(mb_strtoupper($row['Titulo'])),
                'institution'               => mb_strtoupper($row['Instituicao']),
                'advisor_professor'         => $formatAdvisorsCoAdvisors->findImportByProfessorName($advisorProfessorName),
                'co_advisor_professor'      => $formatAdvisorsCoAdvisors->findImportByProfessorName($coAdvisorProfessorName),
                'students_name'             => $studentsName,
                'event_uuid'                => $eventUuid,
                'knowledge_area_id'         => $knowledgeArea->value,
                'project_category_id'       => $projectCategory->value,
                'project_teaching_level_id' => $teachingLevel->value,
                'location'                  => $row['Local'],
            ];
        }

        return $formatted;
    }
}