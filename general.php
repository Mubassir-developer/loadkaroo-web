<?php
error_reporting(1);

use Dotenv\Dotenv;

require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();


function url(): string
{
    return $_ENV['APP_URL'];
}
function baseUrl(string $url): string
{
    return url() . '/' . ltrim($url, "/\\");
}
function getCities(): array
{
    return [
        'Lahore',
        'Karachi',
        'Islamabad',
        'Faisalabad',
        'Haiderabad',
        'Other',
    ];
}
function dd($d)
{
    echo "<pre>";
    print_r($d);
    echo "</pre>";
    die();
}
function createSelectOptions(array $options, string $placeHolder = 'Select Your Option', $default = ''): string
{
    $_return = "<option value='' disabled selected>$placeHolder</option>";
    foreach ($options as $key => $option) {
        $isSelected = $option === $default ? 'selected' : '';
        $_return .= "<option value='$key' $isSelected>$option</option>";
    }
    return $_return;
}
