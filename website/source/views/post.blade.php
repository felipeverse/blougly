@extends('layout')

@section('title', ($title ?? 'Post') . ' — ' . $site['name'])

@section('content')
<article class="post">
    <h2>{{ $title }}</h2>
    @if (isset($tags) && count($tags))
        <ul class="tags">
            @foreach ($tags as $tag)
                <li><a href="{{ $site['base_url'] }}/tags/{{ $tag }}.html">{{ $tag }}</a></li>
            @endforeach
        </ul>
    @endif
    <div class="body">{!! $body !!}</div>
</article>
@endsection
