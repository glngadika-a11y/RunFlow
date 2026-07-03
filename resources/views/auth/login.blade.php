<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RunFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-800 to-slate-900 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-4">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-xl bg-orange-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg">R</div>
                <h1 class="text-3xl font-bold text-white">RunFlow</h1>
            </div>
            <p class="text-slate-400 text-sm">Platform Manajemen Event Lari</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-xl font-semibold text-slate-800 mb-1">Selamat Datang</h2>
            <p class="text-sm text-slate-500 mb-6">Masuk ke akun Anda untuk melanjutkan.</p>

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                        placeholder="your@email.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-blue-600 border-slate-300 rounded">
                    <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya</label>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-xs text-slate-400 text-center mb-3">Akun Demo</p>
                <div class="grid grid-cols-2 gap-2 text-xs text-center">
                    <div class="bg-slate-50 rounded-lg p-2">
                        <div class="font-medium text-slate-700">Client</div>
                        <div class="text-slate-500">bumn.client@gmail.com</div>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-2">
                        <div class="font-medium text-slate-700">EO</div>
                        <div class="text-slate-500">galang@ayamsayur.id</div>
                    </div>
                </div>
                <p class="text-xs text-slate-400 text-center mt-2">Password: <code class="bg-slate-100 px-1 rounded">password123</code></p>
            </div>
        </div>
    </div>
</body>
</html>
