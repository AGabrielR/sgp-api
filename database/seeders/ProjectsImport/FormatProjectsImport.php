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
        $formatted                = [];

        $filePath = getcwd() . '/database/seeders/ProjectsImport/importacao_projetos_2024.csv';

        if (!file_exists($filePath)) {
            return $formatted;
        }

        $data = Reader::createFromPath($filePath);

        if (!$data->count()) {
            return $formatted;
        }

        $data->setHeaderOffset(0);
        $data->setDelimiter(',');

        foreach ($data as $row) {
            if (!$row['ID']) {
                continue;
            }

            $knowledgeArea   = KnowledgeAreasEnum::findByPrefix(explode(' - ', $row['Área temáticas'])[1]);
            $projectCategory = ProjectCategoryEnum::SCIENTIFIC_RESEARCH;
            $teachingLevel   = ProjectTeachingLevelEnum::findByModality($row['Modalidade']);
            $eventUuid       = '9d5cfbeb-ff2c-423e-bdb6-5d8291d6c7e2';
//            $studentsName    = explode(';', $row['Alunos']);

//            $advisorProfessorName = $row['Orientador'];

//            if ($row['Coorientador'] == 'NULL' || is_null($row['Coorientador'])) {
//                $row['Coorientador'] = $row['Orientador'];
//            }

//            $coAdvisorProfessorName = $row['Coorientador'];

//            array_map(function ($value) {
//                return mb_strtoupper(trim($value));
//            }, $studentsName);

            $formatted[] = [
                'title'                     => trim(mb_strtoupper($row['Título'])),
                //                'institution'               => mb_strtoupper($row['Instituicao']),
                'advisor_professor'         => [
                    'name'  => 'Orientador não informado',
                    'email' => 'orientador@mail.com',
                ],
                'co_advisor_professor'      => [
                    'name'  => 'Orientador não informado',
                    'email' => 'orientador@mail.com',
                ],
                //                'students_name'             => $studentsName,
                'event_uuid'                => $eventUuid,
                'knowledge_area_id'         => $knowledgeArea->value,
                'project_category_id'       => $projectCategory->value,
                'project_teaching_level_id' => $teachingLevel->value,
                //                'location'                  => $row['Local'],
            ];
        }

        return $formatted;
    }
}