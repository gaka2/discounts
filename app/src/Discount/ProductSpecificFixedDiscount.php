<?php

declare(strict_types=1);

namespace App\Discount;

use App\Discount\Contracts\DiscountInterface;
use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use App\ValueObject\Currency;

class ProductSpecificFixedDiscount extends AbstractProductSpecificDiscount implements DiscountInterface
{
    private readonly FixedDiscount $fixedDiscount;

    public function __construct(
        int $value,
        Currency $currency,
        array $productCodes,
    ) {
        parent::__construct($productCodes);

        $this->fixedDiscount = new FixedDiscount($value, $currency);
    }

    protected function doApply(ProductInterface $product): PriceInterface
    {
        return $this->fixedDiscount->apply($product);
    }
}
