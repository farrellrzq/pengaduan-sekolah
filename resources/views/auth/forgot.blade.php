<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-6 rounded-lg shadow w-full max-w-md">

    <h2 class="text-xl font-bold mb-4 text-center">
        Lupa Password
    </h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-2 mb-3">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST">
        @csrf

        <input type="text" name="nis" placeholder="Masukkan NIS"
            class="w-full border p-2 mb-3 rounded" required>

        <input type="password" name="password" placeholder="Password Baru"
            class="w-full border p-2 mb-3 rounded" required>

        <button class="w-full bg-blue-600 text-white py-2 rounded">
            Reset Password
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="/login" class="text-sm text-gray-600 hover:underline">
            ← Kembali ke Login
        </a>
    </div>

</div>

</body>
</html>
