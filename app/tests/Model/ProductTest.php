<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Model\Price;
use App\Model\Product;
use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class ProductTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingProductWithQuantityLowerThanOne(): void
    {
        $price = new Price(10, Currency::fromString('PLN'));

        $this->expectException(InvalidArgumentException::class);

        new Product('code', $price, 0);
    }

    public function testShouldThrowExceptionWhenCreatingProductWithEmptyCode(): void
    {
        $price = new Price(10, Currency::fromString('PLN'));

        $this->expectException(InvalidArgumentException::class);

        new Product('', $price, 1);
    }
}
