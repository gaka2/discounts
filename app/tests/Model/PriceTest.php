<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Model\Price;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class PriceTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingNegativePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Price(-10, Currency::fromString('PLN'));
    }

    public function testCreate(): void
    {
        $price = new Price(5, Currency::fromString('EUR'));
        
        $this->assertEquals(5, $price->getAmount());
        $this->assertEquals('EUR', $price->getCurrency()->getCode());
    }

    public function testShouldThrowExceptionWhenAddDifferentCurrencies(): void
    {
        $price1 = new Price(2, Currency::fromString('PLN'));
        $price2 = new Price(3, Currency::fromString('USD'));

        $this->expectException(InvalidArgumentException::class);

        $price1->add($price2);
    }

    public function testAdd(): void
    {
        $price1 = new Price(2, Currency::fromString('USD'));
        $price2 = new Price(3, Currency::fromString('USD'));

        $sum = $price1->add($price2);

        $this->assertEquals(5, $sum->getAmount());
        $this->assertEquals('USD', $sum->getCurrency()->getCode());
    }
}
