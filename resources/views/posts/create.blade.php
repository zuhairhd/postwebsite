@extends('layouts.app')

@section('title','New Post')

@section('content')
  <h1>New Post</h1>
  <form action="{{ route('posts.store') }}" method="POST">
    @include('posts._form') {{-- includes CSRF + fields --}}
  </form>
@endsection
