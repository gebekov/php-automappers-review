<?php

use AutoMapperPlus\AutoMapper;
use AutoMapperPlus\AutoMapperInterface;
use AutoMapperPlus\Configuration\AutoMapperConfig;

require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../src/autoload.php';

// CONFIG
$config = new AutoMapperConfig();
$config
    ->registerMapping(User::class, OutputItem::class)
    ->forMember('userId', function (User $source) {
        return $source->id;
    })
    ->forMember('firstName', function (User $source, AutoMapperInterface $mapper, array $context) {
        return $source->getUserDomainAccount($context['user_domain_id'])->lastProfileInformation->firstName;
    })
    ->forMember('lastName', function (User $source, AutoMapperInterface $mapper, array $context) {
        return $source->getUserDomainAccount($context['user_domain_id'])->lastProfileInformation->lastName;
    });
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
$mapper = new AutoMapper($config);

foreach ($users as $user) {
    $output->items[] = $mapper->map($user, OutputItem::class, ['user_domain_id' => $userDomainId]);
}

// OUTPUT
result('AutoMapperPlus', $output);