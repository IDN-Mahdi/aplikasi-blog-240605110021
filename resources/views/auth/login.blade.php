<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penulis - Blog Kami</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Login CMS</h1>
            <p class="text-slate-500 text-sm mt-1">Silakan masuk menggunakan akun penulis Anda</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 text-red-600 p-3 rounded mb-4 text-sm font-medium border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.action') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1">Username</label>
                <input type="text" name="user_name" class="w-full border border-slate-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full border border-slate-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required>
            </div>
            <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-medium py-2 rounded-md transition">Login</button>
        </form>
        <a href="{{ url('/') }}" class="block text-center mt-6 text-sm text-slate-500 hover:text-slate-800">&larr; Kembali ke Beranda</a>
    </div>
</body>
</html>