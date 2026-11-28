<section>
    <h1>Agenda de citas</h1>

    @if (session('status'))
        <div class="flash ok" role="status">{{ session('status') }}</div>
    @endif

    <form wire:submit="save" class="card" aria-labelledby="form-title" novalidate>
        <h2 id="form-title">Agendar cita</h2>
        <div class="grid">
            <div>
                <label for="patient_id">Paciente</label>
                <select id="patient_id" wire:model="patient_id">
                    <option value="">Selecciona…</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                    @endforeach
                </select>
                @error('patient_id') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="dentist_id">Odontólogo</label>
                <select id="dentist_id" wire:model="dentist_id">
                    <option value="">Selecciona…</option>
                    @foreach ($dentists as $dentist)
                        <option value="{{ $dentist->id }}">{{ $dentist->name }}</option>
                    @endforeach
                </select>
                @error('dentist_id') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date">Fecha</label>
                <input id="date" type="date" wire:model="date">
                @error('date') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="time">Hora</label>
                <input id="time" type="time" wire:model="time">
                @error('time') <p class="error" role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="duration">Duración</label>
                <select id="duration" wire:model="duration">
                    <option value="30">30 minutos</option>
                    <option value="45">45 minutos</option>
                    <option value="60">60 minutos</option>
                </select>
            </div>
            <div>
                <label for="reason">Motivo (opcional)</label>
                <input id="reason" type="text" wire:model="reason">
            </div>
        </div>
        <p><button type="submit">Agendar cita</button></p>
    </form>

    <div class="card">
        <h2>Citas del día</h2>
        <div class="grid">
            <div>
                <label for="filterDate">Fecha</label>
                <input id="filterDate" type="date" wire:model.live="filterDate">
            </div>
            <div>
                <label for="filterDentist">Odontólogo</label>
                <select id="filterDentist" wire:model.live="filterDentist">
                    <option value="">Todos</option>
                    @foreach ($dentists as $dentist)
                        <option value="{{ $dentist->id }}">{{ $dentist->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Horario</th><th scope="col">Paciente</th><th scope="col">Odontólogo</th>
                        <th scope="col">Estado</th><th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($appointments as $appointment)
                    <tr wire:key="appointment-{{ $appointment->id }}">
                        <td>{{ $appointment->starts_at->format('H:i') }} – {{ $appointment->ends_at->format('H:i') }}</td>
                        <td>{{ $appointment->patient->name }}</td>
                        <td>{{ $appointment->dentist->name }}</td>
                        <td>{{ ucfirst($appointment->status) }}</td>
                        <td>
                            @if ($appointment->status === 'programada')
                                <button type="button" class="danger" wire:click="cancel({{ $appointment->id }})"
                                        aria-label="Cancelar cita de {{ $appointment->patient->name }}">Cancelar</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay citas para este filtro.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
