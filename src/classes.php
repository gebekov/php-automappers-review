<?php

use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class OutputItem
{
    public function __construct(
        #[Map(source: 'user', transform: new ReadNestedProperty('id'))]
        public int $userId,
        #[Map(source: 'lastProfileInformation', transform: new ReadNestedProperty('firstName'))]
        public string $firstName,
        #[Map(source: 'lastProfileInformation', transform: new ReadNestedProperty('lastName'))]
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
        public User $user,
        public ProfileInformation $lastProfileInformation,
    ) {
    }
}

readonly class ReadNestedProperty implements TransformCallableInterface
{
    public function __construct(
        private string $property,
    ) {}

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {

        return $value->{$this->property};
    }
}