<?php

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../src/autoload.php';

use AutoMapper\AutoMapper;
use AutoMapper\MapperContext;

// GIVEN
$users = [
    new User(
        1,
        [
            new UserDomainAccount(1, new ProfileInformation('John', 'Doe')),
            new UserDomainAccount(2, new ProfileInformation('Joe', 'Shmoe')),
        ]
    )
];
$userDomainId = 1;

// MAPPING
$autoMapper = AutoMapper::create();
$outputItems = $autoMapper->mapCollection(
    $users,
    OutputItem::class,
    [MapperContext::MAP_TO_ACCESSOR_PARAMETER => ['userDomainId' => $userDomainId]]
);

$output = new OutputList();
$output->items = $outputItems;

// OUTPUT
result('AutoMapper', $output);