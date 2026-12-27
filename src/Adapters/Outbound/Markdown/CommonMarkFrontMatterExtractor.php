<?php

namespace Blougly\Adapters\Outbound\Markdown;

use Blougly\Domain\ValueObjects\FrontMatterResult;
use Blougly\Domain\ValueObjects\Metadata;
use Blougly\Ports\Outbound\FrontMatterExtractor;
use League\CommonMark\Extension\FrontMatter\Data\SymfonyYamlFrontMatterParser;
use League\CommonMark\Extension\FrontMatter\FrontMatterParser;

final class CommonMarkFrontMatterExtractor implements FrontMatterExtractor
{
    private FrontMatterParser $parser;

    public function __construct()
    {
        $this->parser = new FrontMatterParser(new SymfonyYamlFrontMatterParser());
    }

    public function extract(string $raw): FrontMatterResult
    {
        $result = $this->parser->parse($raw);

        $frontMatter = $result->getFrontMatter() ?? [];

        if (
            !is_array($frontMatter)
            || ($frontMatter !== [] && array_is_list($frontMatter))) {
            throw new \RuntimeException('Front matter must be a map of key => value');
        }

        /** @var array<string, mixed> $frontMatter */
        $metadata = Metadata::fromArray($frontMatter);

        $body = $result->getContent();

        return new FrontMatterResult($metadata, $body);
    }
}
