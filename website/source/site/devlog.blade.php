@php($title = "Devlog")
@extends('layout')

@section('title', $title . ' — ' . $site['name'])

@section('content')
<h2>Devlog</h2>
<p>Notes from building this very site, in a second content group.</p>
@foreach ($contents->group('devlog') as $page)
    <article class="entry">
        <h3><a href="{{ $site['base_url'] }}/{{ $page->outputPath()->relativePath }}">{{ $page->templateData()['title'] ?? 'Untitled' }}</a></h3>
        @if ($page->publishedAt() !== null)
            <time>{{ $page->publishedAt()->format('M j, Y') }}</time>
        @endif
    </article>
@endforeach
@endsection
