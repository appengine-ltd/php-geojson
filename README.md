# PHP GeoJSON

[![Latest Stable Version](https://poser.pugx.org/ronappleton/php-geojson/v)](https://packagist.org/packages/ronappleton/php-geojson)
[![PHP Version Require](https://poser.pugx.org/ronappleton/php-geojson/require/php)](https://packagist.org/packages/ronappleton/php-geojson)
[![License](https://poser.pugx.org/ronappleton/php-geojson/license)](https://packagist.org/packages/ronappleton/php-geojson)

PHP GeoJSON is a library from [App Engine Ltd](https://github.com/appengine-ltd) for creating, serialising, parsing, and validating GeoJSON data in PHP applications. It provides object models for common GeoJSON geometries, features, and feature collections, with coordinate and structure checks built into the API.

The library follows the GeoJSON format defined by [RFC 7946](https://datatracker.ietf.org/doc/html/rfc7946) and is also used by the [Tile38 PHP client](https://github.com/appengine-ltd/tile38-php-client).

## Requirements

- PHP 8.3 or later

## Installation

Install the package with Composer:

```bash
composer require ronappleton/php-geojson
```

## Quick start

Create a GeoJSON feature and serialise it to JSON:

```php
use RonAppleton\GeoJson\Enums\GeoJsonType;
use RonAppleton\GeoJson\Objects\Factory;

$point = Factory::make(GeoJsonType::Point);
$point->setPoints(-0.1276, 51.5072);

$feature = Factory::make(GeoJsonType::Feature);
$feature->setId('london');
$feature->setGeometry($point);
$feature->setProperty('name', 'London');

$json = $feature->toJson();
```

Parse GeoJSON from a JSON string or decoded PHP array:

```php
use RonAppleton\GeoJson\Objects\Parser;

$feature = Parser::fromJson($json);
$array = $feature->toArray();

$point = Parser::fromArray([
    'type' => 'Point',
    'coordinates' => [-0.1276, 51.5072],
]);
```

The parser also accepts a bare position array of two or three numeric values and returns a `Point`.

## Supported objects

The library provides object models for:

- **Geometries:** Point, MultiPoint, LineString, MultiLineString, Polygon, MultiPolygon, and GeometryCollection
- **Features:** Feature and FeatureCollection
- **Supporting types:** BoundingBox

GeoJSON objects expose `toArray()` and `toJson()` methods. Coordinates use longitude, latitude, and an optional altitude. Longitude and latitude are range-checked; polygon rings must contain at least four positions and be closed.

For example, create a polygon by setting its exterior ring and any interior rings:

```php
use RonAppleton\GeoJson\Enums\GeoJsonType;
use RonAppleton\GeoJson\Objects\Factory;

$polygon = Factory::make(GeoJsonType::Polygon);
$polygon->setExteriorRing($southwest, $northwest, $northeast, $southeast, $southwest);
$polygon->addInteriorRing($holeSouthwest, $holeNorthwest, $holeNortheast, $holeSoutheast, $holeSouthwest);

$geoJson = $polygon->toJson();
```

Invalid input is reported through the library's typed exceptions, including `RonAppleton\GeoJson\Exceptions\Parse` for parsing errors.

## Development

Install the development dependencies and run the test suite and coding-standard checks:

```bash
composer install
composer test
composer cs
```

Pull requests are validated against PHP 8.3, 8.4, and 8.5.

## License

PHP GeoJSON is open-source software released under the [MIT License](LICENSE).
