<?php

use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\ObjectMapper\Condition\TargetClass;

class OutputItem
{
    public function __construct(
        public int $userId,
        public string $firstName = '',
        public string $lastName = '',
    ) {
    }
}

class OutputList
{
    /** @var list<OutputItem> */
    public array $items = [];
}

#[Map(target: OutputItem::class)]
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
        #[Map(target: 'userId', if: new TargetClass(OutputItem::class))]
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
        #[Map(if: new TargetClass(OutputItem::class), transform: [self::class, 'mapProfileToOutput'])]
        public ProfileInformation $lastProfileInformation,
    ) {
    }

    public static function mapProfileToOutput(ProfileInformation $profile, self $source, OutputItem $target): void
    {
        $target->firstName = $profile->firstName;
        $target->lastName = $profile->lastName;
    }
}
