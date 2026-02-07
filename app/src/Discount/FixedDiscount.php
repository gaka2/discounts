<?php

declare(strict_types=1);

namespace App\Discount;

use App\Discount\Contracts\DiscountInterface;
use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use App\Model\Price;
use App\ValueObject\Currency;
use Webmozart\Assert\Assert;

class FixedDiscount implements DiscountInterface
{
    public function __construct(
        private readonly int $value,
        private readonly Currency $currency,
    ) {
        Assert::greaterThan($value, 0);
    }

    public function apply(ProductInterface $product): PriceInterface
    {
        $price = $product->getPrice();

        Assert::true($this->currency->equals($price->getCurrency()));

        return new Price(max(0, $price->getAmount() * $product->getQuantity() - $this->value), $price->getCurrency());    
    }
}
