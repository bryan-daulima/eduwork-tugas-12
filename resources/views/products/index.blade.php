<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - Eduwork Ecommerce</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6fa; color: #2d3436; }
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 800px; margin: 40px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #eef0ff; }
        .empty { background: #fff; padding: 32px; border-radius: 12px; text-align: center; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; border: none; cursor: pointer; }
        .btn-primary { background: #2f4cdd; color: #fff; }
        .btn-light { background: #eef0ff; color: #2f4cdd; }
        .btn-danger { background: #ffe3e3; color: #e03131; }
        .actions { display: flex; gap: 6px; }
        .alert { background: #d3f9d8; color: #2b8a3e; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <header>
        <h1>Daftar Produk</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('cart') }}">Cart</a>
            <a href="{{ route('checkout') }}">Checkout</a>
        </nav>
    </header>
    <main>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="toolbar">
            <h2 style="margin:0;">Produk</h2>
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        @if ($products->isEmpty())
            <div class="empty">Belum ada produk. Klik <strong>Tambah Produk</strong> untuk menambahkan data.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-light">Lihat</a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-light">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Hapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>
