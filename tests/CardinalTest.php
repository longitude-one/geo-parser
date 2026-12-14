<?php

/*
 * This file is part of the LongitudeOne Spatial project.
 *
 * Copyright (c) 2024-2026 Alexandre Tranchant <alexandre.tranchant@gmail.com>
 * Copyright (c) 2014-2019 Derek J. Lambert (creof/geo-parser)
 *
 * See LICENSE for copyright and license information.
 *
 */

declare(strict_types=1);

namespace LongitudeOne\GeoParser\Tests;

use LongitudeOne\SpatialCore\Enum\AxisEnum;
use LongitudeOne\GeoParser\Exception\LogicException;
use LongitudeOne\GeoParser\Internal\Cardinal;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Cardinal direction and axis tests.
 */
class CardinalTest extends TestCase
{
    /**
     * Provide cardinal tokens with their axis and numeric sign.
     *
     * @return \Generator<string, array{string, AxisEnum, int}, null, void>
     */
    public static function dataSourceCardinals(): \Generator
    {
        yield 'north' => ['N', AxisEnum::LATITUDE, 1];
        yield 'south' => ['s', AxisEnum::LATITUDE, -1];
        yield 'east' => ['E', AxisEnum::LONGITUDE, 1];
        yield 'west' => ['w', AxisEnum::LONGITUDE, -1];
    }

    /**
     * Axis constraints must retain their range and pair order.
     */
    public function testAxisProvidesCoordinateConstraints(): void
    {
        self::assertSame(90, AxisEnum::LATITUDE->rangeLimit());
        self::assertSame(AxisEnum::LONGITUDE, AxisEnum::LATITUDE->other());

        self::assertSame(180, AxisEnum::LONGITUDE->rangeLimit());
        self::assertSame(AxisEnum::LATITUDE, AxisEnum::LONGITUDE->other());
    }

    /**
     * Cardinal directions must expose their axis and sign independently of parsing.
     *
     * @param string   $token cardinal token
     * @param AxisEnum $axis  expected geographic axis
     * @param int      $sign  expected numeric sign
     */
    #[DataProvider('dataSourceCardinals')]
    public function testCardinalMapsToAxisAndSign(string $token, AxisEnum $axis, int $sign): void
    {
        $cardinal = Cardinal::fromToken($token);

        self::assertSame($axis, $cardinal->axis());
        self::assertSame($sign, $cardinal->sign());
    }

    /**
     * Unknown cardinal tokens must raise a catchable library exception.
     */
    public function testUnknownCardinalTokenThrowsLibraryLogicException(): void
    {
        self::expectException(LogicException::class);
        self::expectExceptionMessageIsOrContains('Token "X" is not a cardinal direction.');

        Cardinal::fromToken('X');
    }
}
