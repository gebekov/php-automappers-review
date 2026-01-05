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

class User
{
    /**
     * @param int $id
     * @param list<UserDomainAccount> $userDomainAccounts
     */
    public function __construct(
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
}

class UserDomainAccount
{
    public function __construct(
        public int $userDomainId,
        public ProfileInformation $lastProfileInformation,
    ) {
    }
}
