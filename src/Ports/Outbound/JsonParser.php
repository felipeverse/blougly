<?php

namespace Blougly\Ports\Outbound;

interface JsonParser
{
    /** @return array<int|string, mixed> */
    public function parse(string $content): array;
}
