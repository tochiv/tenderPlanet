<?php

namespace App\Actions\Tender;

use Dadata\DadataClient;
use DiDom\Document;

class ShortTenderParseAction
{
    private const DADATA_KEY = '25dd65cc179e8087f1e44eaa5e6b4822af4b786a';

    private const INFO_BLOCK_NAME = 'Информация о процедуре закупки';

    private const PRICE_BLOCK_NAME = 'Начальная (максимальная) цена контракта';

    private const TOVAR_BLOCK_NAME = 'Информация об объекте закупки';

    private const FINAL_DATA = 'Дата подведения итогов определения поставщика (подрядчика, исполнителя)';

    private const INN_TITLE = 'Идентификационный код закупки (ИКЗ)';

    private const COMMON_INFO = 'Общая информация о закупке';

    private const MAIN_CLIENT = 'Размещение осуществляет';

    private const CLIENT_INFO = 'Сведения о заказчике';

    public function getINN($number)
    {
        $inn = substr($number, 3, 10);
        return $inn;
    }

    function cleanData($str)
    {
        $str = mb_eregi_replace("[^0-9,]", '', $str);
        return $str;
    }

    function rmRec($path)
    {
        if (is_file($path)) return unlink($path);
        if (is_dir($path)) {
            foreach (scandir($path) as $p) if (($p != '.') && ($p != '..'))
                $this->rmRec($path . DIRECTORY_SEPARATOR . $p);
            return rmdir($path);
        }
        return false;
    }

    function translitString($value)
    {
        $converter = array(
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
            'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
            'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
            'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch',
            'ш' => 'sh', 'щ' => 'sch', 'ь' => '', 'ы' => 'y', 'ъ' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        );

        $value = mb_strtolower($value);
        $value = strtr($value, $converter);
        $value = mb_ereg_replace('[^-0-9a-z\.]', '-', $value);
        $value = mb_ereg_replace('[-]+', '-', $value);
        $value = trim($value, '-');

        return $value;
    }

    function downloadFile($link, $filename, $number)
    {
        $filename = storage_path() . '/app/tenders/' . $number . '/' . $filename;
        $file = @fopen($filename, 'w');
        $headers = array(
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
        );

        $ch = curl_init($link);

        curl_setopt($ch, CURLOPT_COOKIEFILE, storage_path() . '/app/tenders/' . '/cookie.txt');
        curl_setopt($ch, CURLOPT_COOKIEJAR, storage_path() . '/app/tenders/' . '/cookie.txt');
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_FILE, $file);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        curl_exec($ch);
        curl_close($ch);
        fclose($file);
    }

    public function cutToNumber(string $string): string
    {
        return substr($string, strcspn($string, '0123456789'));
    }

    public function initCurl(string $url, array $headers, $file)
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

        return $ch;
    }

    public function saveHTML(string $url, array $headers, $file)
    {
        $ch = $this->initCurl($url, $headers, $file);

        if (curl_getinfo($ch)['http_code'] == 404) {
            return false;
        }

        if (!empty(curl_getinfo($ch)['redirect_url'])) {
            $this->saveHTML(curl_getinfo($ch)['redirect_url'], $headers, $file);
            fclose($file);
        }

        return $ch;
    }

    public function formCompanyData(
        string $number,
        string $price,
        array  $companyData,
        string $dateStart,
        string $dateEnd,
        int    $flag
    )
    {
        return [
            'NUM' => $number,
            'PRICE_PLAN' => $price,
            'REGION' => $companyData['data']['address']['data']['region_with_type'],
            'CLIENT' => [
                'NAME' => $companyData['data']['name']['full'] ?? 'Не определено',
                'NAME_SHORT' => $companyData['data']['name']['short'] ?? 'Не определено',
                'INN' => $companyData['data']['inn'],
                'KPP' => $companyData['data']['kpp'] ?? 'Не определено',
                'OGRN' => $companyData['data']['ogrn'] ?? 'Не определено',
                'ADDRESS' => $companyData['data']['address']['unrestricted_value'] ?? 'Не определено',
                'DIRECTOR_BY' => $companyData['data']['management']['name'],
                'DIRECTOR_POST' => $companyData['data']['management']['post'],
            ],
            'DATES' => [
                'START' => $dateStart,
                'END' => $dateEnd
            ],
            'MAIN_CLIENT' => $flag
        ];
    }

    protected function getDadata($inn = null, $innArr = null)
    {
        $dadata = new DadataClient(self::DADATA_KEY, null);

        if (isset($inn) && $dadata->findById("party", $inn, 1)) {
            $companyData = $dadata->findById("party", $inn, 1);
        } elseif (isset($innArr)) {
            foreach ($innArr as $inn) {
                if ($dadata->findById("party", $inn, 1)) {
                    $companyData[] = $dadata->findById("party", $inn, 1);
                }
            }
        } else {
            return false;
        }

        return $companyData;
    }

    public function handle($number): array|bool
    {
        $page = 1;
        $urlDocs = 'https://zakupki.gov.ru/epz/order/notice/notice223/documents.html?regNumber=' . trim($number); // ссылка зависит от статуса тендера
        $urlCommon = 'https://zakupki.gov.ru/epz/order/notice/notice223/common-info.html?regNumber=' . trim($number) . "#page-$page";
        $urlLots = 'https://zakupki.gov.ru/epz/order/notice/notice223/lot-list.html?regNumber=' . trim($number) . "#page-$page";

        if (file_exists(storage_path() . '/app/tenders/' . trim($number))) {
            $this->rmRec(storage_path() . '/app/tenders/' . trim($number));
        }

        mkdir(storage_path() . '/app/tenders/' . trim($number));

        $fileName = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-common.html';
        $fileNameDoc = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-docs.html';
        $fileNameLots = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-lots.html';
        $fileNameClient = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-client.html';

        $file = @fopen($fileName, 'w');
        $fileDoc = @fopen($fileNameDoc, 'w');
        $clientFile = @fopen($fileNameClient, 'w');
        $lotFile = @fopen($fileNameLots, 'w');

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

        //dd($this->initCurl($urlDocs, $headers, $fileDoc));

        if ($this->saveHTML($urlCommon, $headers, $file) == false) {
            return false;
        }

        //dd($this->initCurl($urlDocs, $headers, $fileDoc));

        $this->saveHTML($urlDocs, $headers, $fileDoc);
        $this->saveHTML($urlLots, $headers, $lotFile);

        $document = new Document($fileName, true);

        if ($document->first('.price-block__value')) {
            $price = $document->first('.price-block__value')->text();

            $price = (float)str_replace(',', '.', $this->cleanData($price));
        } else {
            $price = 0;
        }

        $arDates = $document->find('.data-block');

        // получение дат
        foreach ($arDates as $obDate) {
            $dateStart = trim($obDate->find('.data-block__value')[0]->text());
            $dateEnd = trim($obDate->find('.data-block__value')[2]->text());
        }

        //получаем номер для выделения ИНН
        $arINN = $document->find('.col-6.mr-auto');

        foreach ($arINN as $innElement) {
            $inn = $innElement->find('.ml-1.common-text__value')[0]->text();
        }

        if (isset($inn)) {
            $companyData = $this->getDadata($inn);
        }

        foreach ($companyData as $data) {
            $arResult[] = $this->formCompanyData($number, $price, $data, $dateStart, $dateEnd, 1);
        }

        $document = new Document($fileNameDoc, true);

        if ($document->has('.attachment__value div')) {
            $obDocs = $document->find('.attachment__value div a');
        } else {
            return false;
        }

        foreach ($obDocs as $obDoc) {
            if (str_contains($obDoc->href, 'download.html')) {
                $link = 'https://zakupki.gov.ru/' . $obDoc->href;
            }

            if (trim($obDoc->text()) != "") {
                $docName =  $this->translitString(trim($obDoc->text()));

            }

            if (isset($link) && isset($docName)) {
                $this->downloadFile($link, $docName, $number);
                $arResult['DOCS'][] = $docName;
            }
        }

        $document = new Document($fileNameLots, true);

        if ($document->has('.table')) {
            $obDocs = $document->find('.table.mb-0 tbody td');
        }


        $lot = [];

        foreach ($obDocs as $obDoc) {
            if (trim($obDoc->text()) != "") {
                $lot[] = trim(trim($obDoc->text()));
            }
        }

        $arResult['LOT'] = $lot;

        return $arResult;
    }
}
