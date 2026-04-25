<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SkyPlanner Modern') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans">
        <main class="mx-auto flex min-h-screen max-w-7xl flex-col gap-10 px-6 py-8 lg:px-10">
            <header class="glass-panel flex flex-col gap-6 overflow-hidden p-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl space-y-5">
                    <p class="inline-flex items-center rounded-full bg-sky-500/10 px-4 py-1 text-sm font-medium tracking-[0.2em] text-sky-700 uppercase">
                        Migration Workspace
                    </p>
                    <div class="space-y-3">
                        <h1 class="text-4xl font-bold tracking-tight text-[var(--color-ink)] lg:text-6xl">
                            SkyPlanner on Laravel, PostgreSQL, JWT and Docker
                        </h1>
                        <p class="max-w-2xl text-lg leading-8 text-[var(--color-steel)]">
                            Base moderna creada en paralelo al sistema legado de Symfony 1.4 para migrar por dominios:
                            proyectos, releases, sprints, historias de usuario y tareas.
                        </p>
                    </div>
                </div>
                <div class="grid gap-3 text-sm text-[var(--color-steel)] sm:grid-cols-2">
                    <div class="rounded-2xl bg-[var(--color-ink)] px-5 py-4 text-white">
                        <p class="text-white/60">API Base</p>
                        <p class="mt-1 text-xl font-semibold">/api/*</p>
                    </div>
                    <div class="rounded-2xl bg-[var(--color-sun)] px-5 py-4 text-[var(--color-ink)]">
                        <p class="text-[var(--color-ink)]/60">Auth</p>
                        <p class="mt-1 text-xl font-semibold">JWT bearer</p>
                    </div>
                </div>
            </header>

            <section class="grid gap-6 lg:grid-cols-[1.3fr_0.9fr]">
                <article class="glass-panel p-8">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-semibold">Migration Scope</h2>
                        <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-sm font-medium text-emerald-700">
                            In progress
                        </span>
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Data layer</p>
                            <p class="mt-2 text-lg font-semibold">PostgreSQL-ready schema</p>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Users, projects, releases, sprints, user stories, tasks and project memberships.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Infrastructure</p>
                            <p class="mt-2 text-lg font-semibold">Docker stack</p>
                            <p class="mt-2 text-sm leading-6 text-slate-600">App, Nginx, Node and PostgreSQL services prepared for local development.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Security</p>
                            <p class="mt-2 text-lg font-semibold">JWT endpoints</p>
                            <p class="mt-2 text-sm leading-6 text-slate-600">Register, login, refresh, current user and logout endpoints already scaffolded.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">UI layer</p>
                            <p class="mt-2 text-lg font-semibold">Tailwind 4 base</p>
                            <p class="mt-2 text-sm leading-6 text-slate-600">New visual direction prepared for modern screens without touching the legacy theme.</p>
                        </div>
                    </div>
                </article>

                <aside class="glass-panel p-8">
                    <h2 class="text-2xl font-semibold">Initial Endpoints</h2>
                    <ul class="mt-6 space-y-3 text-sm leading-6 text-slate-700">
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">POST /api/auth/register</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">POST /api/auth/login</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">POST /api/auth/refresh</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">GET /api/projects</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">GET /api/releases</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">GET /api/sprints</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">GET /api/user-stories</code></li>
                        <li><code class="rounded bg-slate-950 px-2 py-1 text-white">GET /api/tasks</code></li>
                    </ul>
                </aside>
            </section>
        </main>
    </body>
</html>
