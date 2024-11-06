<?php

namespace Database\Seeders\EvaluatorImport;

use App\Domain\Enum\KnowledgeAreasEnum;
use League\Csv\Reader;

class EvaluatorImport
{
    public function importFromFile(): array
    {
        $filePath = getcwd() . '/database/seeders/EvaluatorImport/cadastro-avaliador.csv';

        if (!file_exists($filePath)) {
            return [];
        }

        $data = Reader::createFromPath($filePath);

        if (!$data->count()) {
            return [];
        }

        $data->setHeaderOffset(0);
        $data->setDelimiter(',');

        $formattedToInsert = [];

        foreach ($data as $row) {
            $knowledgeAreasArray = explode(', ', $row['areas']);

            $knowledgeAreas = array_map(function ($value) {
                return KnowledgeAreasEnum::findByName($value)?->value;
            }, $knowledgeAreasArray);

            $formattedToInsert[] = [
                'name'           => mb_strtoupper($row['nome']),
                'email'          => $row['email'],
                'password'       => substr(unmask($row['cpf']), 0, 4),
                'knowledgeAreas' => $knowledgeAreas,
                'contact'        => unmask($row['telefone']),
                'document'       => unmask($row['cpf']),
            ];
        }

        return $formattedToInsert;
    }
}