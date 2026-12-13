<?php

declare(strict_types=1);

namespace vdebes\phpboilerplate\Tests\Unit;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use vdebes\phpboilerplate\Foo;

#[CoversClass(Foo::class)]
final class FooTest extends TestCase
{
    public function testBar(): void
    {
        $foo = new Foo();
        self::assertTrue($foo->bar());
    }
}
