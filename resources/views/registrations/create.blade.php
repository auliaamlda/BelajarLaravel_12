
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pendaftaran - Glow Beauty Clinic</title>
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
            <h2 class="text-3xl font-bold text-pink-800">Tambah Pendaftaran</h2>
            <p class="text-gray-500 mt-2">Isi formulir pendaftaran kunjungan pasien.</p>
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

            <form action="{{ route('registrations.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-medium mb-2">Pilih Pasien</label>
                    <select name="patient_id" class="w-full border border-pink-200 rounded-lg p-3" required>
                        <option value="">-- Pilih Pasien --</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                                {{ $patient->nama_pasien }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Pilih Treatment</label>
                    <select name="treatment_id" class="w-full border border-pink-200 rounded-lg p-3" required>
                        <option value="">-- Pilih Treatment --</option>
                        @foreach ($treatments as $treatment)
                            <option value="{{ $treatment->id }}" @selected(old('treatment_id') == $treatment->id)>
                                {{ $treatment->nama_treatment }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan"
                        value="{{ old('tanggal_kunjungan') }}"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Jam Kunjungan</label>
                    <input type="time" name="jam_kunjungan"
                        value="{{ old('jam_kunjungan') }}"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">Keluhan</label>
                    <textarea name="keluhan" rows="4"
                        class="w-full border border-pink-200 rounded-lg p-3"
                        placeholder="Tuliskan keluhan pasien">{{ old('keluhan') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-lg">
                        Simpan Pendaftaran
                    </button>

                    <a href="{{ route('registrations.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </main>
</body>
</html>
