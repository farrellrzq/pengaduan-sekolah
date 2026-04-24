<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register Siswa</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen font-['Inter']">


    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">


        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">
            Register Siswa
        </h2>

        <p class="text-sm text-gray-500 text-center mb-6">
            Buat akun untuk mengirim laporan
        </p>


        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded mb-4 text-sm">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif


        <form method="POST" action="/register" class="space-y-4">
            @csrf



            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    NIS
                </label>

                <input type="text" name="nis"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2
                   focus:ring-2 focus:ring-green-400 focus:outline-none"
                    value="{{ old('nis') }}" required>
            </div>



            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kelas
                </label>

                <input type="text" name="kelas"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2
                   focus:ring-2 focus:ring-green-400 focus:outline-none"
                    value="{{ old('kelas') }}" required>
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>

                <div class="relative">

                    <input type="password" id="password" name="password"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 pr-10
                       focus:ring-2 focus:ring-green-400 focus:outline-none"
                        required>


                    <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-3 flex items-center
                       text-gray-400 hover:text-gray-600 transition">


                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5
                             c4.478 0 8.268 2.943 9.542 7
                             -1.274 4.057-5.064 7-9.542 7
                             -4.477 0-8.268-2.943-9.542-7z" />
                        </svg>


                        <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19
                             c-4.478 0-8.268-2.943-9.543-7
                             a9.97 9.97 0 011.563-3.029" />

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21.542 12
                             a9.97 9.97 0 01-1.563 3.029
                             M15 12a3 3 0 00-3-3
                             m0 0a3 3 0 013 3
                             m-3-3L3 3" />
                        </svg>

                    </button>

                </div>
            </div>


            <button
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold
               py-2 rounded-lg transition">

                Daftar

            </button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-6">

            Sudah punya akun?

            <a href="/login" class="text-green-600 hover:underline font-medium">

                Login

            </a>

        </p>

    </div>


    <script>
        function togglePassword() {

            const pass = document.getElementById("password");
            const eyeOpen = document.getElementById("eyeOpen");
            const eyeClosed = document.getElementById("eyeClosed");

            if (pass.type === "password") {

                pass.type = "text";
                eyeOpen.classList.remove("hidden");
                eyeClosed.classList.add("hidden");

            } else {

                pass.type = "password";
                eyeOpen.classList.add("hidden");
                eyeClosed.classList.remove("hidden");

            }
        }
    </script>

</body>

</html>
