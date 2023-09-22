<?php

namespace Database\Seeders\ProjectsImport;

use League\Csv\Reader;

class ImportAdvisors
{
    public function findImportByProfessorName(string $professorName): array
    {
        $data = Reader::createFromPath(getcwd() . '/database/seeders/ProjectsImport/emails_orientadores.csv');
        $data->setHeaderOffset(0);
        $data->setDelimiter(',');

        $lines = collect($data->jsonSerialize());

        $professorInformation = $lines->where('nome', $professorName)->first();

        if (!$professorInformation) {
            return [];
        }

        return [
            'name' => trim($professorInformation['nome']),
            'email' => trim($professorInformation['email']),
        ];
    }
}