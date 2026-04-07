<x-layouts.app :title="'Cibersafe · Administración'">
    <div class="grid lg:grid-cols-[300px_minmax(0,1fr)] gap-6">
        <aside class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_0_0_1px_rgba(255,255,255,0.03)]">
            <div class="space-y-4">
                <div>
                    <div class="text-xs uppercase tracking-[0.24em] text-cyan-300/80">Cybermap Agetic</div>
                    <h2 class="mt-2 text-xl font-semibold tracking-tight">Centro de Ciberseguridad</h2>
                    <p class="mt-3 text-sm text-slate-400">Sistema de mapeo y respuesta para La Paz · Bolivia</p>
                </div>

                <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-4">
                    <div class="text-xs font-semibold uppercase text-slate-400 tracking-[0.16em]">Navegación</div>
                    <div class="mt-4 space-y-3">
                        <a href="{{ route('soc') }}" class="block rounded-2xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-3 text-sm text-cyan-100 hover:border-cyan-300/30 hover:bg-cyan-400/10 transition">Dashboard SOC</a>
                        <a href="{{ route('admin.section', ['section' => 'vista-ejecutiva']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Vista ejecutiva</a>
                        <a href="{{ route('admin.section', ['section' => 'centro-de-alertas']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Centro de alertas</a>
                        <a href="{{ route('admin.section', ['section' => 'notificaciones']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Notificaciones</a>
                        <a href="{{ route('admin.section', ['section' => 'matriz-de-riesgo']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Matriz de riesgo</a>
                        <a href="{{ route('admin.section', ['section' => 'mapa-de-amenazas']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Mapa de amenazas</a>
                        <a href="{{ route('admin.section', ['section' => 'activos-criticos']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Activos críticos</a>
                        <a href="{{ route('admin.section', ['section' => 'detalle-de-activo']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Detalle de activo</a>
                        <a href="{{ route('users.index') }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Usuarios SOC</a>
                        <a href="{{ route('intel') }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Inteligencia</a>
                        <a href="{{ route('admin.section', ['section' => 'vulnerabilidades']) }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200 hover:border-cyan-400/20 hover:bg-white/10 transition">Vulnerabilidades</a>
                    </div>
                </div>
            </div>
        </aside>

        <section class="space-y-6">
            <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-6 shadow-[0_0_0_1px_rgba(255,255,255,0.03)] overflow-hidden relative">
                <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 h-44 w-44 rounded-full bg-fuchsia-500/10 blur-3xl"></div>
                <div class="absolute inset-0 opacity-[0.08] bg-grid"></div>

                <div class="relative">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                        <div class="max-w-2xl">
                            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-slate-300">
                                <span class="h-2 w-2 rounded-full bg-cyan-400 shadow-[0_0_0_4px_rgba(34,211,238,0.2)]"></span>
                                Agetic · Entorno demo
                            </div>
                            <h1 class="mt-5 text-3xl font-semibold tracking-tight">Vista de Administrador de Plataforma</h1>
                            <p class="mt-3 text-sm text-slate-400 max-w-prose">Gobierno del sistema, usuarios, políticas e integraciones.</p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs text-cyan-200">Turno SOC: Activo</span>
                            <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs text-emerald-200">Monitoreo activo</span>
                            <span class="rounded-full border border-slate-500/20 bg-slate-700/60 px-3 py-1 text-xs text-slate-300">Sin conexión a backend</span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-200 hover:bg-white/10 transition">Cerrar sesión</button>
                        </form>
                        <a href="{{ route('admin.export') }}" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400 transition">Exportar</a>
                    </div>
                </div>
            </div>

            <div class="grid xl:grid-cols-[1.2fr_0.8fr] gap-6">
                <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-[0_0_0_1px_rgba(255,255,255,0.03)] overflow-hidden relative">
                    <div class="absolute -top-16 -right-16 h-40 w-40 rounded-full bg-fuchsia-500/10 blur-3xl"></div>
                    <div class="absolute inset-0 opacity-[0.06] bg-grid"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold">Resumen del rol</div>
                                <p class="mt-2 text-sm text-slate-400 max-w-prose">Vista especializada para demostración, enfocada en responsabilidades del perfil.</p>
                            </div>
                            <span class="rounded-full bg-slate-900/60 px-3 py-1 text-xs uppercase tracking-[0.24em] text-slate-300">Mockup funcional</span>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4 text-sm">
                                <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Perfil</div>
                                <div class="mt-2 text-lg font-semibold text-slate-100">Administración</div>
                                <div class="mt-3 text-xs text-slate-400">Acceso completo a gobernanza, usuarios y reglas de seguridad.</div>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-4 text-sm">
                                <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Permisos</div>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] text-slate-300">Sin backend</span>
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] text-slate-300">Permisos simulados</span>
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] text-slate-300">Acceso de demo</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-[0_0_0_1px_rgba(255,255,255,0.03)]">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-semibold">Acciones rápidas</div>
                            <p class="mt-2 text-sm text-slate-400">Tareas frecuentes del administrador.</p>
                        </div>
                        <div class="text-xs text-slate-500">Demo</div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <a href="{{ route('dashboard') }}" class="block rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-left text-sm text-slate-200 hover:bg-white/5 transition">Abrir tablero principal</a>
                        <a href="{{ route('soc') }}" class="block rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-left text-sm text-slate-200 hover:bg-white/5 transition">Revisar alertas prioritarias</a>
                        <a href="{{ route('admin.export.turno') }}" class="block rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-left text-sm text-slate-200 hover:bg-white/5 transition">Exportar reporte del turno</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>

