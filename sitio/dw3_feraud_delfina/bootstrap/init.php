<?php
session_start();

const APP_ROOT = __DIR__ . '/../';
const IMG_PATH = APP_ROOT . '/img/';

require_once __DIR__ . '/autoload.php';

/**
 * @returns string
 */
function imgPath($filepath = ''): string
{
    if (strpos($filepath, '/') !== 0) {
        $filepath = '/' . $filepath;
    }
    return realpath(IMG_PATH) . $filepath;
}
