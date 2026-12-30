<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#153c2b">
    <meta name="description" content="Caja Rural Esfuerzo y Trabajo — juntos hacemos crecer el campo hondureño.">
    <title>{{ $title ?? 'Caja Rural Esfuerzo y Trabajo' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-stone-50 font-sans text-ink antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-50 border-b border-ink/5 bg-white/95 backdrop-blur-xl">
            <nav class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-5 sm:px-8 lg:px-12" aria-label="Navegación principal">
                <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="Caja Rural, inicio">
                    <span class="flex size-11 items-center justify-center rounded-2xl bg-forest text-lime shadow-sm transition group-hover:-rotate-3">
                        <i data-lucide="sprout" class="size-6"></i>
                    </span>
                    <span class="leading-tight">
                        <span class="block font-display text-[13px] font-extrabold tracking-[.12em] text-forest">CAJA RURAL</span>
                        <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[.18em] text-stone-500">Esfuerzo y Trabajo</span>
                    </span>
                </a>

                <div class="hidden items-center gap-8 md:flex">
                    <a class="nav-link" href="{{ route('home') }}#nosotros">Nosotros</a>
                    <a class="nav-link" href="{{ route('home') }}#soluciones">Soluciones</a>
                    <a class="nav-link" href="{{ route('home') }}#impacto">Nuestro impacto</a>
                    <a class="nav-link" href="{{ route('home') }}#contacto">Contacto</a>
                </div>

                <div class="hidden items-center gap-3 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="mr-2 text-sm font-semibold text-forest">Mi espacio</a>
                        <span class="mr-2 hidden text-xs text-stone-500 lg:inline">{{ auth()->user()->role->label() }}</span>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn-secondary !px-4 !py-2.5" type="submit">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Acceso socios</a>
                        <a href="{{ route('home') }}#contacto" class="btn-primary !px-5 !py-2.5">Hablemos <i data-lucide="arrow-up-right" class="size-4"></i></a>
                    @endauth
                </div>

                <button class="flex size-11 items-center justify-center rounded-xl border border-stone-200 text-forest md:hidden" type="button" aria-label="Abrir menú" aria-expanded="false" data-menu-toggle>
                    <i data-lucide="menu" class="size-5" data-menu-icon></i>
                </button>
            </nav>
            <div class="hidden border-t border-stone-100 bg-white px-5 pb-5 md:hidden" data-mobile-menu>
                <div class="mx-auto flex max-w-7xl flex-col gap-1 pt-3">
                    <a class="mobile-nav-link" href="{{ route('home') }}#nosotros">Nosotros</a>
                    <a class="mobile-nav-link" href="{{ route('home') }}#soluciones">Soluciones</a>
                    <a class="mobile-nav-link" href="{{ route('home') }}#impacto">Nuestro impacto</a>
                    <a class="mobile-nav-link" href="{{ route('home') }}#contacto">Contacto</a>
                    <a class="btn-primary mt-3 justify-center" href="{{ route('login') }}">Acceso socios <i data-lucide="arrow-right" class="size-4"></i></a>
                </div>
            </div>
        </header>

        <main class="flex-1">{{ $slot }}</main>

        <footer id="contacto" class="bg-forest text-white">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 py-14 sm:px-8 md:grid-cols-[1.5fr_1fr_1fr] lg:px-12 lg:py-16">
                <div class="max-w-sm">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-white/10 text-lime"><i data-lucide="sprout" class="size-6"></i></span>
                        <span class="leading-tight"><span class="block font-display text-xs font-extrabold tracking-[.13em]">CAJA RURAL</span><span class="mt-1 block text-[10px] uppercase tracking-[.18em] text-white/55">Esfuerzo y Trabajo</span></span>
                    </a>
                    <p class="mt-5 text-sm leading-6 text-white/65">Creciendo junto a quienes hacen florecer nuestras comunidades.</p>
                </div>
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-[.18em] text-lime">Explora</h2>
                    <div class="mt-5 flex flex-col gap-3 text-sm text-white/65">
                        <a class="footer-link" href="{{ route('home') }}#nosotros">Quiénes somos</a>
                        <a class="footer-link" href="{{ route('home') }}#soluciones">Créditos productivos</a>
                        <a class="footer-link" href="{{ route('login') }}">Acceso socios</a>
                    </div>
                </div>
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-[.18em] text-lime">Conversemos</h2>
                    <div class="mt-5 flex flex-col gap-3 text-sm text-white/65">
                        <a class="footer-link flex items-center gap-2" href="mailto:info@cajarural.org"><i data-lucide="mail" class="size-4 text-lime"></i> info@cajarural.org</a>
                        <span class="flex items-center gap-2"><i data-lucide="map-pin" class="size-4 text-lime"></i> Honduras</span>
                        <span class="text-xs text-white/40">Atención cercana, de comunidad a comunidad.</span>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-white/45 sm:px-8 md:flex-row md:items-center md:justify-between lg:px-12">
                    <span>© {{ date('Y') }} Caja Rural Esfuerzo y Trabajo. Todos los derechos reservados.</span>
                    <span>Finanzas solidarias para el desarrollo rural.</span>
                </div>
            </div>
        </footer>
    </div>
    @livewireScripts
</body>
</html>
