<?php

declare(strict_types=1);

namespace Tests;

use Tests\Support\BaseBagSuite;

final class SetTest extends BaseBagSuite
{
    public function testDotSetUpdatesTheBagInPlace(): void
    {
        $bag = $this->dot([]);
        $bag->set('corgis.long', 'Gerald');
        $bag->set('corgis.short', 'Rupert');

        $this->assertSame('Gerald', $bag->get('corgis.long'));
        $this->assertSame(['long' => 'Gerald', 'short' => 'Rupert'], $bag->get('corgis'));
    }
    public function testSetValueByDotNotation(): void
    {
        $values = [
            'deep' => [
                'nested' => [
                    'values' => [
                        'hello',
                    ],
                ],
            ],
        ];

        $bag = $this->dot($values)->set('deep.nested.values', 'hello world');

        $this->assertSame([
            'deep' => [
                'nested' => [
                    'values' => 'hello world',
                ],
            ],
        ], $bag->value());

        $bag = $this->dot($values)->set('foo.bar', 'hello world');

        $this->assertSame([
            'deep' => [
                'nested' => [
                    'values' => [
                        'hello',
                    ],
                ],
            ],
            'foo' => [
                'bar' => 'hello world',
            ],
        ], $bag->value());
    }

    public function testValueSetToBagViaOffsetSet(): void
    {
        // check can add to empty bag
        $bag = $this->utility([]);
        $bag->offsetSet(0, 'foo');
        $this->assertSame([0 => 'foo'], $bag->value());

        // check value is not overwritten
        $bag = $this->utility([0 => 'foo']);
        $bag->offsetSet(0, 'bar');
        $this->assertSame([0 => 'bar'], $bag->value());

        // check value can be added
        $bag = $this->utility([0 => 'foo']);
        $bag->offsetSet(1, 'bar');
        $this->assertSame([0 => 'foo', 1 => 'bar'], $bag->value());

        // check indexes can be mixed
        $bag = $this->utility(['foo' => 'bar']);
        $bag->offsetSet(0, 'foo');
        $this->assertSame(['foo' => 'bar', 0 => 'foo'], $bag->value());

        // check can use key index
        $bag = $this->utility([0 => 'foo']);
        $bag->offsetSet('foo', 'bar');
        $this->assertSame([0 => 'foo', 'foo' => 'bar'], $bag->value());
    }

    public function testValueSetToBagViaSet(): void
    {
        // check can add to empty bag
        $bag = $this->utility([])->set(0, 'foo')->value();
        $this->assertSame([0 => 'foo'], $bag);

        // check value is not overwritten
        $bag = $this->utility([0 => 'foo'])->set(0, 'bar')->value();
        $this->assertSame([0 => 'bar'], $bag);

        // check value can be added
        $bag = $this->utility([0 => 'foo'])->set(1, 'bar')->value();
        $this->assertSame([0 => 'foo', 1 => 'bar'], $bag);

        // check indexes can be mixed
        $bag = $this->utility(['foo' => 'bar'])->set(0, 'foo')->value();
        $this->assertSame(['foo' => 'bar', 0 => 'foo'], $bag);

        // check can use key index
        $bag = $this->utility([0 => 'foo'])->set('foo', 'bar')->value();
        $this->assertSame([0 => 'foo', 'foo' => 'bar'], $bag);

        // dot notation is not applied
        $bag = $this->utility([])->set('foo.bar', 'hello world')->value();
        $this->assertSame(['foo.bar' => 'hello world'], $bag);
    }
}
