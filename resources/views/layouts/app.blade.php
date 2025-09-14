<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title','Posts App')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- flash message styling (minimal) --}}
    <style>
      body { font-family: system-ui, sans-serif; margin: 2rem; }
      nav a { margin-right: 1rem; }
      .flash { background:#e6ffed; padding:.5rem 1rem; border:1px solid #b7f7c2; margin-bottom:1rem; }
      .error { color:#b00020; font-size:.9rem; }
      label { display:block; margin-top: 1rem; }
      input, textarea { width: 100%; padding:.5rem; }
      form { max-width: 48rem; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('posts.index') }}">All Posts</a>
        <a href="{{ route('posts.create') }}">New Post</a>
    </nav>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    @yield('content') {{-- each page injects its main content here --}}
</body>
</html>
