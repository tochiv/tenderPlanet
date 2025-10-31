<?php

namespace App\Actions\Tender;

use DiDom\Document;

class ParseClosedTenderAction
{
    private function rmRec($path)
    {
        if (is_file($path)) return unlink($path);
        if (is_dir($path)) {
            foreach (scandir($path) as $p) if (($p != '.') && ($p != '..'))
                $this->rmRec($path . DIRECTORY_SEPARATOR . $p);
            return rmdir($path);
        }
        return false;
    }
    private function saveHTML(string $url, array $headers, $file)
    {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_COOKIEFILE, storage_path() . '/app/tenders/' . '/cookie.txt');
        curl_setopt($ch, CURLOPT_COOKIEJAR, storage_path() . '/app/tenders/' . '/cookie.txt');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_FILE, $file);
        curl_exec($ch);
        curl_close($ch);

        if (curl_getinfo($ch)['http_code'] == 404) {
            return false;
        }

        if (!empty(curl_getinfo($ch)['redirect_url'])) {
            $this->saveHTML(curl_getinfo($ch)['redirect_url'], $headers, $file);
            fclose($file);
        }

        return $ch;
    }

    public function parse(string $number)
    {
        $headers = [
            'cache-control: max-age=0',
            'upgrade-insecure-requests: 1',
            'user-agent: Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.97 Safari/537.36',
            'sec-fetch-user: ?1',
            'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3',
            'x-compress: null',
            'sec-fetch-site: none',
            'sec-fetch-mode: navigate',
            'accept-encoding: deflate, br',
            'accept-language: ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7',
        ];

        $url = 'https://zakupki.gov.ru/epz/order/notice/ea20/view/supplier-results.html?regNumber=' . $number;

        if (file_exists(storage_path() . '/app/tenders/' . trim($number))) {
            $this->rmRec(storage_path() . '/app/tenders/' . trim($number));
        }

        mkdir(storage_path() . '/app/tenders/' . trim($number));

        $filename = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-close.html';

        $path = @fopen($filename, 'w');

        if (!$this->saveHTML($url, $headers, $path)) {
            return false;
        }

        $document = new Document($filename, true);

        $links = $document->find('a');

        foreach ($links as $link) {
            if (str_contains($link->href, 'printForm') && str_contains($link->href, 'contractReestrNumber')) {
                $downloadLink = $link->href;
            }
        }

        $link = 'https://zakupki.gov.ru' . $downloadLink;

        $contract = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-contract.html';

        $path = @fopen($contract, 'w');

        if (!$this->saveHTML($link, $headers, $path)) {
            return false;
        }

        $document = new Document($contract, true);

        $tables = $document->find('.inextricable');

        $featuresTable = [];

        foreach ($tables as $table) {
            if ($table->has('center') &&
                str_contains($table->first('center')->text(), 'Объект закупки')
            ) {
                $featuresTable = $table->find('tr');
                break;
            }
        }

        $result = [];

        foreach ($featuresTable as $tr) {
            if (count($tr->find('td')) > 3) {
                $result[] = [
                    'NUMBER' => trim($tr->find('td')[0]->text()),
                    'NAME' => trim($tr->find('td')[1]->text()),
                    'TYPE' => trim($tr->find('td')[2]->text()),
                    'KTRU' => trim($tr->find('td')[3]->text()),
                    'QUANTITY' => stristr(trim($tr->find('td')[4]->text()), " ", true),
                    'FEATURE' => trim($tr->find('td')[5]->text()),
                    'UNIT_PRICE' => trim($tr->find('td')[6]->text()),
                    'PRICE' => trim($tr->find('td')[9]->text())
                ];
            }
        }


        foreach ($featuresTable as $tr) {
            if (count($tr->find('td')) == 2) {
                $factPrice = $tr->find('td')[1]->text();
            }
        }


        $infoTable = [];

        foreach ($tables as $table) {
            if ($table->has('center') &&
                str_contains($table->first('center')->text(), 'Информация о поставщиках')
            ) {
                $infoTable = $table->find('tr');
                break;
            }
        }

        foreach ($infoTable as $tr) {
            if (count($tr->find('td')) > 3 &&
                floatval(trim($tr->find('td')[5]->text())) != 0
                && strlen(trim($tr->find('td')[5]->text())) > 3) {
                $result += [
                    'INN' => trim($tr->find('td')[5]->text()),
                    'FACT_PRICE' => $factPrice
                ];
            }

        }

        return $result;
    }
}