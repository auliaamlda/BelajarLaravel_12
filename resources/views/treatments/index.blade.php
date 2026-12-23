
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Treatment - Glow Beauty Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-pink-600">
            Glow Beauty Clinic
        </h1>

        <a href="{{ route('dashboard') }}"
           class="text-pink-600 hover:text-pink-800 font-medium">
            Kembali ke Dashboard
        </a>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-pink-800">
                    Data Treatment
                </h2>
                <p class="text-gray-500 mt-2">
                    Daftar perawatan klinik kecantikan.
                </p>
            </div>

            <a href="{{ route('treatments.create') }}"
               class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-lg">
                + Tambah Treatment
            </a>
        </div>
            
        @if (session('success'))
    <div class="bg-green-100 text-green-700 px-5 py-4 rounded-lg mb-5">
        {{ session('success') }}
    </div>
@endif
        <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

            <table class="w-full text-left">
                <thead class="bg-pink-100 text-pink-800">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Nama Treatment</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Durasi</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($treatments as $treatment)
                    <tr class="border-b hover:bg-pink-50">
                        <td class="p-4">{{ $loop->iteration }}</td>
                        <td class="p-4">{{ $treatment->nama_treatment }}</td>
                        <td class="p-4">{{ $treatment->deskripsi }}</td>
                        <td class="p-4">
                            Rp {{ number_format($treatment->harga, 0, ',', '.') }}
                        </td>
                        <td class="p-4">{{ $treatment->durasi }} menit</td>

                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="{{ route('treatments.edit', $treatment->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-lg">
                                    Edit
                                </a>

                                <form action="{{ route('treatments.destroy', $treatment->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus treatment ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            Belum ada data treatment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>

</body>
</html>
