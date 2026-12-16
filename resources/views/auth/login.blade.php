<x-layouts.public title="Masuk" :siteName="$siteName">
    <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-16">
        <div class="mb-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center">
                <x-ui.brand-logo variant="dark" size="lg" />
            </a>
            <h1 class="mt-5 text-2xl font-semibold tracking-tight text-cocoa-900">Masuk ke akun</h1>
            <p class="mt-1 text-sm text-cocoa-600">Lanjutkan edit undangan, kelola tamu, dan cek status pesanan.</p>
        </div>

        <x-ui.flash />

        <x-ui.card class="p-6">
            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="ui-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="ui-input mt-1.5">
                </div>

                <div>
                    <label for="password" class="ui-label">Kata Sandi</label>
                    <input id="password" name="password" type="password" required class="ui-input mt-1.5">
                </div>

                <label class="flex items-center gap-2 text-sm text-cocoa-600">
                    <input type="checkbox" name="remember" class="rounded border-cream-300 text-cocoa-700">
                    <span>Tetap masuk di perangkat ini</span>
                </label>

                <x-ui.button type="submit" class="w-full">Masuk</x-ui.button>
            </form>
        </x-ui.card>

        <p class="mt-6 text-center text-sm text-cocoa-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-cocoa-900 underline underline-offset-4">Daftar sekarang</a>
        </p>
    </div>
</x-layouts.public>
