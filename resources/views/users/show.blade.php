<x-layouts.app :title="'Cibersafe · Usuario'">
    <div class="mx-auto max-w-2xl space-y-6">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6">
            <h1 class="text-xl font-semibold">Detalle de usuario</h1>
            <div class="mt-4 space-y-2 text-slate-200">
                <div><strong>Nombre:</strong> {{ $user->name }}</div>
                <div><strong>Email:</strong> {{ $user->email }}</div>
                <div><strong>Rol:</strong> {{ $user->role?->label() ?? $user->role }}</div>
                <div><strong>Creado:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</div>
            </div>

            <div class="mt-6 flex gap-2">
                <a href="{{ route('users.edit', $user) }}" class="rounded-xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Editar</a>
                <a href="{{ route('users.index') }}" class="text-sm text-slate-300 hover:text-white">Volver a la lista</a>
            </div>
        </div>
    </div>
</x-layouts.app>
