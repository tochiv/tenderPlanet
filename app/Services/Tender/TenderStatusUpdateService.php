<?php

namespace App\Services\Tender;

use App\Actions\Tender\UpdateStatusAction;
use DiDom\Document;
use function Laravel\Prompts\text;

class TenderStatusUpdateService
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

    public function get(string $number)
    {
        $url = 'https://zakupki.gov.ru/epz/order/notice/ea20/view/supplier-results.html?regNumber=' . trim($number);

        if (file_exists(storage_path() . '/app/tenders/' . trim($number))) {
            $this->rmRec(storage_path() . '/app/tenders/' . trim($number));
        }

        mkdir(storage_path() . '/app/tenders/' . trim($number));

        $filename = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-close.html';

        $file = @fopen($filename, 'w');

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

        $this->saveHTML($url, $headers, $file);

        $document = new Document($filename, true);

        $tables = $document->find('.blockInfo__table.tableBlock');

        $contractTable = [];

        foreach ($tables as $table) {
            if ($table->first('.tableBlock__col.tableBlock__col_header')->text() == 'Номер реестровой записи') {
                $contractTable = $table;
                break;
            }
        }

        $tableColumns = $contractTable->first('td.tableBlock__col')->lastChild()->text();

        $status = trim($tableColumns);

        return $status;
    }

    public function saveHTML(string $url, array $headers, $file)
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

        if (!empty(curl_getinfo($ch)['redirect_url'])) {
            $this->saveHTML(curl_getinfo($ch)['redirect_url'], $headers, $file);
            fclose($file);
        }

        return $ch;
    }
}
