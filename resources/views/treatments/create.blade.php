
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Treatment - Glow Beauty Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-pink-600">Glow Beauty Clinic</h1>
        <a href="{{ route('dashboard') }}" class="text-pink-600 hover:text-pink-800">
            Dashboard
        </a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-pink-800">Tambah Treatment</h2>
            <p class="text-gray-500 mt-2">Masukkan informasi treatment baru.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-8">

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('treatments.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-medium mb-2">Nama Treatment</label>
                    <input type="text" name="nama_treatment" value="{{ old('nama_treatment') }}"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Contoh: Facial Acne" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Deskripsi treatment">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Harga Treatment (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Contoh: 150000" min="0" required>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">Durasi (Menit)</label>
                    <input type="number" name="durasi" value="{{ old('durasi') }}"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Contoh: 60" min="1" required>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-lg">
                        Simpan Treatment
                    </button>

                    <a href="{{ route('treatments.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </main>
</body>
</html>

