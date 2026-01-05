<?php

use Symfony\Component\ObjectMapper\ObjectMapper;

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../src/autoload.php';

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
$output = new OutputList();
$userDomainId = 1;

// MAPPING
$objectMapper = new ObjectMapper();

foreach ($users as $user) {
    $outputItem = $objectMapper->map($user, OutputItem::class);
    $objectMapper->map($user->getUserDomainAccount($userDomainId), $outputItem);
    $output->items[] = $outputItem;
}

// OUTPUT
result('Native', $output);