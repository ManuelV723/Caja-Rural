<x-layouts.app title="Panel administrativo | Caja Rural">
    @php($role = auth()->user()->role)
    <section class="bg-[#f4f4ed] px-5 py-14 sm:px-8 lg:px-12 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="section-kicker"><span></span> Área administrativa</p>
                    <h1 class="mt-3 font-display text-3xl font-extrabold tracking-[-.04em] text-forest sm:text-4xl">Bienvenido, {{ auth()->user()->name }}.</h1>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-stone-600">Este espacio se adapta a tus responsabilidades en Caja Rural Esfuerzo y Trabajo.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-forest/10 bg-white px-4 py-2 text-xs font-bold text-forest"><i data-lucide="shield-check" class="size-4 text-olive"></i> {{ $role->label() }}</span>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                @if ($role === \App\Enums\UserRole::GERENTE)
                    <article class="rounded-[26px] border border-stone-200 bg-white p-7 sm:p-8">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e7eedc] text-forest"><i data-lucide="chart-no-axes-combined" class="size-5"></i></span>
                        <h2 class="mt-6 font-display text-xl font-bold text-forest">Gestión general</h2>
                        <p class="mt-2 text-sm leading-6 text-stone-500">Área para supervisar la operación, el portafolio de créditos y la actividad de la cooperativa.</p>
                    </article>
                    <article class="rounded-[26px] border border-stone-200 bg-white p-7 sm:p-8">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e5edf0] text-[#456b76]"><i data-lucide="users-round" class="size-5"></i></span>
                        <h2 class="mt-6 font-display text-xl font-bold text-forest">Socios y equipo</h2>
                        <p class="mt-2 text-sm leading-6 text-stone-500">El perfil de gerencia podrá coordinar usuarios, revisar solicitudes y consultar reportes.</p>
                    </article>
                @else
                    <article class="rounded-[26px] border border-stone-200 bg-white p-7 sm:p-8">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#f2ecdc] text-[#987343]"><i data-lucide="landmark" class="size-5"></i></span>
                        <h2 class="mt-6 font-display text-xl font-bold text-forest">Caja y tesorería</h2>
                        <p class="mt-2 text-sm leading-6 text-stone-500">Área para registrar operaciones de caja y dar seguimiento a movimientos financieros.</p>
                    </article>
                    <article class="rounded-[26px] border border-stone-200 bg-white p-7 sm:p-8">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e7eedc] text-forest"><i data-lucide="file-spreadsheet" class="size-5"></i></span>
                        <h2 class="mt-6 font-display text-xl font-bold text-forest">Reportes operativos</h2>
                        <p class="mt-2 text-sm leading-6 text-stone-500">Acceso al trabajo diario de caja y a los reportes correspondientes a tesorería.</p>
                    </article>
                @endif
            </div>
            <div class="mt-5 rounded-2xl border border-olive/15 bg-white/70 p-5 text-sm leading-6 text-stone-600"><span class="font-bold text-forest">Perfil de acceso:</span> gerente y tesorería forman parte del grupo administrativo; sus permisos se aplican desde las rutas protegidas.</div>
        </div>
    </section>
</x-layouts.app>
