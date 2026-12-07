<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class BcmathTest extends TestCase
{
    public function test_money_math_is_exact(): void
    {
        $this->assertSame('10.15', bcadd('10.10', '0.05', 2));
    }
}
