<?php

use Blougly\Adapters\Outbound\Markdown\CommonMarkFrontMatterExtractor;

it('extracts a map of front matter', function () {
    $result = (new CommonMarkFrontMatterExtractor())->extract("---\ntitle: Hello\n---\nBody");

    expect($result->metadata->all())->toBe(['title' => 'Hello'])
        ->and($result->body)->toBe('Body');
});

it('treats absent front matter as empty metadata', function () {
    $result = (new CommonMarkFrontMatterExtractor())->extract('Just a body');

    expect($result->metadata->all())->toBe([])
        ->and($result->body)->toBe('Just a body');
});

it('rejects a list root', function () {
    (new CommonMarkFrontMatterExtractor())->extract("---\n- item1\n- item2\n---\nBody");
})->throws(RuntimeException::class, 'Front matter must be a map of key => value');

it('rejects a scalar root', function () {
    (new CommonMarkFrontMatterExtractor())->extract("---\nhello\n---\nBody");
})->throws(RuntimeException::class, 'Front matter must be a map of key => value');
