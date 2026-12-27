<?php

namespace Blougly\Domain\ValueObjects;

final class SiteConfig
{
    private function __construct(
        /** @var array<string, mixed> $values */
        private readonly array $values
    ) {
    }

    /**
     * @param array<string, mixed> $values
     */
    public static function fromArray(array $values): self
    {
        // Defense in depth: fromArray is public API, so callers may pass a
        // list directly even though the docblock promises string keys.
        // @phpstan-ignore function.impossibleType
        if ($values !== [] && array_is_list($values)) {
            throw new \InvalidArgumentException('Site config must be a map of key => value, not a list.');
        }

        return new self($values);
    }

    public static function empty(): self
    {
        return new self([]);
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->values;
    }
}
