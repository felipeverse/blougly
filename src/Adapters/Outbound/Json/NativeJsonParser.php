<?php

namespace Blougly\Adapters\Outbound\Json;

use Blougly\Ports\Outbound\JsonParser;

final class NativeJsonParser implements JsonParser
{
    /**
     * @return array<int|string, mixed>
     */
    public function parse(string $content): array
    {
        $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($decoded)) {
            throw new \RuntimeException(
                'JSON root must be an array, ' . get_debug_type($decoded) . ' given'
            );
        }

        /** @var array<int|string, mixed> $decoded */
        return $decoded;
    }
}
