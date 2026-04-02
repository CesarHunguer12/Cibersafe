<x-layouts.app :title="'Cibersafe · Nuevo Usuario'">
    <div class="flex flex-col gap-6 max-w-3xl">
        <div>
            <a href="{{ route('users.index') }}" class="text-xs text-cyan-400 hover:text-cyan-300 transition">← Volver a Usuarios</a>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Nuevo Usuario</h1>
            <p class="mt-2 text-sm text-slate-400">Registra una nueva cuenta en el sistema SOC.</p>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-300">Nombre Completo</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="mt-2 block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white focus:border-cyan-400/30 focus:ring-2 focus:ring-cyan-400/40 focus:outline-none transition">
                    @error('name') <span class="mt-1 text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300">Correo Electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="mt-2 block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white focus:border-cyan-400/30 focus:ring-2 focus:ring-cyan-400/40 focus:outline-none transition">
                    @error('email') <span class="mt-1 text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-slate-300">Nivel de Acceso (Rol)</label>
                    <select name="role" id="role" required
                        class="mt-2 block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white focus:border-cyan-400/30 focus:ring-2 focus:ring-cyan-400/40 focus:outline-none transition [&>option]:bg-slate-900">
                        <option value="" disabled selected>Selecciona un rol...</option>
                        @foreach($roles as $roleEnum)
                            <option value="{{ $roleEnum->value }}" {{ old('role') == $roleEnum->value ? 'selected' : '' }}>
                                {{ $roleEnum->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('role') <span class="mt-1 text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="password" class="block text-sm font-medium text-slate-300">Contraseña Temporal</label>
                    <input type="text" name="password" id="password" required
                        class="mt-2 block w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-sm text-white focus:border-cyan-400/30 focus:ring-2 focus:ring-cyan-400/40 focus:outline-none transition">
                    <p class="mt-2 text-xs text-slate-500">El usuario podrá cambiarla posteriormente.</p>
                    @error('password') <span class="mt-1 text-xs text-rose-400">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-4">
                <a href="{{ route('users.index') }}" class="text-sm text-slate-400 hover:text-white transition">Cancelar</a>
                <button type="submit" class="rounded-2xl bg-gradient-to-r from-cyan-400/90 to-fuchsia-500/90 px-6 py-2.5 text-sm font-semibold text-slate-950 shadow-[0_5px_15px_-5px_rgba(34,211,238,0.5)] hover:shadow-[0_8px_25px_-8px_rgba(217,70,239,0.5)] transition">
                    Crear Usuario
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
