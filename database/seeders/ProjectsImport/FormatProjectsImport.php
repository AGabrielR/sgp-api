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
        $formatted = [];
        $data      = Reader::createFromPath(getcwd() . '/database/seeders/ProjectsImport/relatorio_cx_2023.csv');
        $data->setHeaderOffset(0);
        $data->setDelimiter(',');

        foreach ($data as $row) {
            if (!$row['Sigla']) {
                continue;
            }

            $knowledgeArea   = KnowledgeAreasEnum::findByPrefix($row['Sigla']);
            $projectCategory = ProjectCategoryEnum::findByType(sanitize($row['TrabalhoTipo']));
            $teachingLevel   = ProjectTeachingLevelEnum::findBySanitizedName(sanitize($row['Serie']));
            $eventUuid       = '6e54a1a8-99ec-45a1-9c9e-61c01f89117b';
            $studentsName    = explode(';', $row['Alunos']);

            $advisorProfessorName      = $row['Orientador'];
            $advisorProfessorFirstName = explode(' ', $advisorProfessorName)[0];

            if ($row['Coorientador'] == 'NULL' || is_null($row['Coorientador'])) {
                $row['Coorientador'] = $row['Orientador'];
            }

            $coAdvisorProfessorName      = $row['Coorientador'];
            $coAdvisorProfessorFirstName = explode(' ', $coAdvisorProfessorName)[0];

            foreach ($studentsName as $key =>$str) {
                $studentsName[$key] = trim($str);
            }

            $formatted[] = [
                'title'                     => trim($row['Titulo']),
                'institution'               => $row['Instituicao'],
                'advisor_professor'         => [
                    'name'  => $advisorProfessorName,
                    'email' => sanitize($advisorProfessorFirstName) . '@teste.com',
                ],
                'co_advisor_professor'      => [
                    'name'  => $coAdvisorProfessorName,
                    'email' => sanitize($coAdvisorProfessorFirstName) . '@teste.com',
                ],
                'students_name'             => $studentsName,
                'event_uuid'                => $eventUuid,
                'knowledge_area_id'         => $knowledgeArea->value,
                'project_category_id'       => $projectCategory->value,
                'project_teaching_level_id' => $teachingLevel->value,
            ];
        }

        return $formatted;
    }
}