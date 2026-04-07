<x-layouts.app :title="'Cibersafe · Administración · ' . $title">
    <div class="space-y-6">
        <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-8 shadow-[0_0_0_1px_rgba(255,255,255,0.03)] overflow-hidden relative">
            <div class="absolute -top-20 -right-20 h-44 w-44 rounded-full bg-cyan-400/10 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 h-44 w-44 rounded-full bg-fuchsia-500/10 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.08] bg-grid"></div>
            <div class="relative">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-slate-300">
                            <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_0_4px_rgba(16,185,129,0.15)]"></span>
                            Administración
                        </div>
                        <h1 class="mt-5 text-3xl font-semibold tracking-tight">{{ $title }}</h1>
                        <p class="mt-3 text-sm text-slate-400 max-w-prose">{{ $description }}</p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin') }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-200 hover:bg-white/10 transition">Volver al panel</a>
                        <a href="{{ route('users.index') }}" class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm text-cyan-100 hover:bg-cyan-400/20 transition">Usuarios</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-[1.5fr_0.9fr] gap-6">
            <div class="space-y-6">
                @if (! empty($cards))
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($cards as $card)
                            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-5">
                                <div class="text-xs uppercase tracking-[0.24em] text-slate-500">{{ $card['label'] }}</div>
                                <div class="mt-3 text-3xl font-semibold text-slate-100">{{ $card['value'] }}</div>
                                <div class="mt-2 text-xs text-slate-400">{{ $card['detail'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (! empty($table))
                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5 overflow-x-auto">
                        <div class="text-sm font-semibold">Resumen</div>
                        <div class="mt-4 min-w-[420px]">
                            <table class="w-full text-left text-sm text-slate-300">
                                <thead class="text-xs uppercase tracking-[0.24em] text-slate-500 border-b border-white/10">
                                    <tr>
                                        @foreach ($table['headers'] as $header)
                                            <th class="px-3 py-3">{{ $header }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @foreach ($table['rows'] as $row)
                                        <tr>
                                            @foreach ($row as $cell)
                                                <td class="px-3 py-3 text-slate-200">{{ $cell }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if (! empty($list))
                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <div class="text-sm font-semibold">Detalles</div>
                        <div class="mt-4 space-y-3">
                            @foreach ($list as $item)
                                <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <div class="text-sm text-slate-100">{{ $item['message'] }}</div>
                                    <div class="mt-2 text-xs text-slate-500">{{ $item['time'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($details))
                    <div class="rounded-3xl border border-white/10 bg-white/[0.03] p-5">
                        <div class="text-sm font-semibold">Ficha del activo</div>
                        <div class="mt-4 space-y-3">
                            @foreach ($details as $detail)
                                <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-black/20 p-4">
                                    <span class="text-slate-400">{{ $detail['label'] }}</span>
                                    <span class="font-medium text-slate-100">{{ $detail['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-[0_0_0_1px_rgba(255,255,255,0.03)]">
                <div class="text-sm font-semibold">Acciones rápidas</div>
                <div class="mt-5 space-y-3">
                    <a href="{{ route('admin') }}" class="block rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200 hover:bg-white/5 transition">Volver al panel</a>
                    <a href="{{ route('users.index') }}" class="block rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200 hover:bg-white/5 transition">Ir a usuarios</a>
                    <a href="{{ route('admin.export') }}" class="block rounded-2xl border border-cyan-400/20 bg-cyan-400/10 px-4 py-3 text-sm text-cyan-100 hover:bg-cyan-400/20 transition">Exportar usuarios</a>
                    <a href="{{ route('admin.export.turno') }}" class="block rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-slate-200 hover:bg-white/5 transition">Exportar reporte turno</a>
                </div>

                @if (! empty($table) && count($table['rows']) > 0)
                    <div class="mt-6 text-xs text-slate-400">
                        Mostrando {{ count($table['rows']) }} elementos en la vista.
                    </div>
                @elseif (! empty($list))
                    <div class="mt-6 text-xs text-slate-400">
                        {{ count($list) }} elementos recientes listados.
                    </div>
                @else
                    <div class="mt-6 text-xs text-slate-400">Contenido estático para esta sección.</div>
                @endif
            </aside>
        </div>
    </div>
</x-layouts.app>
