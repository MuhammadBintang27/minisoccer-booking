<x-layouts.site title="Lupa Password - MYSOC Meulaboh">
    <section class="mx-auto max-w-md px-6 py-16">
        <div class="rounded-xl bg-white p-8 shadow-sm">
            <h1 class="text-xl font-bold text-slate-800">Lupa Password</h1>
            <p class="mt-2 text-sm text-slate-600">Masukkan email akun kamu. Kami akan kirim link untuk membuat password baru.</p>

            @if (session('status'))
                <div class="mt-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-navy focus:outline-none">
                </div>

                <button type="submit" class="w-full rounded-lg bg-gold px-4 py-2 font-semibold text-navy-dark hover:bg-gold-dark">
                    Kirim Link Reset
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Ingat password? <a href="{{ route('login') }}" class="font-semibold text-navy hover:underline">Kembali ke login</a>
            </p>
        </div>
    </section>
</x-layouts.site>
