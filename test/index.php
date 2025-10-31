<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory as Excel;

$inputFileName = 'rnmck.xlsx';
$inputFileType = 'Xlsx';

$obSpreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
$arData = $obSpreadsheet->getActiveSheet()->toArray();

var_dump($arData);