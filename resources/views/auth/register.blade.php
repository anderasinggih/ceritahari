<x-layouts.public title="Daftar" :siteName="$siteName">
    <div class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-16">
        <div class="mb-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center">
                <x-ui.brand-logo variant="dark" size="lg" />
            </a>
            <h1 class="mt-5 text-2xl font-semibold tracking-tight text-cocoa-900">Buat akun baru</h1>
            <p class="mt-1 text-sm text-cocoa-600">Daftar dulu, buat draft gratis, bayar hanya saat siap dibagikan.</p>
        </div>

        <x-ui.flash />

        <x-ui.card class="p-6">
            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="ui-label">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="ui-input mt-1.5">
                </div>

                <div>
                    <label for="email" class="ui-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="ui-input mt-1.5">
                </div>

                <div>
                    <label for="phone" class="ui-label">Nomor WhatsApp (Opsional, format 08...)</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="081234567890" class="ui-input mt-1.5">
                </div>

                <div>
                    <label for="password" class="ui-label">Kata Sandi</label>
                    <input id="password" name="password" type="password" required class="ui-input mt-1.5">
                </div>

                <div>
                    <label for="password_confirmation" class="ui-label">Ulangi Kata Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="ui-input mt-1.5">
                </div>

                <x-ui.button type="submit" class="w-full">Buat Akun</x-ui.button>
            </form>
        </x-ui.card>

        <p class="mt-6 text-center text-sm text-cocoa-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-cocoa-900 underline underline-offset-4">Masuk di sini</a>
        </p>
    </div>
</x-layouts.public>
