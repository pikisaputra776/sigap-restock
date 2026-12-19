<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Barang - SIGAP Restock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-100 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
<main class="mx-auto max-w-6xl p-4 sm:p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Data Barang</h1>
            <p class="text-sm opacity-70">{{ $totalVariants }} varian aktif &middot; {{ $lowStockCount }} stok menipis</p>
        </div>
        <a href="{{ route('dashboard') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-zinc-900">Kembali ke Dashboard</a>
    </div>

    
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-emerald-100 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama / edisi" class="min-w-56 flex-1 rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
        <select name="size" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
            <option value="">Semua ukuran</option>
            <option value="A4" @selected(request('size') === 'A4')>A4</option>
            <option value="A5" @selected(request('size') === 'A5')>A5</option>
        </select>
        <select name="color" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
            <option value="">Semua warna</option>
            @foreach (['Merah', 'Biru', 'Hitam', 'Hijau'] as $color)
                <option value="{{ $color }}" @selected(request('color') === $color)>{{ $color }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white">Filter</button>
        <a href="{{ route('products.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm dark:border-zinc-700">Reset</a>
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow dark:bg-zinc-900">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-zinc-200 dark:border-zinc-800">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Barang</th>
                    <th class="px-4 py-3">Ukuran</th>
                    <th class="px-4 py-3">Warna</th>
                    <th class="px-4 py-3 text-right">Stok (pcs)</th>
                    <th class="px-4 py-3 text-right">Minimum</th>
                    <th class="px-4 py-3 text-right">Target</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr class="border-b border-zinc-100 dark:border-zinc-800">
                    <td class="px-4 py-3 font-mono text-xs">{{ $product->code }}</td>
                    <td class="px-4 py-3">{{ $product->name }} {{ $product->edition }}</td>
                    <td class="px-4 py-3">{{ $product->size }}</td>
                    <td class="px-4 py-3">{{ $product->color }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ $product->stock }}</td>
                    <td class="px-4 py-3 text-right">{{ $product->minimum_stock }}</td>
                    <td class="px-4 py-3 text-right">{{ $product->target_stock }}</td>
                    <td class="px-4 py-3">
                        @if ($product->isLowStock())
                            <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">Menipis</span>
                        @else
                            <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-700">Aman</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if (in_array(auth()->user()?->role, ['admin', 'kepala_gudang'], true))
                            <a href="{{ route('products.edit', $product) }}" class="font-medium text-emerald-700 underline dark:text-emerald-400">Ubah</a>
                        @endif
                    </td>                </tr>
            @empty
                <tr><td colspan="9" class="px-4 py-6 text-center opacity-70">Tidak ada barang yang cocok dengan filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</main>
</body>
</html>