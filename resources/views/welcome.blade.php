<x-layouts.app title="Caja Rural Esfuerzo y Trabajo | Crecemos juntos">
    <section class="relative isolate overflow-hidden bg-[#f4f4ed]">
        <div class="absolute inset-0 -z-20 bg-[url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=2200&q=88')] bg-cover bg-center"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#10291f]/95 via-[#173b2a]/85 to-[#173b2a]/25"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-[#10291f]/35 via-transparent to-transparent"></div>
        <div class="mx-auto grid min-h-[660px] max-w-7xl items-center gap-12 px-5 py-20 sm:px-8 lg:min-h-[700px] lg:grid-cols-[1.05fr_.95fr] lg:px-12 lg:py-24">
            <div class="max-w-2xl text-white">
                <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-[10px] font-bold uppercase tracking-[.2em] text-lime backdrop-blur-sm"><span class="size-1.5 rounded-full bg-lime"></span> Finanzas para el desarrollo rural</div>
                <h1 class="font-display text-[clamp(3.1rem,7vw,5.8rem)] font-extrabold leading-[.99] tracking-[-.055em]">El futuro del campo <span class="text-lime">crece contigo.</span></h1>
                <p class="mt-7 max-w-lg text-base leading-7 text-white/75 sm:text-lg sm:leading-8">Acompañamos a productores y emprendedores con crédito solidario para que sus ideas florezcan y sus comunidades prosperen.</p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a class="btn-lime" href="#soluciones">Conoce cómo te apoyamos <i data-lucide="arrow-right" class="size-4"></i></a>
                    <a class="btn-glass" href="{{ route('login') }}"><i data-lucide="lock-keyhole" class="size-4"></i> Acceso socios</a>
                </div>
                <div class="mt-14 flex flex-wrap gap-x-9 gap-y-4 border-t border-white/20 pt-6 text-xs font-medium text-white/70">
                    <span class="flex items-center gap-2"><i data-lucide="badge-check" class="size-4 text-lime"></i> Atención cercana</span>
                    <span class="flex items-center gap-2"><i data-lucide="handshake" class="size-4 text-lime"></i> Confianza mutua</span>
                    <span class="flex items-center gap-2"><i data-lucide="sprout" class="size-4 text-lime"></i> Desarrollo local</span>
                </div>
            </div>
            <div class="hidden justify-end lg:flex">
                <div class="w-[310px] rounded-[28px] border border-white/20 bg-white/10 p-6 text-white shadow-2xl backdrop-blur-xl xl:mr-4">
                    <div class="flex items-start justify-between"><span class="flex size-11 items-center justify-center rounded-2xl bg-lime text-forest"><i data-lucide="wheat" class="size-5"></i></span><i data-lucide="move-up-right" class="size-4 text-white/60"></i></div>
                    <p class="mt-9 text-xs font-semibold uppercase tracking-[.17em] text-white/55">Nuestro propósito</p>
                    <p class="mt-3 font-display text-2xl font-bold leading-snug">Que cada buena idea encuentre tierra fértil.</p>
                    <div class="mt-7 h-px bg-white/15"></div>
                    <p class="mt-4 text-xs leading-5 text-white/60">Cultivamos oportunidades con quienes trabajan por una vida mejor.</p>
                </div>
            </div>
        </div>
        <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-[#f4f4ed] to-transparent"></div>
    </section>

    <section id="nosotros" class="bg-[#f4f4ed] px-5 pb-16 sm:px-8 lg:px-12 lg:pb-24">
        <div class="mx-auto grid max-w-7xl gap-10 rounded-[28px] border border-stone-200/80 bg-white px-6 py-8 shadow-[0_20px_60px_-45px_rgba(22,51,36,.25)] sm:px-10 md:grid-cols-[.8fr_1.2fr] md:items-center md:gap-16 md:py-11">
            <div>
                <p class="section-kicker"><span></span> Somos comunidad</p>
                <h2 class="mt-3 font-display text-3xl font-extrabold leading-tight tracking-[-.04em] text-forest sm:text-4xl">El trabajo compartido <span class="text-olive">da frutos.</span></h2>
            </div>
            <div class="flex gap-4">
                <span class="mt-1 hidden h-14 w-1 shrink-0 rounded-full bg-lime md:block"></span>
                <p class="text-sm leading-7 text-stone-600 sm:text-base">En Caja Rural Esfuerzo y Trabajo creemos en el potencial de nuestra gente. Unimos ahorro, solidaridad y acompañamiento para impulsar a familias que producen, emprenden y hacen crecer la economía de sus comunidades.</p>
            </div>
        </div>
    </section>

    <section id="soluciones" class="bg-white px-5 py-20 sm:px-8 lg:px-12 lg:py-28">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
                <div class="max-w-xl">
                    <p class="section-kicker"><span></span> Impulso para tus proyectos</p>
                    <h2 class="mt-3 font-display text-3xl font-extrabold tracking-[-.04em] text-forest sm:text-4xl">Tu próximo paso, <span class="text-olive">bien acompañado.</span></h2>
                </div>
                <p class="max-w-sm text-sm leading-6 text-stone-500">Soluciones pensadas para los ciclos, las metas y el esfuerzo de cada emprendimiento rural.</p>
            </div>
            <div class="mt-11 grid gap-4 md:grid-cols-3">
                <article class="group rounded-[26px] border border-stone-200 bg-[#fbfbf8] p-7 transition hover:-translate-y-1 hover:border-olive/30 hover:shadow-[0_20px_50px_-35px_rgba(27,67,45,.35)]">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e7eedc] text-forest"><i data-lucide="wheat" class="size-5"></i></span>
                    <h3 class="mt-7 font-display text-xl font-bold text-forest">Agricultura</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-500">Capital de trabajo para sembrar, cosechar y fortalecer la producción de tu parcela.</p>
                    <div class="mt-6 flex items-center gap-2 text-xs font-bold text-olive">Crece a tu ritmo <i data-lucide="arrow-up-right" class="size-3.5 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i></div>
                </article>
                <article class="group rounded-[26px] border border-stone-200 bg-[#fbfbf8] p-7 transition hover:-translate-y-1 hover:border-olive/30 hover:shadow-[0_20px_50px_-35px_rgba(27,67,45,.35)]">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-[#f2ecdc] text-[#987343]"><i data-lucide="beef" class="size-5"></i></span>
                    <h3 class="mt-7 font-display text-xl font-bold text-forest">Ganadería</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-500">Apoyo para mejorar tu hato, cuidar tus animales y hacer crecer tu actividad pecuaria.</p>
                    <div class="mt-6 flex items-center gap-2 text-xs font-bold text-olive">Crece a tu ritmo <i data-lucide="arrow-up-right" class="size-3.5 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i></div>
                </article>
                <article class="group rounded-[26px] border border-stone-200 bg-[#fbfbf8] p-7 transition hover:-translate-y-1 hover:border-olive/30 hover:shadow-[0_20px_50px_-35px_rgba(27,67,45,.35)]">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-[#e5edf0] text-[#456b76]"><i data-lucide="store" class="size-5"></i></span>
                    <h3 class="mt-7 font-display text-xl font-bold text-forest">Emprendimientos</h3>
                    <p class="mt-2 text-sm leading-6 text-stone-500">Financiamiento cercano para oficios, comercios y nuevas ideas que mueven la comunidad.</p>
                    <div class="mt-6 flex items-center gap-2 text-xs font-bold text-olive">Crece a tu ritmo <i data-lucide="arrow-up-right" class="size-3.5 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i></div>
                </article>
            </div>
        </div>
    </section>

    <section id="impacto" class="relative overflow-hidden bg-forest px-5 py-20 text-white sm:px-8 lg:px-12 lg:py-24">
        <div class="absolute -right-20 -top-36 size-96 rounded-full border border-white/10"></div><div class="absolute -right-5 -top-20 size-64 rounded-full border border-white/10"></div>
        <div class="relative mx-auto grid max-w-7xl gap-10 md:grid-cols-[1fr_1.1fr] md:items-center">
            <div>
                <p class="section-kicker !text-lime"><span class="!bg-lime"></span> Crecimiento con raíces</p>
                <h2 class="mt-4 max-w-lg font-display text-3xl font-extrabold leading-tight tracking-[-.04em] sm:text-4xl">Más que crédito: <span class="text-lime">confianza para avanzar.</span></h2>
                <p class="mt-5 max-w-md text-sm leading-7 text-white/65">Nos acercamos a las realidades de cada productor y emprendedor. Porque cuando crece una familia, se fortalece toda su comunidad.</p>
                <a href="{{ route('home') }}#contacto" class="btn-lime mt-8">Conversemos sobre tu proyecto <i data-lucide="arrow-right" class="size-4"></i></a>
            </div>
            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                <div class="rounded-[24px] border border-white/10 bg-white/[.06] p-5 sm:p-7"><i data-lucide="users-round" class="size-5 text-lime"></i><p class="mt-5 font-display text-lg font-bold">Cercanía</p><p class="mt-1 text-xs leading-5 text-white/55">Escuchamos antes de proponer.</p></div>
                <div class="rounded-[24px] border border-white/10 bg-white/[.06] p-5 sm:p-7"><i data-lucide="sprout" class="size-5 text-lime"></i><p class="mt-5 font-display text-lg font-bold">Oportunidad</p><p class="mt-1 text-xs leading-5 text-white/55">Impulsamos ideas con propósito.</p></div>
                <div class="rounded-[24px] border border-white/10 bg-white/[.06] p-5 sm:p-7"><i data-lucide="heart-handshake" class="size-5 text-lime"></i><p class="mt-5 font-display text-lg font-bold">Solidaridad</p><p class="mt-1 text-xs leading-5 text-white/55">Avanzamos mejor cuando avanzamos juntos.</p></div>
                <div class="rounded-[24px] border border-white/10 bg-white/[.06] p-5 sm:p-7"><i data-lucide="map-pinned" class="size-5 text-lime"></i><p class="mt-5 font-display text-lg font-bold">Raíces</p><p class="mt-1 text-xs leading-5 text-white/55">Creemos en el potencial local.</p></div>
            </div>
        </div>
    </section>

    <section class="bg-[#f4f4ed] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 rounded-[28px] bg-[#e7eedc] px-7 py-9 sm:px-10 md:flex-row md:items-center md:py-11">
            <div><p class="text-xs font-bold uppercase tracking-[.16em] text-olive">Cada proyecto comienza con una conversación</p><h2 class="mt-2 font-display text-2xl font-extrabold tracking-tight text-forest sm:text-3xl">¿Listo para dar el siguiente paso?</h2></div>
            <a href="#contacto" class="btn-primary shrink-0">Estamos para escucharte <i data-lucide="arrow-right" class="size-4"></i></a>
        </div>
    </section>
</x-layouts.app>
