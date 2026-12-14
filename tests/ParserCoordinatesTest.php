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
use LongitudeOne\GeoParser\Coordinate;
use LongitudeOne\GeoParser\Parser;
use LongitudeOne\GeoParser\Point;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Structured coordinate results returned by Parser::parseAsCoordinates().
 *
 * This suite protects the Version 4 API. A single input must return a
 * Coordinate and a pair a Point; their values must match normal parsing. Most
 * importantly, an axis is attached only to an explicit cardinal direction and
 * remains null for signed or positional coordinates that do not name one.
 */
class ParserCoordinatesTest extends TestCase
{
    /**
     * @return \Generator<int, array{string|int, Coordinate|Point}, null, void>
     */
    public static function dataSourceStructuredCoordinates(): \Generator
    {
        foreach (ParserDataProvider::dataSourceGood() as [$input, , $expectedCoordinates]) {
            yield [$input, $expectedCoordinates];
        }
    }

    /**
     * Cardinal directions carry semantic axis information. Keep this named
     * scenario separate from the broad format matrix because losing either
     * axis would silently degrade the Version 4 structured API.
     */
    public function testKeepsAxesForCanonicalLongitudeLatitudePoint(): void
    {
        $result = (new Parser('79°56′55″W, 40°26′46″N'))->parseAsCoordinates();

        self::assertInstanceOf(Point::class, $result);
        self::assertSame(AxisEnum::LONGITUDE, $result->getFirst()->getAxis());
        self::assertSame(AxisEnum::LATITUDE, $result->getSecond()->getAxis());
    }

    /**
     * Numeric position alone never identifies a geographic axis. This guards
     * against a tempting but incorrect inference of latitude then longitude
     * when callers pass a plain coordinate pair.
     */
    public function testLeavesAxesNullForPointWithoutCardinals(): void
    {
        $result = (new Parser('40.222°, -79.5852°'))->parseAsCoordinates();

        self::assertInstanceOf(Point::class, $result);
        self::assertNull($result->getFirst()->getAxis());
        self::assertNull($result->getSecond()->getAxis());
    }

    /**
     * Every accepted format is checked against an explicit structured result.
     * This prevents a change in token consumption from losing a cardinal axis,
     * or from inventing one where the grammar gives no such information.
     *
     * @param string|int       $input               coordinate input to parse
     * @param Coordinate|Point $expectedCoordinates expected structured coordinates
     */
    #[DataProvider('dataSourceStructuredCoordinates')]
    public function testParseAsCoordinatesReturnsExpectedStructure(string|int $input, Coordinate|Point $expectedCoordinates): void
    {
        self::assertEquals($expectedCoordinates, (new Parser())->parseAsCoordinates($input));
    }

    /**
     * The structured API must also be safe to reuse. This catches stale axis,
     * separator, or token-stream state when a parser handles multiple values.
     */
    public function testReusedParserReturnsExpectedCoordinateStructure(): void
    {
        $parser = new Parser();

        foreach (self::dataSourceStructuredCoordinates() as [$input, $expectedCoordinates]) {
            self::assertEquals($expectedCoordinates, $parser->parseAsCoordinates($input));
        }
    }
}
