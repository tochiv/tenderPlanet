<?php

namespace App\Actions\Tender;

use App\Models\Tender;
use DiDom\Document;

class ProductParseAction
{
    function cleanData($str)
    {
        $str = mb_eregi_replace("[^0-9,]", '', $str);
        return $str;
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

    public function cutToNumber(string $string): string
    {
        return substr($string, strcspn($string, '0123456789'));
    }

    public function getProducts(string $number, string $lotId): array|bool
    {
        $url = "https://zakupki.gov.ru/epz/order/notice/ea20/view/positionsPage.html?pageNumber=1&recordsPerPage=200&lotId=$lotId&regNumber=$number";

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

        $fileName = storage_path() . '/app/tenders/' . $number . '/' . $number . '-products.html';
        $file = @fopen($fileName, 'w');

        $this->saveHTML($url, $headers, $file);

        $document = new Document($fileName, true);

        $arTovar = [];
        $features = [];

        if ($document->has('.blockInfo__table')) {
            $tovarTable = $document->first('.blockInfo__table');
            foreach ($tovarTable->find('tr[style=display: none]') as $tableTR) {
                $findTD = $tableTR->find('tbody td');
                $feature = '';
                foreach ($findTD as $td) {
                    $feature .= trim($td->text()) . '-';
                }
                $features[] = $feature;
            }

            $features = array_values(array_filter($features));

            foreach ($tovarTable->find('tbody tr.tableBlock__row') as $k => $tableTR) {
                $findTD = $tableTR->find('td');
                if (isset($findTD[4])) {
                    if (trim($findTD[4]->text()) != "" && floatval(trim($findTD[4]->text())) == 0) {
                        $arTovar[] = [
                            'CODE' => explode("\n", trim($findTD[1]->text()))[4] ?? trim($findTD[1]->text()),
                            'NAIMENOVANIE' => explode("\n", trim($findTD[2]->text()))[0],
                            'ED_IZM' => trim($findTD[4]->text()),
                            'QUANTITY' => ($this->cleanData($findTD[5]->text()) == '' ? 1 : $this->cleanData($findTD[5]->text())),
                            'PRICE_ED' => $this->cleanData($findTD[6]->text()),
                            'SUMMA' => $this->cleanData($findTD[7]->text()),
                        ];
                    } else {
                        $arTovar[] = [
                            'CODE' => explode("\n", trim($findTD[1]->text()))[4] ?? trim($findTD[1]->text()),
                            'NAIMENOVANIE' => explode("\n", trim($findTD[2]->text()))[0],
                            'ED_IZM' => trim($findTD[3]->text()),
                            'QUANTITY' => ($this->cleanData($findTD[4]->text()) == '' ? 1 : $this->cleanData($findTD[4]->text())),
                            'PRICE_ED' => $this->cleanData($findTD[5]->text()),
                            'SUMMA' => $this->cleanData($findTD[6]->text()),
                        ];
                    }
                } else {
                    continue;
                }

            }

            foreach ($features as $featureKey => $feature) {
                foreach ($arTovar as $productKey => $product) {
                    if ($featureKey == $productKey) {
                        $arTovar[$productKey] += [
                            'FEATURE' => $feature
                        ];
                    }
                }
            }

        } else {
            return false;
        }

        return $arTovar;
    }

    public function handle(string $number, string $lot_id)
    {
        return $this->getProducts(trim($number), $lot_id);
    }
}
