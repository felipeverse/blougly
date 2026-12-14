@php($title = "dogfood")
@extends('layout')

@section('title', 'Tag: ' . $title . ' — ' . $site['name'])

@section('content')
<h2>Tagged with {{ $title }}</h2>
@foreach ($contents->tagged('dogfood') as $page)
    <article class="entry">
        <h3><a href="{{ $site['base_url'] }}/{{ $page->outputPath()->relativePath }}">{{ $page->templateData()['title'] ?? 'Untitled' }}</a></h3>
    </article>
@endforeach
@endsection
