<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Bunga</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6">
        <h1 class="text-2xl font-bold text-center mb-1">Toko Bunga</h1>
        <p class="text-center text-gray-500 mb-6">Silakan login untuk melanjutkan</p>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <label class="block font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border rounded p-2 mb-4" placeholder="admin@tokobunga.com">

            <label class="block font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full border rounded p-2 mb-4" placeholder="********">

            <label class="flex items-center gap-2 mb-5 text-sm">
                <input type="checkbox" name="remember"> Ingat saya
            </label>

            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded">Login</button>
        </form>
    </div>
</body>
</html>