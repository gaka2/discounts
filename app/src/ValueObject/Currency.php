<?php

declare(strict_types=1);

namespace App\ValueObject;

use Webmozart\Assert\Assert;

final class Currency
{
    private function __construct(
        private readonly string $code,
    ) {
        Assert::stringNotEmpty($code);
    }

    public static function fromString(string $code): self
    {
        return new self($code);
    }

    public function equals(self $another): bool
    {
        return $this->code === $another->code;
    }

    public function getCode(): string
    {
        return $this->code;
    }
}
