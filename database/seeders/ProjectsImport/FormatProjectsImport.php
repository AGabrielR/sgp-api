<?php

namespace Database\Seeders\ProjectsImport;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\ProjectCategoryEnum;
use App\Domain\Enum\ProjectTeachingLevelEnum;
use App\Domain\Services\UserService;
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
            if (!$row['id']) {
                continue;
            }

            $knowledgeArea   = KnowledgeAreasEnum::findByPrefix(explode(' - ', $row['Área temáticas'])[1]);
            $projectCategory = ProjectCategoryEnum::SCIENTIFIC_RESEARCH;
            $teachingLevel   = ProjectTeachingLevelEnum::findByModality($row['Modalidade']);
            $eventUuid       = '9d5cfbeb-ff2c-423e-bdb6-5d8291d6c7e2';
//            $studentsName    = explode(';', $row['Alunos']);

            $advisorProfessorName = $row['Orientador'];
            $advisorProfessorMail = $row['E-mail Orientador'];

            if ($row['Coorientador'] == 'NULL' || $row['Coorientador'] == '-' || is_null($row['Coorientador'])) {
                $row['Coorientador']        = $row['Orientador'];
                $row['E-mail Coorientador'] = $row['E-mail Orientador'];
            }

            $coAdvisorProfessorName = $row['Coorientador'];
            $coAdvisorProfessorMail = $row['E-mail Coorientador'];

            $location = strpos($row['SALA'], '55') ? str_replace('55', '45', $row['SALA']) : $row['SALA'];

            $formatted[] = [
                'title'                     => trim(mb_strtoupper($row['Título'])),
                //                'institution'               => mb_strtoupper($row['Instituicao']),
                'advisor_professor'         => [
                    'name'  => $advisorProfessorName,
                    'email' => $advisorProfessorMail,
                ],
                'co_advisor_professor'      => [
                    'name'  => $coAdvisorProfessorName,
                    'email' => $coAdvisorProfessorMail,
                ],
                //                'students_name'             => $studentsName,
                'event_uuid'                => $eventUuid,
                'knowledge_area_id'         => $knowledgeArea->value,
                'project_category_id'       => $projectCategory->value,
                'project_teaching_level_id' => $teachingLevel->value,
                'location'                  => $location,
            ];
        }

        return $formatted;
    }
}