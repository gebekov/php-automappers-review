<?php

class OutputItem
{
    public function __construct(
        public int $userId,
        public string $firstName,
        public string $lastName,
    ) {
    }
}

class OutputList
{
    /** @var list<OutputItem> */
    public array $items = [];
}

class ProfileInformation
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {
    }
}

use AutoMapper\Attribute\MapTo;
use AutoMapper\Attribute\MapToContext;

class User
{
    /**
     * @param int $id
     * @param list<UserDomainAccount> $userDomainAccounts
     */
    public function __construct(
        #[MapTo(OutputItem::class, property: 'userId')]
        public int $id,
        public array $userDomainAccounts = [],
    ) {
    }

    public function getUserDomainAccount(int $userDomainId): ?UserDomainAccount
    {
        return array_find(
            $this->userDomainAccounts,
            static fn($userDomainAccount): bool => $userDomainAccount->userDomainId === $userDomainId
        );
    }

    #[MapTo(OutputItem::class)]
    public function getFirstName(
        #[MapToContext('userDomainId')] int $userDomainId
    ): string {
        return $this->getUserDomainAccount($userDomainId)?->lastProfileInformation->firstName ?? '';
    }

    #[MapTo(OutputItem::class)]
    public function getLastName(
        #[MapToContext('userDomainId')] int $userDomainId
    ): string {
        return $this->getUserDomainAccount($userDomainId)?->lastProfileInformation->lastName ?? '';
    }
}

class UserDomainAccount
{
    public function __construct(
        public int $userDomainId,
        public ProfileInformation $lastProfileInformation,
    ) {
    }
}
