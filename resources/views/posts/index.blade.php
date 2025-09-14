@extends('layouts.app')

@section('content')
<header class="mb-8 flex items-center justify-between">
  <h1 class="text-2xl font-semibold tracking-tight">Posts</h1>
  <a href="{{ route('posts.create') }}"
     class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-white shadow-sm hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100">
    New Post
  </a>
</header>

@if($posts->count())
  <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($posts as $post)
      <li class="rounded-2xl border bg-white shadow-sm transition hover:shadow-md dark:border-gray-800 dark:bg-gray-900">
        <div class="p-5">
          <a href="{{ route('posts.show', $post) }}" class="block">
            <h2 class="mb-2 line-clamp-1 text-lg font-semibold tracking-tight hover:text-brand-500">
              {{ $post->title }}
            </h2>
            <p class="line-clamp-3 text-sm text-gray-600 dark:text-gray-300">{{ $post->body }}</p>
          </a>

          <div class="mt-5 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
            <span>{{ $post->created_at->diffForHumans() }}</span>

            <div class="flex items-center gap-2">
              <a href="{{ route('posts.edit', $post) }}"
                 class="rounded-lg border px-3 py-1.5 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                Edit
              </a>

              <form action="{{ route('posts.destroy', $post) }}" method="POST"
                    onsubmit="return confirm('Delete this post?')">
                @csrf
                @method('DELETE') {{-- method spoofing --}}
                <button type="submit"
                        class="rounded-lg bg-red-600 px-3 py-1.5 text-white hover:bg-red-700">
                  Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      </li>
    @endforeach
  </ul>

  <div class="mt-8">
    {{ $posts->links() }}
  </div>
@else
  <p class="text-gray-600 dark:text-gray-300">No posts yet.</p>
@endif
@endsection
