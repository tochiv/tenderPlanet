<?php

function formatDate(string $date): string
{
    if (strstr($date, '(', true)) {
        return date('Y.m.d H:i:s', strtotime(trim(strstr($date, '(', true))));
    } else {
        return date('Y.m.d H:i:s', strtotime($date));
    }

}

function str_replace_once($search, $replace, $text)
{
    $pos = strpos($text, $search);
    return $pos !== false ? substr_replace($text, $replace, $pos, strlen($search)) : $text;
}

function rmRec($path)
{
    if (is_file($path)) return unlink($path);
    if (is_dir($path)) {
        foreach (scandir($path) as $p) if (($p != '.') && ($p != '..'))
            rmRec($path . DIRECTORY_SEPARATOR . $p);
        return rmdir($path);
    }
    return false;
}