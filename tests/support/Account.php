<?php

declare(strict_types=1);

namespace uiawesome\html\field\tests\support;

use DateTimeImmutable;
use SensitiveParameter;
use uiawesome\model\attribute\{Date, Label, ListOf, Range};

/**
 * Class of a form with every kind of value.
 */
final readonly class Account
{
    /**
     * @param list<Topic> $topics
     */
    public function __construct(
        #[Label('Email address', hint: 'We never share it.', placeholder: 'name@example.com')]
        public Email $email,
        #[SensitiveParameter]
        public string $password,
        public Address $address,
        public Topic $topic,
        #[ListOf(Topic::class)]
        public array $topics = [],
        #[Range(18, 120)]
        public int|null $age = null,
        #[Date('Y-m-d')]
        public DateTimeImmutable|null $birthday = null,
        public string $notes = '',
        public bool $newsletter = true,
    ) {}
}
