<?php

declare(strict_types=1);

namespace App\Discount;

use App\Discount\Contracts\DiscountInterface;
use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use App\Model\Price;
use App\ValueObject\Currency;
use Webmozart\Assert\Assert;

abstract class AbstractProductSpecificDiscount implements DiscountInterface
{
    public function __construct(
        private readonly array $productCodes,
    ) {
        Assert::allString($productCodes);
    }

    final public function apply(ProductInterface $product): PriceInterface
    {
        if (!in_array($product->getCode(), $this->productCodes, true)) {
            return $product->getPrice();
        }

        return $this->doApply($product);   
    }

    abstract protected function doApply(ProductInterface $product): PriceInterface;
}
