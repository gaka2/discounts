<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Contracts\PriceInterface;
use App\ValueObject\Currency;
use Webmozart\Assert\Assert;

final class Price implements PriceInterface
{
    public function __construct(
        private readonly int $amount,
        private readonly Currency $currency,
    ) {
        Assert::greaterThanEq($amount, 0);
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function add(PriceInterface $another): self
    {
        Assert::true($this->currency->equals($another->currency));

        return new Price($this->amount + $another->amount, $this->currency);
    }
}
