<?php

declare(strict_types=1);

namespace App\Model;

use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use Webmozart\Assert\Assert;

final class Product implements ProductInterface
{
    public function __construct(
        private readonly string $code,
        private readonly PriceInterface $price,
        private readonly int $quantity,
    ) {
        Assert::stringNotEmpty($code);  
        Assert::greaterThanEq($quantity, 1);
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getPrice(): PriceInterface
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
