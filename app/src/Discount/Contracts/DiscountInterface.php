<?php

declare(strict_types=1);

namespace App\Discount\Contracts;

use App\Model\Contracts\PriceInterface;
use App\Model\Contracts\ProductInterface;

interface DiscountInterface
{
    public function apply(ProductInterface $product): PriceInterface;
}
