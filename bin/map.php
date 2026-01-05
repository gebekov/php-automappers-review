<?php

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
foreach ($users as $user) {
    $output->items[] = new OutputItem(
        $user->id,
        $user->getUserDomainAccount($userDomainId)->lastProfileInformation->firstName,
        $user->getUserDomainAccount($userDomainId)->lastProfileInformation->lastName,
    );
}

// OUTPUT
result('Native', $output);