<?php

use Blougly\Adapters\Outbound\Json\NativeJsonParser;

it('parses a json object into a map', function () {
    $parser = new NativeJsonParser();

    expect($parser->parse('{"name": "Blougly", "version": 1}'))
        ->toBe(['name' => 'Blougly', 'version' => 1]);
});

it('rejects a scalar root', function () {
    (new NativeJsonParser())->parse('"hello"');
})->throws(RuntimeException::class, 'JSON root must be an array');

it('rejects a numeric root', function () {
    (new NativeJsonParser())->parse('42');
})->throws(RuntimeException::class, 'JSON root must be an array');

it('rejects a null root', function () {
    (new NativeJsonParser())->parse('null');
})->throws(RuntimeException::class, 'JSON root must be an array');

it('accepts a list root', function () {
    expect((new NativeJsonParser())->parse('[1, 2, 3]'))->toBe([1, 2, 3]);
});
