<?php

declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\PercentageDiscount;
use App\Model\Product;
use App\Model\Price;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class PercentageDiscountTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingNegativeDiscount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PercentageDiscount(-10);
    }

    public function testShouldThrowExceptionWhenCreatingDiscountGreaterThan100Percent(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new PercentageDiscount(101);
    }

    public function testApplyForSingleProduct(): void
    {
        $percentageDiscount = new PercentageDiscount(50);
    
        $product = new Product('product_code', new Price(10, Currency::fromString('PLN')), 1);
        
        $priceAfterDiscount = $percentageDiscount->apply($product);

        $this->assertEquals(5, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }

    public function testApplyForTwoProducts(): void
    {
        $percentageDiscount = new PercentageDiscount(25);
    
        $product = new Product('product_code', new Price(100, Currency::fromString('PLN')), 2);
        
        $priceAfterDiscount = $percentageDiscount->apply($product);

        $this->assertEquals(150, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }
}
