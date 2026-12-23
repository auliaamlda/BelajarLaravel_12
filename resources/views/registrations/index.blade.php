
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftaran - Glow Beauty Clinic</title>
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
                    Data Pendaftaran
                </h2>
                <p class="text-gray-500 mt-2">
                     jadwal kunjungan dan pendaftaran pasien.
                </p>
            </div>

            <a href="{{ route('registrations.create') }}"
               class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-lg">
                + Tambah Pendaftaran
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
                        <th class="p-4">Pasien</th>
                        <th class="p-4">Treatment</th>
                        <th class="p-4">Tanggal Kunjungan</th>
                        <th class="p-4">Jam Kunjungan</th>
                        <th class="p-4">Keluhan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrations as $registration)
                    <tr class="border-b hover:bg-pink-50">
                        <td class="p-4">{{ $loop->iteration }}</td>
                        <td class="p-4">{{ $registration->patient->nama_pasien ?? '-' }}</td>
                        <td class="p-4">{{ $registration->treatment->nama_treatment ?? '-' }}</td>
                        <td class="p-4">{{ $registration->tanggal_kunjungan }}</td>
                        <td class="p-4">{{ $registration->jam_kunjungan }}</td>
                        <td class="p-4">{{ $registration->keluhan }}</td>

                        <td class="p-4">
                            <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-sm">
                                {{ $registration->status_pendaftaran }}
                            </span>
                        </td>

                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="{{ route('registrations.edit', $registration->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-lg">
                                    Edit
                                </a>

                                <form action="{{ route('registrations.destroy', $registration->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus pendaftaran ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="p-6 text-center text-gray-500">
                            Belum ada data pendaftaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>

</body>
</html>
