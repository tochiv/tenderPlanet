<?php

namespace App\Services\Product\Parser;

use Illuminate\Support\Facades\Process;

class ParsToHtml
{
    public function parse(string $dir, string $filename)
    {
        return Process::path($dir)
            ->run('libreoffice --invisible --convert-to html ' . $filename)
            ->output();
    }

    public function unzip(string $dir, string $filename)
    {
        return Process::path($dir)
            ->run("unzip -d '". $dir ."' '".$filename . "'")
            ->output();
    }

    public function translit($s) {
        $s = (string) $s; // преобразуем в строковое значение
        $s = trim($s); // убираем пробелы в начале и конце строки
        $s = function_exists('mb_strtolower') ? mb_strtolower($s) : strtolower($s); // переводим строку в нижний регистр (иногда надо задать локаль)
        $s = strtr($s, array('а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'j','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'c','ч'=>'ch','ш'=>'sh','щ'=>'shch','ы'=>'y','э'=>'e','ю'=>'yu','я'=>'ya','ъ'=>'','ь'=>''));
        return $s; // возвращаем результат
    }
}
