<?php

declare(strict_types=1);

namespace App\Tests\ValueObject;

use App\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use Webmozart\Assert\InvalidArgumentException;

class CurrencyTest extends TestCase
{
    public function testShouldThrowExceptionWhenCreatingCurrencyWithEmptyCode(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Currency::fromString('');
    }
    
    public function testEqualsShouldReturnFalse(): void
    {
        $c1 = Currency::fromString('PLN');
        $c2 = Currency::fromString('EUR');
        
        $this->assertFalse($c1->equals($c2));
        $this->assertFalse($c2->equals($c1));
    }

    public function testEqualsShouldReturnTrue(): void
    {
        $c1 = Currency::fromString('USD');
        $c2 = Currency::fromString('USD');
        
        $this->assertTrue($c1->equals($c2));
        $this->assertTrue($c2->equals($c1));
    }
}
