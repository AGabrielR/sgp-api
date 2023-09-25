<?php

namespace Database\Seeders\EvaluatorImport;

use App\Domain\Enum\KnowledgeAreasEnum;
use League\Csv\Reader;

class EvaluatorImport
{
    public function importFromFile(): array
    {
        if (!file_exists(getcwd() . '/database/seeders/EvaluatorImport/avaliadores.csv')) {
            return [];
        }

        $data = Reader::createFromPath(getcwd() . '/database/seeders/EvaluatorImport/avaliadores.csv');

        if (!$data->count()) {
            return [];
        }

        $data->setHeaderOffset(0);
        $data->setDelimiter(',');

        $eventUuid = '6e54a1a8-99ec-45a1-9c9e-61c01f89117b';

        $formattedToInsert = [];

        foreach ($data as $row) {
            $knowledgeAreasArray = explode(', ', $row['Quais destas áreas de conhecimento você estaria apto a avaliar?']);

            $knowledgeAreas = array_map(function ($value) {
                return KnowledgeAreasEnum::findByName($value)?->value;
            }, $knowledgeAreasArray);

            $formattedToInsert[] = [
                'event_uuid'     => $eventUuid,
                'name'           => $row['Nome completo'],
                'email'          => $row['Endereço de e-mail'],
                'password'       => $row['Digite por favor os quatro primeiros dígitos do seu CPF. (sem pontuação. Exemplo: 9999)'],
                'knowledgeAreas' => $knowledgeAreas,
            ];
        }

        return $formattedToInsert;
    }
}