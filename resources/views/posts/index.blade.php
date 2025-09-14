@extends('layouts.app')

@section('title','Posts')

@section('content')
  <h1>Posts</h1>

  @if($posts->count())
    <ul>
      @foreach($posts as $post)
        <li>
          <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
          — <a href="{{ route('posts.edit', $post) }}">edit</a>
          <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE') {{-- spoof HTTP DELETE --}}
            <button type="submit" onclick="return confirm('Delete this post?')">delete</button>
          </form>
        </li>
      @endforeach
    </ul>

    {{ $posts->links() }} {{-- pagination links --}}
  @else
    <p>No posts yet.</p>
  @endif
@endsection
