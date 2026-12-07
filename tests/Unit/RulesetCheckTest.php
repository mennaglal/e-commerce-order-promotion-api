<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class RulesetCheckTest extends TestCase
{
    public function test_this_fails_on_purpose(): void
    {
        $this->assertTrue(false);
    }
}

