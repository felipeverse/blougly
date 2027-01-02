<?php

use Blougly\Application\PageRenderer;
use Blougly\Domain\Contents\ParsedContent;
use Blougly\Domain\Pages\ContentPage;
use Blougly\Domain\Pages\SitePage;
use Blougly\Domain\ValueObjects\Metadata;
use Blougly\Domain\ValueObjects\OutputPath;
use Blougly\Domain\ValueObjects\SourceKind;
use Blougly\Domain\ValueObjects\SourceLocation;
use Blougly\Ports\Outbound\TemplateRenderer;

function capturingRenderer(): TemplateRenderer
{
    return new class () implements TemplateRenderer {
        public array $context = [];
        public string $template = '';

        public function renderTemplate(string $template, array $context): string
        {
            $this->template = $template;
            $this->context = $context;

            return '';
        }

        public function renderSitePage(SitePage $sitePage, array $context): string
        {
            $this->template = 'site';
            $this->context = $context;

            return '';
        }
    };
}

function rendererContentPage(string $path, array $metadata = []): ContentPage
{
    return ContentPage::fromParsed(
        SourceLocation::fromRelativePath(SourceKind::Contents, $path),
        new ParsedContent(Metadata::fromArray($metadata), 'raw body', '<p>html body</p>'),
    );
}

it('exposes the current content page to its template', function () {
    $page = rendererContentPage('blog/hello.md', ['template' => 'post']);

    $renderer = capturingRenderer();
    (new PageRenderer($renderer))->render($page, ['site' => [], 'data' => [], 'contents' => []]);

    expect($renderer->template)->toBe('post')
        ->and($renderer->context)->toHaveKey('page')
        ->and($renderer->context['page'])->toBe($page);
});

it('exposes the current site page to its template', function () {
    $page = new SitePage(
        SourceLocation::fromRelativePath(SourceKind::Site, 'about.blade.php'),
        OutputPath::fromRelativePath('about.html'),
    );

    $renderer = capturingRenderer();
    (new PageRenderer($renderer))->render($page, ['site' => [], 'data' => [], 'contents' => []]);

    expect($renderer->context)->toHaveKey('page')
        ->and($renderer->context['page'])->toBe($page);
});

it('keeps the reserved page key even when front matter defines its own page', function () {
    $page = rendererContentPage('blog/hello.md', ['template' => 'post', 'page' => 'colliding']);

    $renderer = capturingRenderer();
    (new PageRenderer($renderer))->render($page, ['site' => [], 'data' => [], 'contents' => []]);

    expect($renderer->context['page'])->toBe($page);
});
