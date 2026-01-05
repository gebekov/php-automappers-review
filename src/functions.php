<?php

function result(string $mapperName, mixed $result): void
{
    echo $mapperName . PHP_EOL . PHP_EOL;
    print_r($result);
    echo str_repeat('-', 5) . PHP_EOL;
}