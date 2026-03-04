<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            body { font-family: system-ui, sans-serif; margin: 1rem; }
            input, button { padding: 0.5rem; }
        </style>
    @endif
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] min-h-screen text-[#1b1b18] dark:text-[#EDEDEC] p-6 lg:p-8">
    <main class="max-w-2xl mx-auto">
        @if (session('success'))
            <p class="mb-4 p-3 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 rounded">
                {{ session('success') }}
            </p>
        @endif
        @yield('content')
    </main>
    <script>
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form.tagName !== 'FORM' || form.action.indexOf('/todos') === -1) return;
            e.preventDefault();
            fetch(form.action, { method: form.method || 'POST', body: new FormData(form), redirect: 'manual' })
                .then(function (r) {
                    if (r.type === 'opaqueredirect' || r.status === 302 || r.status === 303) {
                        window.location.href = r.headers.get('Location') || todosUrl;
                    } else if (r.status === 419) {
                        window.location.reload();
                    } else if (r.status === 200 || r.status === 422) {
                        return r.text().then(function (html) {
                            document.open();
                            document.write(html);
                            document.close();
                        });
                    } else {
                        window.location.href = '{{ url("/todos") }}';
                    }
                })
                .catch(function () { form.submit(); });
        });
    </script>
</body>
</html>
