<!doctype html>
<html lang="en" class="h-full antialiased">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  @vite(['resources/css/app.css','resources/js/app.js'])
  <title>{{ $title ?? 'Posts' }}</title>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100">
  <nav class="border-b bg-white/70 backdrop-blur dark:bg-gray-900/50">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <a href="{{ route('posts.index') }}" class="font-semibold text-xl tracking-tight">Post<span class="text-brand-500">Site</span></a>

      <!-- Dark-mode toggle -->
      <button id="themeToggle" class="rounded-lg px-3 py-1.5 text-sm border hover:bg-gray-100 dark:hover:bg-gray-800">
        <span class="dark:hidden">🌙 Dark</span>
        <span class="hidden dark:inline">☀️ Light</span>
      </button>
    </div>
  </nav>

  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
    {{ $slot ?? '' }}
    @yield('content')
  </main>

  <script>
    // Tailwind v4 dark mode via `.dark` class on <html>
    (function () {
      const root = document.documentElement;
      const saved = localStorage.getItem('theme');
      if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        root.classList.add('dark');
      }
      document.getElementById('themeToggle')?.addEventListener('click', () => {
        root.classList.toggle('dark');
        localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
      });
    })();
  </script>
</body>
</html>
