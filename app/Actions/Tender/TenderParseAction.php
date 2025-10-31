<?php

namespace App\Actions\Tender;

use Dadata\DadataClient;
use DiDom\Document;

class TenderParseAction
{
    private const DADATA_KEY = '25dd65cc179e8087f1e44eaa5e6b4822af4b786a';

    private const INFO_BLOCK_NAME = 'Информация о процедуре закупки';

    private const PRICE_BLOCK_NAME = 'Начальная (максимальная) цена контракта';

    private const TOVAR_BLOCK_NAME = 'Информация об объекте закупки';

    private const FINAL_DATA = 'Дата подведения итогов определения поставщика (подрядчика, исполнителя)';

    private const INN_TITLE = 'Идентификационный код закупки (ИКЗ)';

    private const COMMON_INFO = 'Общая информация о закупке';

    private const MAIN_CLIENT = 'Размещение осуществляет';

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
        string $lotId,
        array  $companyData,
        string $dateStart,
        string $dateEnd,
        string $dateItog,
        int    $flag
    )
    {
        return [
            'NUM' => $number,
            'PRICE_PLAN' => $price,
            'LOT_ID' => $lotId,
            'REGION' => $companyData[0]['data']['address']['data']['region_with_type'],
            'CLIENT' => [
                'NAME' => $companyData[0]['data']['name']['full'] ?? 'Не определено',
                'NAME_SHORT' => $companyData[0]['data']['name']['short'] ?? 'Не определено',
                'INN' => $companyData[0]['data']['inn'],
                'KPP' => $companyData[0]['data']['kpp'] ?? 'Не определено',
                'OGRN' => $companyData[0]['data']['ogrn'] ?? 'Не определено',
                'ADDRESS' => $companyData[0]['data']['address']['unrestricted_value'] ?? 'Не определено',
                'DIRECTOR_BY' => $companyData[0]['data']['management']['name'],
                'DIRECTOR_POST' => $companyData[0]['data']['management']['post'],
            ],
            'DATES' => [
                'START' => $dateStart,
                'END' => $dateEnd,
                'ITOG' => $dateItog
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
        $urlDocs = 'https://zakupki.gov.ru/epz/order/notice/ea20/view/documents.html?regNumber=' . trim($number); // ссылка зависит от статуса тендера
        $urlCommon = 'https://zakupki.gov.ru/epz/order/notice/ea20/view/common-info.html?regNumber=' . trim($number) . "#page-$page";

        if (file_exists(storage_path() . '/app/tenders/' . trim($number))) {
            $this->rmRec(storage_path() . '/app/tenders/' . trim($number));
        }

        mkdir(storage_path() . '/app/tenders/' . trim($number));

        $fileName = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-common.html';
        $fileNameDoc = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-docs.html';
        $fileNameClient = storage_path() . '/app/tenders/' . trim($number) . '/' . trim($number) . '-client.html';

        $file = @fopen($fileName, 'w');
        $fileDoc = @fopen($fileNameDoc, 'w');
        $clientFile = @fopen($fileNameClient, 'w');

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


        if ($this->saveHTML($urlCommon, $headers, $file) == false) {
            return false;
        }
        
        $this->saveHTML($urlDocs, $headers, $fileDoc);
        
        $document = new Document($fileName, true);

        if ($document->first('.cardMainInfo__content.cost')) {
            $price = $document->first('.cardMainInfo__content.cost')->text();

            $price = (float)str_replace(',', '.', $this->cleanData($price));
        } else {
            $price = 0;
        }

        $arDates = $document->find('.row.blockInfo');

        foreach ($arDates as $obDate) {
            if ($obDate->has('h2')) {
                $dateInfo = trim($obDate->first('h2')->text());

                //получаем даты
                if ($dateInfo == self::INFO_BLOCK_NAME) {
                    $dateStart = trim($obDate->find('.section__info')[0]->text());
                    $dateEnd = trim($obDate->find('.section__info')[1]->text());
                    if (trim($obDate->find('.section__title')[2]->text()) == self::FINAL_DATA) {
                        $dateItog = trim($obDate->find('.section__info')[2]->text());
                    } else {
                        $dateItog = trim($obDate->find('.section__info')[3]->text());
                    }
                }
            }

            if (isset($dateInfo) && $dateInfo == self::COMMON_INFO) {
                if (trim($obDate->find('.section__title')[3]->text()) == self::MAIN_CLIENT) {
                    $mainClientLink = $obDate->find('.section__info a')[1]->href;
                }
            }

            //получаем номер для выделения ИНН
            if (isset($dateInfo) && $dateInfo == self::PRICE_BLOCK_NAME) {
                if (trim($obDate->find('.section__title')[2]->text()) == self::INN_TITLE) {
                    $nomerZakupki = $this->cleanData($obDate->find('.section__info')[2]->text());
                } else {
                    $nomerZakupki = $this->cleanData($obDate->find('.section__info')[3]->text());
                }
                if (strlen($nomerZakupki) > 36) {
                    $innArr = str_split($nomerZakupki, 36);
                    foreach ($innArr as $key => $inn) {
                        $innArr[$key] = $this->getINN($inn);
                    }
                    unset($inn);
                } else {
                    $inn = $this->getINN($nomerZakupki);
                }
            }

            //получаем инфу о товарах
            if (isset($dateInfo) && $dateInfo == self::TOVAR_BLOCK_NAME) {
                $lotId = $this->cutToNumber($obDate->first('.blockInfo__table')->parent(1)->getAttribute('id'));
            }
        }

        if (isset($inn)) {
            $companyData = $this->getDadata($inn);
        } else {
            $companyData = $this->getDadata(null, $innArr);
            $this->saveHTML($mainClientLink, $headers, $clientFile);
            $documentClient = new Document($fileNameClient, true);
        }


        if (isset($documentClient) && $documentClient->has('.registry-entry__body-title')) {
            $mainClientINN = $documentClient->find('.registry-entry__body-value')[2]->text();
            $mainCompanyData = $this->getDadata($mainClientINN);
        }
        
        if (count($companyData) > 1) {
            foreach ($companyData as $data) {
                $arResult[] = $this->formCompanyData($number, $price, $lotId, $data, $dateStart, $dateEnd, $dateItog, 0);
            }
            $mainCompanyResult = $this->formCompanyData($number, $price, $lotId, $mainCompanyData, $dateStart, $dateEnd, $dateItog, 1);

            $arResult[] = $mainCompanyResult;
        } else {
            $arResult[] = $this->formCompanyData($number, $price, $lotId, $companyData, $dateStart, $dateEnd, $dateItog, 1);
        }

        $document = new Document($fileNameDoc, true);

        if ($document->has('.blockFilesTabDocs')) {
            $obDocs = $document->first('.blockFilesTabDocs')->find('.attachment');
        } else {
            return false;
        }

        foreach ($obDocs as $obDoc) {
            $linkFile = $obDoc->first('.section__value a')->href;
            $docName = $this->translitString($obDoc->first('.section__value a')->title);
            $this->downloadFile($linkFile, $docName, $number);
            //$arResult['DOCS'][] = $docName;
        }

        return $arResult;
    }
}
