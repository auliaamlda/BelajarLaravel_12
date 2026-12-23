
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Glow Beauty Clinic</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 min-h-screen text-gray-700">

    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-pink-600">
            Glow Beauty Clinic
        </h1>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <section class="bg-pink-200 rounded-2xl p-10 mb-10">
            <h2 class="text-3xl font-bold text-pink-900 mb-3">
                Selamat Datang di Glow Beauty Clinic!
            </h2>

            <p class="text-pink-900 leading-relaxed">
                Sistem Informasi Pendaftaran Klinik Kecantikan.
                Kelola data pasien, treatment, dan pendaftaran
                dengan mudah melalui dashboard ini.
            </p>
        </section>

        <h2 class="text-2xl font-bold text-pink-800 mb-6">
            Menu Utama
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl shadow-sm p-7">
                <h3 class="text-xl font-bold text-pink-600 mb-3">
                    Data Pasien
                </h3>

                <p class="text-gray-500 mb-6">
                    Informasi dan data pasien klinik kecantikan.
                </p>

                <a href="{{ route('patients.index') }}"
                   class="inline-block bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-lg">
                    Kelola Pasien
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-7">
                <h3 class="text-xl font-bold text-pink-600 mb-3">
                    Data Treatment
                </h3>

                <p class="text-gray-500 mb-6">
                    Daftar perawatan dan informasi treatment klinik.
                </p>

                <a href="{{ route('treatments.index') }}"
                   class="inline-block bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-lg">
                    Kelola Treatment
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-7">
                <h3 class="text-xl font-bold text-pink-600 mb-3">
                    Data Pendaftaran
                </h3>

                <p class="text-gray-500 mb-6">
                    Jadwal kunjungan dan pendaftaran pasien.
                </p>

                <a href="{{ route('registrations.index') }}"
                   class="inline-block bg-pink-500 hover:bg-pink-600 text-white px-5 py-3 rounded-lg">
                    Kelola Pendaftaran
                </a>
            </div>

        </div>

    </main>

    <footer class="text-center text-gray-400 text-sm py-6">
        &copy; 2026 Glow Beauty Clinic. All Rights Reserved.
    </footer>

</body>
</html>
