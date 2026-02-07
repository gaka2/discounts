<?php

declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\VolumeDiscount;
use App\Model\Product;
use App\Model\Price;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class VolumeDiscountTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingNegativeDiscount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new VolumeDiscount(-10, Currency::fromString('PLN'), 7);
    }

    public function testShouldThrowExceptionWhenThresholdIsNotBiggerThanZero(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new VolumeDiscount(10, Currency::fromString('PLN'), 0);
    }

    public function testApplyForSingleProductWhenThresholdIsTwo(): void
    {
        $volumeDiscount = new VolumeDiscount(10, Currency::fromString('PLN'), 2);
    
        $product = new Product('product_code', new Price(40, Currency::fromString('PLN')), 1);
        
        $priceAfterDiscount = $volumeDiscount->apply($product);

        $this->assertEquals(40, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }

    public function testApplyForTwoProductsWhenThresholdIsTwo(): void
    {
        $volumeDiscount = new VolumeDiscount(10, Currency::fromString('PLN'), 2);
    
        $product = new Product('product_code', new Price(40, Currency::fromString('PLN')), 2);
        
        $priceAfterDiscount = $volumeDiscount->apply($product);

        $this->assertEquals(70, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }
}
