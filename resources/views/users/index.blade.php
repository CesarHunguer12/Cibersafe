<x-layouts.app :title="'Cibersafe · Gestión de Usuarios'">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <a href="{{ route('admin') }}" class="text-xs text-cyan-400 hover:text-cyan-300 transition">← Volver a Administración</a>
                <h1 class="mt-1 text-2xl font-semibold tracking-tight">Gestión de Usuarios</h1>
                <p class="mt-2 text-sm text-slate-400 max-w-prose">
                    Administra cuentas de acceso, roles y privilegios en la plataforma.
                </p>
            </div>
            <div>
                <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-cyan-500/20 px-4 py-2.5 text-sm font-medium text-cyan-300 hover:bg-cyan-500/30 ring-1 ring-inset ring-cyan-500/30 transition">
                    + Nuevo Usuario
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif
        
        @if($errors->has('error'))
            <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                {{ $errors->first('error') }}
            </div>
        @endif

        <div class="rounded-3xl border border-white/10 bg-white/[0.04] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="border-b border-white/10 bg-white/[0.02] text-xs font-semibold text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Usuario</th>
                            <th class="px-6 py-4">Rol</th>
                            <th class="px-6 py-4">Fecha de Creado</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($users as $user)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-200">{{ $user->name }}</div>
                                <div class="text-xs text-slate-500">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $roleColor = match($user->role->value) {
                                        'super_admin' => 'text-fuchsia-400 ring-fuchsia-400/30 bg-fuchsia-400/10',
                                        'admin' => 'text-emerald-400 ring-emerald-400/30 bg-emerald-400/10',
                                        'analyst' => 'text-cyan-400 ring-cyan-400/30 bg-cyan-400/10',
                                        'operator' => 'text-amber-400 ring-amber-400/30 bg-amber-400/10',
                                        default => 'text-slate-400 ring-slate-400/30 bg-slate-400/10',
                                    };
                                @endphp
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $roleColor }}">
                                    {{ $user->role->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-400">
                                {{ $user->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('users.edit', $user) }}" class="text-slate-400 hover:text-cyan-400 transition" title="Editar">
                                        Editar
                                    </a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este registro?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-400 transition" title="Eliminar">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                No hay usuarios registrados aún.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="border-t border-white/10 px-6 py-4 bg-black/10">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
