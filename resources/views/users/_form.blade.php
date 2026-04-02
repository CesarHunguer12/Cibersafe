<div class="space-y-4">
    <div>
        <x-label for="name" value="Nombre" />
        <x-input id="name" class="block mt-1 w-full" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div>
        <x-label for="email" value="Email" />
        <x-input id="email" class="block mt-1 w-full" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required />
        <x-input-error :messages="$errors->get('email')" class="mt-1" />
    </div>

    <div>
        <x-label for="role" value="Rol" />
        <select id="role" name="role" class="mt-1 block w-full rounded-lg border border-white/10 bg-slate-900 px-3 py-2 text-sm text-slate-100 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400">
            @foreach($roles as $role)
                <option value="{{ $role->value }}" @if(old('role', $user->role?->value ?? $user->role ?? '') === $role->value) selected @endif>{{ $role->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('role')" class="mt-1" />
    </div>

    <div>
        <x-label for="password" value="Contraseña" />
        <x-input id="password" class="block mt-1 w-full" name="password" type="password" @if(!isset($user)) required @endif autocomplete="new-password" />
        <x-input-error :messages="$errors->get('password')" class="mt-1" />
    </div>

    <div>
        <x-label for="password_confirmation" value="Confirmar contraseña" />
        <x-input id="password_confirmation" class="block mt-1 w-full" name="password_confirmation" type="password" @if(!isset($user)) required @endif autocomplete="new-password" />
    </div>
</div>
