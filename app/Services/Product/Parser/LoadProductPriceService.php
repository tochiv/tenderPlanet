<?php

namespace App\Services\Product\Parser;

use App\Models\Tender;

class LoadProductPriceService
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

    public function loadPrices(string $tenderNumber)
    {
        $dir = storage_path() . '/app/tenders/' . trim($tenderNumber) . '/';

        foreach (glob($dir . '*.zip') as $file) {
            $this->parserService->unzip($file, $dir);

            $files = scandir($dir);

            foreach ($files as $filename) {
                if ($filename == ".." or $filename == ".") continue;
                $newname = iconv('UTF-8', 'cp437//IGNORE', $filename);
                $newname = iconv('cp437', 'cp865//IGNORE', $newname);
                $newname = iconv('cp866', 'UTF-8//IGNORE', $newname);
                $newname = str_replace(' ', '', $this->parser->translit($newname));
                rename($dir . $filename, $dir . $newname);
            }
        }

        foreach (glob($dir . '*.doc') as $file) {
            if ((strpos($file, 'nmck')) ||
                (strpos($file, 'mnck')) ||
                (strpos($file, 'нмцк')) ||
                (strpos($file, '450')) ||
                (strpos($file, 'raschet-mnc-tochnyy-2')) ||
                (strpos($file, 'obosnovanie')) ||
                (strpos($file, 'onmck'))) {
                $htmlFile = basename($file, 'doc') . 'html';
                $filename = $file;
                break;
            }
        }

        foreach (glob($dir . '*.docx') as $file) {
            if ((strpos($file, 'nmck')) ||
                (strpos($file, 'mnck')) ||
                (strpos($file, '450')) ||
                (strpos($file, 'нмцк')) ||
                (strpos($file, 'raschet-mnc-tochnyy-2')) ||
                (strpos($file, 'obosnovanie')) ||
                (strpos($file, 'onmck'))) {
                $htmlFile = basename($file, 'docx') . 'html';
                $filename = $file;
                break;
            }
        }

        foreach (glob($dir . '*.xls') as $file) {
            if (((strpos($file, 'nmck')) ||
                    (strpos($file, 'нмцк')) ||
                    (strpos($file, '450')) ||
                    (strpos($file, 'raschet-mnc-tochnyy-2')) ||
                    (strpos($file, 'mnck')) ||
                    (strpos($file, 'obosnovanie')) ||
                    (strpos($file, 'onmck')))
                && !strpos($file, '(')
            ) {
                $htmlFile = basename($file, 'xls') . 'html';
                $filename = $file;
                break;
            }
        }

        foreach (glob($dir . '*.xlsx') as $file) {
            if ((strpos($file, 'nmck')) ||
                (strpos($file, 'mnck')) ||
                (strpos($file, 'нмцк')) ||
                (strpos($file, '450')) ||
                (strpos($file, 'raschet-mnc-tochnyy-2')) ||
                (strpos($file, 'obosnovanie')) ||
                (strpos($file, 'onmck'))) {
                $htmlFile = basename($file, 'xlsx') . 'html';
                $filename = $file;
                break;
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

        return $table;
    }
}
