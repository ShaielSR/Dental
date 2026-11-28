<section>
    <h1>Pacientes</h1>

    @if (session('status'))
        <div class="flash ok" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="flash bad" role="alert">{{ session('error') }}</div>
    @endif

    <form wire:submit="save" class="card" aria-labelledby="form-title" novalidate>
        <h2 id="form-title">Registrar paciente</h2>
        <div class="grid">
            <div>
                <label for="name">Nombre</label>
                <input id="name" type="text" wire:model="name" autocomplete="name">
                @error('name') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" wire:model="email" autocomplete="email">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone">Teléfono (opcional)</label>
                <input id="phone" type="tel" wire:model="phone" autocomplete="tel">
                @error('phone') <p class="error">{{ $message }}</p> @enderror
            </div>
        </div>
        <p><button type="submit">Guardar paciente</button></p>
    </form>

    <div class="card">
        <label for="search">Buscar por nombre</label>
        <input id="search" type="search" wire:model.live.debounce.300ms="search">

        <div class="table-wrap">
            <table>
                <caption class="sr-only" style="position:absolute;left:-9999px">Lista de pacientes</caption>
                <thead>
                    <tr><th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Teléfono</th><th scope="col">Acciones</th></tr>
                </thead>
                <tbody>
                @forelse ($patients as $patient)
                    <tr wire:key="patient-{{ $patient->id }}">
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->email }}</td>
                        <td>{{ $patient->phone ?? '—' }}</td>
                        <td>
                            <button type="button" class="danger" wire:click="delete({{ $patient->id }})"
                                    wire:confirm="¿Eliminar a este paciente?" aria-label="Eliminar a {{ $patient->name }}">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No hay pacientes registrados.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
