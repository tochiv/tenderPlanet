<?php

namespace App\Actions\Client;

use Dadata\DadataClient;

class GetClientByInnAction
{
    private const DADATA_KEY = '25dd65cc179e8087f1e44eaa5e6b4822af4b786a';
    public function getClient(string $inn) : array
    {
        $dadata = new DadataClient(self::DADATA_KEY, null);

            $temp = $dadata->findById("party", $inn, 1);
            $result = [
                'CLIENT' => [
                    'NAME' => $temp[0]['data']['name']['full'] ?? 'Не определено',
                    'NAME_SHORT' => $temp[0]['data']['name']['short'] ?? 'Не определено',
                    'INN' => $inn,
                    'KPP' => $temp[0]['data']['kpp'] ?? 'Не определено',
                    'OGRN' => $temp[0]['data']['ogrn'] ?? 'Не определено',
                    'ADDRESS' => $temp[0]['data']['address']['unrestricted_value'] ?? 'Не определено',
                    'DIRECTOR_BY' => $temp[0]['data']['management']['name'] ?? 'Не определено',
                    'DIRECTOR_POST' => $temp[0]['data']['management']['post'] ?? 'Не определено'
                ]
            ];

        return $result;
    }
}