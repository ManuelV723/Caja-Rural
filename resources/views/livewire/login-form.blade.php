<section class="relative overflow-hidden bg-[#f4f4ed]">
    <div class="pointer-events-none absolute -left-32 top-12 size-80 rounded-full bg-lime/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 bottom-0 size-96 rounded-full bg-forest/10 blur-3xl"></div>
    <div class="relative mx-auto grid min-h-[calc(100vh-180px)] max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[1fr_.9fr] lg:px-12 lg:py-20">
        <div class="max-w-xl">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-forest/10 bg-white/70 px-3 py-1.5 text-[11px] font-bold uppercase tracking-[.16em] text-forest"><i data-lucide="shield-check" class="size-3.5"></i> Portal de socios</a>
            <h1 class="mt-7 font-display text-4xl font-extrabold leading-[1.12] tracking-[-.04em] text-forest sm:text-5xl">Tu esfuerzo merece <span class="text-olive">crecer con confianza.</span></h1>
            <p class="mt-5 max-w-md text-base leading-7 text-stone-600">Ingresa a tu espacio seguro para dar seguimiento a tus gestiones y seguir construyendo tus proyectos.</p>
            <div class="mt-9 hidden items-center gap-4 lg:flex">
                <div class="flex -space-x-2">
                    <span class="flex size-10 items-center justify-center rounded-full border-2 border-[#f4f4ed] bg-[#d5ad79] text-xs font-bold text-white">M</span>
                    <span class="flex size-10 items-center justify-center rounded-full border-2 border-[#f4f4ed] bg-[#7b9c66] text-xs font-bold text-white">J</span>
                    <span class="flex size-10 items-center justify-center rounded-full border-2 border-[#f4f4ed] bg-[#a87552] text-xs font-bold text-white">R</span>
                </div>
                <p class="text-xs leading-5 text-stone-500"><span class="font-bold text-forest">Una comunidad que avanza.</span><br>Comprometidos con el campo hondureño.</p>
            </div>
        </div>

        <div class="mx-auto w-full max-w-md rounded-[28px] border border-white bg-white p-7 shadow-[0_24px_80px_-35px_rgba(25,56,39,.28)] sm:p-10">
            <div class="mb-8 flex size-12 items-center justify-center rounded-2xl bg-forest/5 text-forest"><i data-lucide="key-round" class="size-5"></i></div>
            <h2 class="font-display text-2xl font-extrabold tracking-tight text-forest">Bienvenido de vuelta</h2>
            <p class="mt-2 text-sm text-stone-500">Ingresa tus credenciales para continuar.</p>

            <form wire:submit="login" class="mt-8 space-y-5">
                <div>
                    <label for="username" class="mb-2 block text-xs font-bold text-stone-700">Usuario</label>
                    <div class="relative">
                        <i data-lucide="user-round" class="pointer-events-none absolute left-4 top-1/2 size-[18px] -translate-y-1/2 text-stone-400"></i>
                        <input wire:model="username" id="username" name="username" type="text" autocomplete="username" placeholder="Tu nombre de usuario" class="form-input pl-11" required autofocus>
                    </div>
                    @error('username') <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-xs font-bold text-stone-700">Contraseña</label>
                    <div class="relative">
                        <i data-lucide="lock-keyhole" class="pointer-events-none absolute left-4 top-1/2 size-[18px] -translate-y-1/2 text-stone-400"></i>
                        <input wire:model="password" id="password" name="password" type="password" autocomplete="current-password" placeholder="Ingresa tu contraseña" class="form-input pl-11" required>
                    </div>
                    @error('password') <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label class="flex cursor-pointer items-center gap-2.5 text-xs text-stone-600">
                        <input wire:model="remember" type="checkbox" class="size-4 rounded border-stone-300 accent-forest focus:ring-forest">
                        Recordar mi usuario
                    </label>
                    <span class="text-[11px] text-stone-400">Acceso protegido</span>
                </div>
                <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full justify-center !py-3.5">
                    <span wire:loading.remove wire:target="login">Ingresar a mi cuenta <i data-lucide="arrow-right" class="size-4"></i></span>
                    <span wire:loading wire:target="login">Verificando…</span>
                </button>
            </form>
            <div class="mt-7 flex items-start gap-3 rounded-2xl bg-[#f5f6f1] p-4">
                <i data-lucide="info" class="mt-0.5 size-4 shrink-0 text-olive"></i>
                <p class="text-xs leading-5 text-stone-600">¿Necesitas ayuda para ingresar? <a href="{{ route('home') }}#contacto" class="font-bold text-forest underline decoration-forest/30 underline-offset-2">Comunícate con nosotros</a>.</p>
            </div>
        </div>
    </div>
</section>
