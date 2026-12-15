<x-layouts.public title="Masuk" :siteName="$siteName">
    <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-16">
        <div class="mb-8">
            <a href="{{ route('landing') }}" class="font-serif text-3xl tracking-tight text-stone-900">{{ $siteName }}</a>
            <h1 class="mt-4 text-xl font-semibold tracking-tight text-stone-900">Masuk ke akun Anda</h1>
            <p class="mt-1 text-sm text-stone-600">Kelola draft undangan, daftar tamu, dan pesanan Anda.</p>
        </div>

        <x-ui.flash />

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4 rounded-xl border border-stone-200 bg-white p-6">
            @csrf
            <div>
                <label for="email" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium uppercase tracking-wider text-stone-600">Kata Sandi</label>
                <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 focus:border-stone-900 focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-stone-900 focus:ring-stone-900">
                <span>Tetap masuk di perangkat ini</span>
            </label>

            <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-800">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-stone-900 underline underline-offset-4">Daftar sekarang</a>
        </p>
    </div>
</x-layouts.public>
