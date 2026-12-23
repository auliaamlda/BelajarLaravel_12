
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Treatment - Glow Beauty Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-pink-600">Glow Beauty Clinic</h1>
        <a href="{{ route('dashboard') }}" class="text-pink-600">Dashboard</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <h2 class="text-3xl font-bold text-pink-800 mb-2">Edit Treatment</h2>
        <p class="text-gray-500 mb-8">Perbarui informasi treatment klinik.</p>

        <div class="bg-white rounded-xl shadow-sm p-8">

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('treatments.update', $treatment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block font-medium mb-2">Nama Treatment</label>
                    <input type="text" name="nama_treatment"
                        value="{{ old('nama_treatment', $treatment->nama_treatment) }}"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                        class="w-full border border-pink-200 rounded-lg p-3">{{ old('deskripsi', $treatment->deskripsi) }}</textarea>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Harga Treatment (Rp)</label>
                    <input type="number" name="harga"
                        value="{{ old('harga', $treatment->harga) }}"
                        class="w-full border border-pink-200 rounded-lg p-3" min="0" required>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">Durasi (Menit)</label>
                    <input type="number" name="durasi"
                        value="{{ old('durasi', $treatment->durasi) }}"
                        class="w-full border border-pink-200 rounded-lg p-3" min="1" required>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-lg">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('treatments.index') }}"
                        class="bg-gray-200 px-6 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
