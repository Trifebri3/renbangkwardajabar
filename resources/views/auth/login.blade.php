<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900 tracking-tight">Masuk ke Sistem</h2>
        <p class="text-xs text-gray-500 mt-1">Gunakan akun terdaftar untuk mengakses perencanaan kerja Renbang Jabar.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="loginForm" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">Alamat Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-gray-500 focus:ring-0 text-xs text-gray-800 transition"
                   placeholder="nama@pramukajabar.id" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-semibold text-gray-700">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-gray-500 hover:text-gray-800 hover:underline" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>

            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-gray-500 focus:ring-0 text-xs text-gray-800 transition"
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-gray-300 text-gray-900 focus:ring-0" name="remember">
                <span class="ms-2 text-xs text-gray-600 font-medium">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 bg-gray-900 hover:bg-gray-800 text-white font-semibold rounded-lg text-xs transition">
            Masuk ke Dashboard
        </button>
    </form>

    <!-- Quick Demo Accounts -->
    <div class="mt-6 pt-5 border-t border-gray-200">
        <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-2">
            Akun Percobaan (Password: password):
        </p>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <button type="button" onclick="fillCredentials('admin@pramukajabar.id')" class="text-left p-2 rounded-lg bg-gray-50 hover:bg-gray-100 border border-gray-200 transition">
                <div class="font-bold text-gray-900 text-xs">Administrator</div>
                <div class="text-[11px] text-gray-500 truncate">admin@pramukajabar.id</div>
            </button>
            <button type="button" onclick="fillCredentials('pimpinan@pramukajabar.id')" class="text-left p-2 rounded-lg bg-gray-50 hover:bg-gray-100 border border-gray-200 transition">
                <div class="font-bold text-gray-900 text-xs">Pimpinan Kwarda</div>
                <div class="text-[11px] text-gray-500 truncate">pimpinan@pramukajabar.id</div>
            </button>
            <button type="button" onclick="fillCredentials('renbang@pramukajabar.id')" class="text-left p-2 rounded-lg bg-gray-50 hover:bg-gray-100 border border-gray-200 transition">
                <div class="font-bold text-gray-900 text-xs">Staf Renbang</div>
                <div class="text-[11px] text-gray-500 truncate">renbang@pramukajabar.id</div>
            </button>
            <button type="button" onclick="fillCredentials('bidang@pramukajabar.id')" class="text-left p-2 rounded-lg bg-gray-50 hover:bg-gray-100 border border-gray-200 transition">
                <div class="font-bold text-gray-900 text-xs">Pengurus Bidang</div>
                <div class="text-[11px] text-gray-500 truncate">bidang@pramukajabar.id</div>
            </button>
        </div>
    </div>

    <script>
        function fillCredentials(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</x-guest-layout>
