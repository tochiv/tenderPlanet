<?php

namespace App\Services\Product\Parser;

use App\Models\Tender;

class LoadProductFeatureService
{
    protected ParserService $parserService;

    protected ParsToHtml $parser;

    public function __construct(
        ParserService $parserService,
        ParsToHtml    $parser
    )
    {
        $this->parserService = $parserService;
        $this->parser = $parser;
    }

    public function loadFeatures(string $tenderNumber)
    {
        $dir = storage_path() . '/app/tenders/' . trim($tenderNumber) . '/';

//        foreach (glob($dir . '*.zip') as $file) {
//            $this->parserService->unzip($file, $dir);
//        }

        foreach (glob($dir . '*.xls') as $file) {
            if ((strpos($file, 'opisanie')) ||
                (strpos($file, 'tz')) ||
                (strpos($file, 'oisanie')) ||
                (strpos($file, 'obekt-zakupki')) ||
                (strpos($file, 'prilozhenie-3')) ||
                (strpos($file, 'ooz')) ||
                (strpos($file, 'prilozhenie-1-k-izvescheniyu-niti-hirurgicheskie-')) ||
                (strpos($file, 'prilozhenie-3-k-izvescheniyu-proekt-kontrakta-')) ||
                (strpos($file, 'tehnichesk'))) {
                $htmlFile = basename($file, 'xls') . 'html';
                $filename = $file;
            }
        }

        foreach (glob($dir . '*.xlsx') as $file) {
            if ((strpos($file, 'opisanie')) ||
                (strpos($file, 'tz')) ||
                (strpos($file, 'oisanie')) ||
                (strpos($file, 'prilozhenie-3')) ||
                (strpos($file, 'obekt-zakupki')) ||
                (strpos($file, 'ooz')) ||
                (strpos($file, 'prilozhenie-1-k-izvescheniyu-niti-hirurgicheskie-')) ||
                (strpos($file, 'prilozhenie-3-k-izvescheniyu-proekt-kontrakta-')) ||
                (strpos($file, 'tehnichesk'))) {
                $htmlFile = basename($file, 'xlsx') . 'html';
                $filename = $file;
            }
        }

        foreach (glob($dir . '*.doc') as $file) {
            if ((strpos($file, 'opisanie')) ||
                (strpos($file, 'oisanie')) ||
                (strpos($file, 'ooz')) ||
                (strpos($file, 'obekt-zakupki')) ||
                (strpos($file, 'prilozhenie-3')) ||
                (strpos($file, 'tz')) ||
                (strpos($file, 'prilozhenie-1-k-izvescheniyu-niti-hirurgicheskie-')) ||
                (strpos($file, 'prilozhenie-3-k-izvescheniyu-proekt-kontrakta-')) ||
                (strpos($file, 'tehnichesk'))) {
                $htmlFile = basename($file, 'doc') . 'html';
                $filename = $file;
            }
        }

        foreach (glob($dir . '*.docx', GLOB_NOSORT) as $file) {
            if ((strpos($file, 'opisan')) ||
                (strpos($file, 'oisanie')) ||
                (strpos($file, 'ooz')) ||
                (strpos($file, 'obekt-zakupki')) ||
                (strpos($file, 'prilozhenie-3')) ||
                (strpos($file, 'tz')) ||
                (strpos($file, 'tehnich')) ||
                (strpos($file, 'prilozhenie-1-k-izvescheniyu-niti-hirurgicheskie-')) ||
                (strpos($file, 'prilozhenie-3-k-izvescheniyu-proekt-kontrakta-'))) {
                $htmlFile = basename($file, 'docx') . 'html';
                $filename = $file;
            }
        }

        if (isset($filename)) {
            $this->parser->parse($dir, $filename);
        } else {

            return false;
        }

        if (!isset($htmlFile)) {
            return false;
        }

        $path = $dir . $htmlFile;

        if (file_exists($path)) {
            $table = $this->parserService->getTable($path);
        } else {
            return false;
        }

        if ($table === false) {

            return false;
        }

        $result = [];
        $counter = 1;
        $tempString = '';

        foreach ($table as $array) {
            foreach ($array as $key => $string) {
                if (trim($string) == $counter) {
                    $result[$counter]['data'] = $array;
                    $tempString = '';
                } else {
                    $counter--;
                }
                $tempString .= implode('-', $array);
                $result[$counter]['feature'] = trim($tempString);
                $counter++;

                break;
            }
        }

        foreach ($result as $key => $array) {
            if (!isset($array['data'])) {
                unset($result[$key]);
            }
        }

        $result = array_values($result);

        if (empty($result)) {
            return false;
        } else {
            return $result;
        }
    }
}
