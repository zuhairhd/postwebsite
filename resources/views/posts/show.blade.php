@extends('layouts.app')

@section('content')
<article class="prose prose-slate max-w-3xl dark:prose-invert">
  <header class="not-prose mb-6">
    <h1 class="text-3xl font-bold tracking-tight">{{ $post->title }}</h1>
    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
        Published: {{ $post->published_at?->timezone('Asia/Muscat')->toDayDateTimeString() ?? 'Draft' }}
    </p>
  </header>

  <div>{!! nl2br(e($post->body)) !!}</div>
</article>
@endsection

<div class="mb-6 flex items-center gap-3">
  <a href="{{ route('posts.edit', $post) }}"
     class="rounded-lg border px-4 py-2 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
    Edit
  </a>

  <form action="{{ route('posts.destroy', $post) }}" method="POST"
        onsubmit="return confirm('Delete this post?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700">
      Delete
    </button>
  </form>

  <a href="{{ route('posts.index') }}" class="ml-auto text-sm underline hover:no-underline">
    Back to list
  </a>
</div>
