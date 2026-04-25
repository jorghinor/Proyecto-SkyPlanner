<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login | SkyPlanner Modern</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans bg-slate-50">
        <main class="mx-auto flex min-h-screen max-w-5xl items-center px-4 py-10">
            <div class="grid w-full gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <section class="glass-panel p-8">
                    <p class="inline-flex rounded-full bg-sky-500/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-sky-700">
                        Web Access
                    </p>
                    <h1 class="mt-4 text-5xl font-bold tracking-tight text-slate-900">SkyPlanner</h1>
                    <p class="mt-4 max-w-xl text-lg text-slate-600">
                        Ingreso web a la nueva plataforma Laravel usando los usuarios migrados desde `sf_guard_user`.
                    </p>
                    <div class="mt-8 space-y-2 text-sm text-slate-500 italic">
                        <p>Tip: Ahora puedes usar tu <strong>correo</strong> o tu <strong>nombre de usuario</strong> del sistema antiguo.</p>
                    </div>
                </section>

                <section class="glass-panel p-8 bg-white/80">
                    <h2 class="text-2xl font-semibold text-slate-800">Iniciar sesión</h2>
                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="login" class="mb-2 block text-sm font-medium text-slate-700">Correo o Usuario</label>
                            <input id="login" name="login" type="text" value="{{ old('login') }}"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 transition focus:border-sky-400"
                                   required placeholder="anaeli o email@example.com">
                            @error('login')
                                <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                            <input id="password" name="password" type="password"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none ring-0 transition focus:border-sky-400"
                                   required placeholder="••••••••">
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-3 text-sm text-slate-600 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600">
                                Recordarme
                            </label>
                        </div>
                        <button type="submit" class="w-full rounded-2xl bg-slate-900 px-5 py-3 font-semibold text-white transition hover:bg-slate-800 active:scale-[0.98]">
                            Entrar
                        </button>
                    </form>
                </section>
            </div>
        </main>
    </body>
</html>
