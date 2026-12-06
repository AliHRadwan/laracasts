<?php

function dd($var)
{
    echo "<pre>";
    var_dump($var);
    echo "</pre>";
    die();
}

function isUrl($value)
{
    return $value === parse_url($_SERVER['REQUEST_RUI'])['path'];
}