<?php

declare(strict_types=1);

namespace App\Tests\Discount;

use App\Discount\ProductSpecificFixedDiscount;
use App\Model\Product;
use App\Model\Price;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class ProductSpecificFixedDiscountTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingDiscountForIncorrectProductCode(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ProductSpecificFixedDiscount(10, Currency::fromString('PLN'), [null]);
    }

    public function testApplyForSingleProductWhenItIsNotOnTheList(): void
    {
        $discount = new ProductSpecificFixedDiscount(20, Currency::fromString('PLN'), ['another_code']);
    
        $product = new Product('product_code', new Price(100, Currency::fromString('PLN')), 1);
        
        $priceAfterDiscount = $discount->apply($product);

        $this->assertEquals(100, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }

    public function testApplyForSingleProductWhenItIsOnTheList(): void
    {
        $discount = new ProductSpecificFixedDiscount(20, Currency::fromString('PLN'), ['product_code']);
    
        $product = new Product('product_code', new Price(100, Currency::fromString('PLN')), 1);
        
        $priceAfterDiscount = $discount->apply($product);

        $this->assertEquals(80, $priceAfterDiscount->getAmount());
        $this->assertEquals('PLN', $priceAfterDiscount->getCurrency()->getCode());
    }
}
