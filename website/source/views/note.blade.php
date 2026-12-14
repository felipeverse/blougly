@extends('layout')

@section('title', ($title ?? 'Note') . ' — ' . $site['name'])

@section('content')
<article class="note">
    <p class="kind">devlog</p>
    <h2>{{ $title }}</h2>
    <div class="body">{!! $body !!}</div>
</article>
@endsection
