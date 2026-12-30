<x-layouts.app title="Mi espacio | Caja Rural">
    <section class="bg-[#f4f4ed] px-5 py-14 sm:px-8 lg:px-12 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="rounded-[28px] bg-forest px-7 py-9 text-white sm:px-10 sm:py-12">
                <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[.2em] text-lime"><i data-lucide="sprout" class="size-4"></i> Portal de socios</p>
                <h1 class="mt-4 font-display text-3xl font-extrabold tracking-[-.04em] sm:text-4xl">Hola, {{ auth()->user()->name }}.</h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-white/65">Bienvenido a tu espacio en Caja Rural Esfuerzo y Trabajo. Aquí podrás consultar la información y los servicios disponibles para ti como socio.</p>
            </div>
            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <article class="rounded-[24px] border border-stone-200 bg-white p-6"><i data-lucide="hand-coins" class="size-5 text-olive"></i><h2 class="mt-5 font-display text-lg font-bold text-forest">Mis créditos</h2><p class="mt-2 text-sm leading-6 text-stone-500">Consulta y seguimiento de tus solicitudes y créditos.</p></article>
                <article class="rounded-[24px] border border-stone-200 bg-white p-6"><i data-lucide="wallet-cards" class="size-5 text-olive"></i><h2 class="mt-5 font-display text-lg font-bold text-forest">Mi ahorro</h2><p class="mt-2 text-sm leading-6 text-stone-500">Información de tus aportaciones y ahorro en la cooperativa.</p></article>
                <article class="rounded-[24px] border border-stone-200 bg-white p-6"><i data-lucide="messages-square" class="size-5 text-olive"></i><h2 class="mt-5 font-display text-lg font-bold text-forest">Acompañamiento</h2><p class="mt-2 text-sm leading-6 text-stone-500">Mantente en contacto con el equipo que acompaña tu proyecto.</p></article>
            </div>
        </div>
    </section>
</x-layouts.app>
