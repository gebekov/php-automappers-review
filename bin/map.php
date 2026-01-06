<?php

use Symfony\Component\ObjectMapper\ObjectMapper;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/autoload.php';

// GIVEN
$user = new User(1);
$user->userDomainAccounts[] = new UserDomainAccount(1, $user, new ProfileInformation('John', 'Doe'));
$user->userDomainAccounts[] = new UserDomainAccount(2, $user, new ProfileInformation('Joe', 'Shmoe'));

$users = [$user];
$userDomainId = 1;

$output = new OutputList();

// prepare data for mapping: this is not mapper job
$items = array_map(
    fn(User $user) => array_filter(
        $user->userDomainAccounts,
        fn(UserDomainAccount $uda) => $uda->userDomainId === $userDomainId
    )[0],
    $users
);

// MAPPING
$mapper = new ObjectMapper();
$output->items = array_map(fn(UserDomainAccount $uda) => $mapper->map($uda, OutputItem::class), $items);

// OUTPUT
result('Native', $output);