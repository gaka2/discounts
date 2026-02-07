<?php

declare(strict_types=1);

namespace App\Service;

use App\Discount\Contracts\DiscountInterface;
use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;
use App\Model\Price;
use App\Model\Product;
use Webmozart\Assert\Assert;

final class TotalValueCalculator
{
    public function __construct(
        private readonly array $discounts,
    ) {
        Assert::allIsInstanceOf($discounts, DiscountInterface::class);
    }

    public function applyDiscounts(array $products): PriceInterface
    {
        Assert::notEmpty($products);
        Assert::allIsInstanceOf($products, ProductInterface::class);

        $totalPrice = new Price(0, $products[0]->getPrice()->getCurrency());

        foreach ($products as $product) {
            $productAfterDiscounts = $product;

            foreach ($this->discounts as $discount) {
                $priceAfterDicount = $discount->apply($productAfterDiscounts);
                
                $productAfterDiscounts = new Product($product->getCode(), $priceAfterDicount, $product->getQuantity());
            }

            $totalPrice = $totalPrice->add($productAfterDiscounts->getPrice());
        }

        return $totalPrice;
    }
}
