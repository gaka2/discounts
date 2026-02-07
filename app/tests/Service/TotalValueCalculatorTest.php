<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Discount\FixedDiscount;
use App\Discount\PercentageDiscount;
use App\Model\Product;
use App\Model\Price;
use App\Service\TotalValueCalculator;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class TotalValueCalculatorTest extends TestCase
{
    public function testShouldThrowExceptionWhenPassedIncorrectDiscountsWithEmptyCode(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TotalValueCalculator(['not a discount']);
    }

    public function testShouldThrowExceptionWhenPassedNoProducts(): void
    {
        $discount = new FixedDiscount(100, Currency::fromString('PLN'));
        $totalValueCalculator =  new TotalValueCalculator([$discount]);

        $this->expectException(InvalidArgumentException::class);

        $totalValueCalculator->applyDiscounts([]);
    }

    public function testShouldThrowExceptionWhenPassedIncorrectProducts(): void
    {
        $discount = new FixedDiscount(100, Currency::fromString('PLN'));
        $totalValueCalculator =  new TotalValueCalculator([$discount]);

        $this->expectException(InvalidArgumentException::class);

        $totalValueCalculator->applyDiscounts(['not a product']);
    }

    public function testShouldApplyDiscounts(): void
    {
        $fixedDiscount = new FixedDiscount(100, Currency::fromString('PLN'));
        $percentageDiscount = new PercentageDiscount(50);

        $totalValueCalculator =  new TotalValueCalculator([$fixedDiscount, $percentageDiscount]);

        $product1 = new Product('codeX', new Price(500, Currency::fromString('PLN')), 1);
        $product2 = new Product('codeY', new Price(300, Currency::fromString('PLN')), 1);

        $totalValue = $totalValueCalculator->applyDiscounts([$product1, $product2]);

        $this->assertEquals(300, $totalValue->getAmount());
        $this->assertEquals('PLN', $totalValue->getCurrency()->getCode());
    }
}
