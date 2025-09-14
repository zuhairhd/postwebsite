@extends('layouts.app')

@section('title', $post->title)

@section('content')
  <h1>{{ $post->title }}</h1>
  <p style="white-space:pre-wrap;">{{ $post->body }}</p>

  @if ($post->published_at)
  <p><em>Published: {{ $post->published_at->toDayDateTimeString() }}</em></p>
  @endif

  <p>
    <a href="{{ route('posts.edit', $post) }}">Edit</a> ·
    <a href="{{ route('posts.index') }}">Back</a>
  </p>
@endsection
