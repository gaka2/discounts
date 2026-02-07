<?php

declare(strict_types=1);

namespace App\Model\Contracts;

use App\ValueObject\Currency;

interface PriceInterface
{
    public function getAmount(): int;

    public function getCurrency(): Currency;

    public function add(self $another): self;
}
