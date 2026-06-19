<x-layout title="Eduwork Ecommerce" heading="Eduwork Ecommerce">
    <div class="card">
        <h2>Selamat datang di Website Ecommerce</h2>
        <p>Ini adalah halaman utama proyek Laravel untuk membangun website Ecommerce.</p>
        <div class="actions">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Produk</a>
            <a href="{{ route('cart') }}" class="btn btn-light">Keranjang</a>
        </div>
    </div>
</x-layout>
