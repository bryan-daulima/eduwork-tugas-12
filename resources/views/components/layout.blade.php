@props([
    'title' => 'Eduwork Ecommerce',
    'heading' => 'Eduwork Ecommerce',
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; background: #f5f6fa; color: #2d3436; }

        /* Navbar */
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        header h1 { margin: 0 0 12px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        nav a:hover { text-decoration: underline; }

        /* Layout */
        main { flex: 1; width: 100%; max-width: 800px; margin: 40px auto; padding: 0 16px; }

        /* Footer */
        footer { background: #1f2a52; color: #cdd3f0; text-align: center; padding: 20px 16px; font-size: 14px; }
        footer a { color: #fff; text-decoration: none; }

        /* Komponen umum */
        .card { background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 4px 12px rgba(0,0,0,.06); line-height: 1.7; }
        .row { display: flex; padding: 10px 0; border-bottom: 1px solid #eee; }
        .row span:first-child { width: 140px; font-weight: 600; color: #636e72; }
        img { max-width: 100%; border-radius: 8px; margin-bottom: 16px; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #eef0ff; }
        .empty { background: #fff; padding: 32px; border-radius: 12px; text-align: center; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }

        /* Tombol */
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; border: none; cursor: pointer; }
        .btn-primary { background: #2f4cdd; color: #fff; }
        .btn-light { background: #eef0ff; color: #2f4cdd; }
        .btn-danger { background: #ffe3e3; color: #e03131; }
        .actions { display: flex; gap: 8px; margin-top: 16px; }

        /* Form & alert */
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #dfe1ee; border-radius: 8px; font-size: 14px; }
        .alert { background: #d3f9d8; color: #2b8a3e; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #ffe3e3; color: #e03131; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
    </style>
</head>
<body>
    {{-- Komponen Navbar dipakai di setiap halaman --}}
    <x-navbar :heading="$heading" />

    <main>
        {{ $slot }}
    </main>

    {{-- Komponen Footer dipakai di setiap halaman --}}
    <x-footer />
</body>
</html>
