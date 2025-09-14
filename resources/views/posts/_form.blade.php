@csrf
<div class="grid gap-6">
  <div>
    <label class="mb-2 block text-sm font-medium">Title</label>
    <input name="title" value="{{ old('title', $post->title ?? '') }}"
           class="w-full rounded-xl border-gray-300 px-4 py-2 shadow-sm focus:border-brand-500 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900" />
    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
  </div>

  <div>
    <label class="mb-2 block text-sm font-medium">Body</label>
    <textarea name="body" rows="6"
              class="w-full rounded-xl border-gray-300 px-4 py-2 shadow-sm focus:border-brand-500 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="flex items-center gap-3">
    <button class="rounded-xl bg-gray-900 px-5 py-2.5 text-white shadow hover:bg-gray-800 dark:bg-white dark:text-gray-900">
      Save
    </button>
    <a href="{{ route('posts.index') }}" class="rounded-xl border px-5 py-2.5 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">Cancel</a>
  </div>
</div>
