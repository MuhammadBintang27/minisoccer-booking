<x-layouts.site title="Reset Password - MYSOC Meulaboh">
    <section class="mx-auto max-w-md px-6 py-16">
        <div class="rounded-xl bg-white p-8 shadow-sm">
            <h1 class="text-xl font-bold text-slate-800">Buat Password Baru</h1>

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-navy focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password Baru</label>
                    <input id="password" type="password" name="password" required autofocus autocomplete="new-password"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-navy focus:outline-none">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Ulangi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-navy focus:outline-none">
                </div>

                <button type="submit" class="w-full rounded-lg bg-gold px-4 py-2 font-semibold text-navy-dark hover:bg-gold-dark">
                    Simpan Password
                </button>
            </form>
        </div>
    </section>
</x-layouts.site>
