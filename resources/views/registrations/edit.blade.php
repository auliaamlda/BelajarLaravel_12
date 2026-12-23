
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pendaftaran - Glow Beauty Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-pink-600">Glow Beauty Clinic</h1>
        <a href="{{ route('dashboard') }}" class="text-pink-600">Dashboard</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <h2 class="text-3xl font-bold text-pink-800 mb-2">Edit Pendaftaran</h2>
        <p class="text-gray-500 mb-8">Perbarui informasi pendaftaran pasien.</p>

        <div class="bg-white rounded-xl shadow-sm p-8">

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('registrations.update', $registration->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block font-medium mb-2">Pasien</label>
                    <select name="patient_id" class="w-full border border-pink-200 rounded-lg p-3" required>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}"
                                @selected(old('patient_id', $registration->patient_id) == $patient->id)>
                                {{ $patient->nama_pasien }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Treatment</label>
                    <select name="treatment_id" class="w-full border border-pink-200 rounded-lg p-3" required>
                        @foreach ($treatments as $treatment)
                            <option value="{{ $treatment->id }}"
                                @selected(old('treatment_id', $registration->treatment_id) == $treatment->id)>
                                {{ $treatment->nama_treatment }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan"
                        value="{{ old('tanggal_kunjungan', $registration->tanggal_kunjungan) }}"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Jam Kunjungan</label>
                    <input type="time" name="jam_kunjungan"
                        value="{{ old('jam_kunjungan', substr($registration->jam_kunjungan, 0, 5)) }}"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                </div>

                <div class="mb-5">
                    <label class="block font-medium mb-2">Keluhan</label>
                    <textarea name="keluhan" rows="4"
                        class="w-full border border-pink-200 rounded-lg p-3">{{ old('keluhan', $registration->keluhan) }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-2">Status Pendaftaran</label>
                    <select name="status_pendaftaran"
                        class="w-full border border-pink-200 rounded-lg p-3" required>
                        @foreach (['Menunggu', 'Diterima', 'Selesai'] as $status)
                            <option value="{{ $status }}"
                                @selected(old('status_pendaftaran', $registration->status_pendaftaran) == $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-lg">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('registrations.index') }}"
                        class="bg-gray-200 px-6 py-3 rounded-lg">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
