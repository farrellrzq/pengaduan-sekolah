<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl p-8 max-w-lg text-center">

        {{-- ICON --}}
        <div class="text-4xl mb-4">
            🏫
        </div>

        {{-- TITLE --}}
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Selamat Datang
        </h1>

        <p class="text-gray-600 mb-6">
            di Website Pengaduan Sarana Sekolah
        </p>

        {{-- DESKRIPSI --}}
        <p class="text-sm text-gray-500 mb-6">
            Laporkan fasilitas yang rusak atau bermasalah dengan mudah dan cepat.
            Pantau status laporan Anda secara online.
        </p>

        {{-- BUTTON --}}
        <div class="flex gap-3 justify-center">

            <a href="/login"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm transition">
                Login
            </a>

            <a href="/register"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg text-sm transition">
                Daftar
            </a>

        </div>

        {{-- NOTE --}}
        <p class="text-xs text-gray-400 mt-6">
            Silakan login terlebih dahulu untuk mengirim laporan
        </p>

    </div>

</body>
</html>


<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
body {
    animation: fadeIn 0.4s ease;
}
</style>
