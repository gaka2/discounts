<?php

declare(strict_types=1);

namespace App\Discount;

use App\Discount\Contracts\DiscountInterface;
use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use App\Model\Price;
use Webmozart\Assert\Assert;

class PercentageDiscount implements DiscountInterface
{
    public function __construct(
        private readonly int $value,
    ) {
        Assert::range($value, 0, 100);
    }

    public function apply(ProductInterface $product): PriceInterface
    {
        $price = $product->getPrice();

        return new Price(intval($price->getAmount() * (1 - $this->value/100)) * $product->getQuantity(), $price->getCurrency());    
    }
}
