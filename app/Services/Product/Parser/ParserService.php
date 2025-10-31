<?php

namespace App\Services\Product\Parser;

use DOMDocument;

class ParserService
{
    public function getTable(string $path)
    {
        if ($this->getdata($path)) {
            return $this->getdata($path);
        } else {
            return false;
        }
    }

    public function getdata(string $path)
    {
        $contents = file_get_contents($path);

        if ($contents == '') {
            return false;
        }

        $DOM = new DOMDocument;
        libxml_use_internal_errors(true);
        $DOM->loadHTML($contents);
        libxml_use_internal_errors(false);
        $items = $DOM->getElementsByTagName('tr');
        $return = [];

        foreach ($items as $node) {
            $return[] = $this->tdrows($node->childNodes);
        }

        return array_values(array_filter($return));
    }

    protected function tdrows($elements): array
    {
        $str = array();
        foreach ($elements as $element) {
            $string = htmlentities(trim($element->nodeValue), null, 'utf-8');
            if ($string != '') {
                $string = html_entity_decode(preg_replace("/&#?[a-z0-9]+;/i", "", trim($string)));
                $str[] = preg_replace('/\s+/', ' ', trim($string));
            }
        }

        return array_values(array_filter($str));
    }

    public function unzip(string $zipFilePath, string $extractDirPath)
    {
        $zip = new \ZipArchive;
        $res = $zip->open($zipFilePath);
        if ($res === TRUE) {
            $zip->extractTo($extractDirPath);
            $zip->close();
            return TRUE;
        } else {
            return FALSE;
        }
    }
}
