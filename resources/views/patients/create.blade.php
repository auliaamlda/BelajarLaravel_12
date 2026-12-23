
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien - Glow Beauty Clinic</title>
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
            <h2 class="text-3xl font-bold text-pink-800">Tambah Pasien</h2>
            <p class="text-gray-500 mt-2">Masukkan informasi pasien baru.</p>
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

            <form action="{{ route('patients.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-medium mb-2">Nama Pasien</label>
                    <input type="text" name="nama_pasien" value="{{ old('nama_pasien') }}"
                        class="w-full border border-pink-200 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-pink-300"
                        placeholder="Masukkan nama pasien" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border border-pink-200 rounded-lg p-3" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin') == 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin') == 'Perempuan')>Perempuan</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Nomor Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Masukkan nomor telepon">
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Masukkan email">
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Masukkan alamat">{{ old('alamat') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-lg">
                        Simpan Pasien
                    </button>

                    <a href="{{ route('patients.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </main>
</body>
</html>
