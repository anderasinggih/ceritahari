<x-layouts.public title="Daftar" :siteName="$siteName">
    <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-16">
        <div class="mb-8">
            <a href="{{ route('landing') }}" class="font-serif text-3xl tracking-tight text-stone-900">{{ $siteName }}</a>
            <h1 class="mt-4 text-xl font-semibold tracking-tight text-stone-900">Buat akun baru</h1>
            <p class="mt-1 text-sm text-stone-600">Mulai susun draft undangan gratis, bayar hanya saat siap tayang.</p>
        </div>

        <x-ui.flash />

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6">
            @csrf
            <div>
                <label for="name" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <div>
                <label for="phone" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Nomor WhatsApp (Opsional, format 08...)</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="081234567890" class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Kata Sandi</label>
                <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Ulangi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">
                Buat Akun
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-stone-900 underline underline-offset-4">Masuk di sini</a>
        </p>
    </div>
</x-layouts.public>
