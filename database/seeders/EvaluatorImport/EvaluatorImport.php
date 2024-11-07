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
            $knowledgeAreasArray = explode(', ', $row['Área']);

            $knowledgeAreas = array_map(function ($value) {
                $prefix = explode(' - ', $value)[1];
                return KnowledgeAreasEnum::findByPrefix($prefix)?->value;
            }, $knowledgeAreasArray);

            //Ajustando caso específico que me procurou
            if ($row['E-mail'] == 'avaliador@example.com') {
                $knowledgeAreas = KnowledgeAreasEnum::values();
            }

            $formattedToInsert[] = [
                'name'           => mb_strtoupper($row['Nome']),
                'email'          => $row['E-mail'],
                'password'       => substr(unmask($row['CPF']), 0, 4),
                'knowledgeAreas' => $knowledgeAreas,
                'contact'        => unmask($row['Telefone']),
                'document'       => unmask($row['CPF']),
            ];
        }

        return $formattedToInsert;
    }
}