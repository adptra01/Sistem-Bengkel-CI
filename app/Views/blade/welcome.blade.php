<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blade · Sistem Bengkel</title>
    <meta name="description" content="Halaman contoh render template engine Blade pada Sistem Bengkel.">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="min-h-screen bg-background text-foreground antialiased">
    <main class="mx-auto flex min-h-screen w-full max-w-3xl flex-col items-center justify-center gap-4 px-5 py-16 text-center">
        <p class="text-sm font-medium text-primary">Blade Template Engine</p>
        <h1 class="text-4xl font-black tracking-tight text-foreground">Halo, {{ $name }}!</h1>
        <p class="mt-2 text-sm text-muted-foreground">Halaman ini dirender lewat engine Blade.</p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-2">
            <a href="/" class="btn btn-outline">Beranda</a>
            <a href="/login" class="btn btn-primary">Masuk</a>
        </div>
    </main>
</body>
</html>
