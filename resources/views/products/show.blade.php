<x-layout :title="$product->name . ' - Eduwork Ecommerce'" heading="Detail Produk">
    <div class="card">
        @if ($product->image)
            <img src="{{ $product->image }}" alt="{{ $product->name }}">
        @endif

        <div class="row"><span>Nama</span><span>{{ $product->name }}</span></div>
        <div class="row"><span>Harga</span><span>Rp {{ number_format($product->price, 0, ',', '.') }}</span></div>
        <div class="row"><span>Stok</span><span>{{ $product->stock }}</span></div>
        <div class="row"><span>Deskripsi</span><span>{{ $product->description ?: '-' }}</span></div>

        <div class="actions">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </div>
</x-layout>
