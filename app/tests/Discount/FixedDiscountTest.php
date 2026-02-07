<?php

declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\FixedDiscount;
use App\Model\Product;
use App\Model\Price;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class FixedDiscountTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingNegativeDiscount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new FixedDiscount(-10, Currency::fromString('PLN'));
    }

    public function testApplyForSingleProductWhenItsValueIsLowerThanDiscount(): void
    {
        $fixedDiscount = new FixedDiscount(100, Currency::fromString('PLN'));
    
        $product = new Product('product_code', new Price(90, Currency::fromString('PLN')), 1);
        
        $priceAfterDiscount = $fixedDiscount->apply($product);

        $this->assertEquals(0, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }

    public function testApplyForSingleProductWhenItsValueIsBiggerThanDiscount(): void
    {
        $fixedDiscount = new FixedDiscount(100, Currency::fromString('EUR'));
    
        $product = new Product('product_code', new Price(210, Currency::fromString('EUR')), 1);
        
        $priceAfterDiscount = $fixedDiscount->apply($product);

        $this->assertEquals(110, $priceAfterDiscount->getAmount());
        $this->assertEquals('EUR', $priceAfterDiscount->getCurrency()->getCode());
    }

    public function testApplyForTwoProducts(): void
    {
        $fixedDiscount = new FixedDiscount(100, Currency::fromString('PLN'));
    
        $product = new Product('product_code', new Price(120, Currency::fromString('PLN')), 2);
        
        $priceAfterDiscount = $fixedDiscount->apply($product);

        $this->assertEquals(140, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }

    public function testShouldThrowExceptionWhenDiscountCurrencyIsDifferentFromProductCurrency(): void
    {
        $fixedDiscount = new FixedDiscount(100, Currency::fromString('PLN'));
    
        $product = new Product('product_code', new Price(200, Currency::fromString('EUR')), 1);

        $this->expectException(InvalidArgumentException::class);

        $fixedDiscount->apply($product);
    }
}
