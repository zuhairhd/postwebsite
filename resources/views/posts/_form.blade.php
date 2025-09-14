{{-- shared by create & edit --}}
@csrf {{-- CSRF token for form protection --}}
{{-- method spoofing will be added by the parent view when needed --}}

<label for="title">Title</label>
<input id="title" name="title" type="text" value="{{ old('title', $post->title ?? '') }}" required maxlength="255">
@error('title') <div class="error">{{ $message }}</div> @enderror

<label for="body">Body</label>
<textarea id="body" name="body" rows="8" required>{{ old('body', $post->body ?? '') }}</textarea>
@error('body') <div class="error">{{ $message }}</div> @enderror

<label for="published_at">Published At</label>
<input id="published_at" name="published_at" type="datetime-local"
       value="{{ old('published_at', optional($post->published_at ?? null)->format('Y-m-d\TH:i')) }}">
@error('published_at') <div class="error">{{ $message }}</div> @enderror

<button type="submit" style="margin-top:1rem;">Save</button>
