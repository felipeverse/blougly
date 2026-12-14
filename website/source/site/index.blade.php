@php($title = "Blougly")
@extends('layout')

@section('title', $title)

@section('content')
<section class="hero">
    <h2>{{ $site['description'] }}</h2>
    <p>Blougly reads a source directory of Markdown, Blade, JSON and plain files, and writes a folder of static HTML. No database, no runtime, no asset pipeline. If you can serve a folder, you can serve a Blougly site.</p>
    <pre><code>composer require felipeverse/blougly
vendor/bin/console.php --source=source --output=public</code></pre>
    <p><a href="{{ $site['base_url'] }}/features.html">See every feature at work on this site</a> or <a href="{{ $site['github'] }}">read the source</a>.</p>
</section>

<section>
    <h2>Latest</h2>
    @foreach ($contents->latest(3) as $page)
        <article class="entry">
            <h3><a href="{{ $site['base_url'] }}/{{ $page->outputPath()->relativePath }}">{{ $page->templateData()['title'] ?? 'Untitled' }}</a></h3>
            @if ($page->publishedAt() !== null)
                <time>{{ $page->publishedAt()->format('M j, Y') }}</time>
            @endif
        </article>
    @endforeach
</section>
@endsection
