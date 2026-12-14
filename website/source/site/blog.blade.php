@php($title = "Blog")
@extends('layout')

@section('title', $title . ' — ' . $site['name'])

@section('content')
<h2>Blog</h2>
<p>Every Markdown post under <code>contents/blog/</code>, dated and undated alike.</p>
@foreach ($contents->group('blog') as $page)
    <article class="entry">
        <h3><a href="{{ $site['base_url'] }}/{{ $page->outputPath()->relativePath }}">{{ $page->templateData()['title'] ?? 'Untitled' }}</a></h3>
        @if ($page->publishedAt() !== null)
            <time>{{ $page->publishedAt()->format('M j, Y') }}</time>
        @endif
    </article>
@endforeach
@endsection
