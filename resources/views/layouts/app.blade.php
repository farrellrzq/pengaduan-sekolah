<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Pengaduan Sekolah')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body class="bg-gray-100 min-h-screen" font-['Inter']>


<nav class="bg-white shadow sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">

        <a href="/form" class="text-l font-bold text-black-500 flex items-center gap-2">
            <img src="{{ asset('image/logotb.png') }}" alt="Logo" class="w-14 h-14">
            Pengaduan SMK TB
        </a>


        <div class="hidden md:flex items-center gap-6 text-sm font-medium">

            <a href="/form"
               class="text-gray-700 hover:text-green-700">
                Beranda
            </a>

            <a href="/cek-laporan"
               class="text-gray-700 hover:text-green-700">
                Cek Detail Laporan
            </a>


        </div>


        <div class="flex items-center gap-3 text-sm">

            @auth
                <form action="/logout" method="POST">
                    @csrf

                    <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50">
                        <svg xmlns="http://w3.org" viewBox="0 0 24 24" fill="currentColor" class="size-5 mr-2">
                            <path fill-rule="evenodd"
                                d="M7.5 3.75A1.5 1.5 0 006 5.25v13.5a1.5 1.5 0 001.5 1.5h6a1.5 1.5 0 001.5-1.5V15a.75.75 0 011.5 0v3.75a3 3 0 01-3 3h-6a3 3 0 01-3-3V5.25a3 3 0 013-3h6a3 3 0 013 3V9A.75.75 0 0115 9V5.25a1.5 1.5 0 00-1.5-1.5h-6zm10.72 4.72a.75.75 0 011.06 0l3 3a.75.75 0 010 1.06l-3 3a.75.75 0 11-1.06-1.06l1.72-1.72H9a.75.75 0 010-1.5h10.94l-1.72-1.72a.75.75 0 010-1.06z"
                                clip-rule="evenodd" />
                        </svg>
                        Logout
                    </button>

                </form>
            @else
                <a href="/login"
                   class="text-gray-700 hover:text-green-700">
                    Login
                </a>

                <a href="/register"
                   class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-1.5 rounded ">
                    Register
                </a>
            @endauth

        </div>

    </div>

</nav>



<div class="max-w-6xl mx-auto px-6 mt-20 pb-16">

    <div class="bg-white rounded shadow-lg px-10 py-8">

        @yield('content')

    </div>

</div>

</body>
</html>
