<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Barang - SIGAP Restock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-100 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
<main class="mx-auto max-w-xl p-4 sm:p-6">
    <h1 class="text-2xl font-bold">Ubah Data Barang</h1>
    <p class="mb-5 mt-1 text-sm opacity-70">{{ $product->code }} &middot; {{ $product->name }} {{ $product->edition }} &middot; {{ $product->size }} &middot; {{ $product->color }}</p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-800">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-4 rounded-xl bg-white p-5 shadow dark:bg-zinc-900">
        @csrf
        @method('PUT')
        <label class="block text-sm font-medium">Stok sekarang (pcs)
            <input type="number" name="stock" min="0" max="1000000" required value="{{ old('stock', $product->stock) }}" class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
        </label>
        <label class="block text-sm font-medium">Stok minimum (pcs)
            <input type="number" name="minimum_stock" min="0" max="1000000" required value="{{ old('minimum_stock', $product->minimum_stock) }}" class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
        </label>
        <label class="block text-sm font-medium">Target stok (pcs)
            <input type="number" name="target_stock" min="0" max="1000000" required value="{{ old('target_stock', $product->target_stock) }}" class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-950">
        </label>
        <div class="flex gap-2 pt-2">
            <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
            <a href="{{ route('products.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm dark:border-zinc-700">Batal</a>
        </div>
    </form>
</main>
</body>
</html>