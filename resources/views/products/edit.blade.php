<x-layout title="Edit Produk - Eduwork Ecommerce" heading="Edit Produk">
    <div class="card">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @method('PUT')
            @include('products._form')
        </form>
    </div>
</x-layout>
