<?php

declare(strict_types=1);

namespace App\Discount;

use App\Discount\Contracts\DiscountInterface;
use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use App\ValueObject\Currency;
use Webmozart\Assert\Assert;

class VolumeDiscount implements DiscountInterface
{
    private readonly FixedDiscount $fixedDiscount;

    public function __construct(
        int $value,
        Currency $currency,
        private readonly int $volumeThreshold,
    ) {
        Assert::greaterThan($volumeThreshold, 0);

        $this->fixedDiscount = new FixedDiscount($value, $currency);        
    }

    public function apply(ProductInterface $product): PriceInterface
    {
        if ($product->getQuantity() < $this->volumeThreshold) {
             return $product->getPrice();
        }

        return $this->fixedDiscount->apply($product);
    }
}
