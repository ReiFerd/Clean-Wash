<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanWash Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#eef4ff] flex flex-col items-center justify-center px-4 text-slate-800">

    <div class="w-full max-w-sm">

        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-[#0b2545]">CleanWash</h1>
            <p class="text-sm text-slate-500 mt-2">Masuk ke akun Anda</p>
        </div>

        @if ($errors->any())
            <div class="w-full mb-4 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST"
            class="w-full bg-white p-7 rounded-2xl shadow-lg border border-[#dce6f3] space-y-5">

            @csrf

            <div>
                <label for="username" class="block text-sm font-semibold text-[#0b2545] mb-2">
                    Username
                </label>
                <input type="text" id="username" name="username"
                    value="{{ old('username') }}" required autofocus
                    class="w-full px-4 py-3 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#0b2545] focus:ring-2 focus:ring-[#0b2545]/20 transition">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-[#0b2545] mb-2">
                    Password
                </label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-3 text-sm border border-slate-300 rounded-lg focus:outline-none focus:border-[#0b2545] focus:ring-2 focus:ring-[#0b2545]/20 transition">
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-[#0b2545] hover:bg-[#174a7e] text-white text-sm font-semibold py-3 px-4 rounded-lg transition duration-200 shadow-sm">
                    Login
                </button>
            </div>
        </form>

        <p class="mt-6 text-sm text-center text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}"
                class="text-[#0b2545] hover:text-[#174a7e] font-semibold hover:underline">
                Register
            </a>
        </p>

    </div>
</body>
</html>