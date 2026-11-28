<section>
    <h1>Reportes</h1>

    <div class="grid">
        <div class="card"><h2>Pacientes</h2><p>{{ $patientsCount }}</p></div>
        <div class="card"><h2>Citas totales</h2><p>{{ $total }}</p></div>
        <div class="card"><h2>Tasa de cancelación</h2><p>{{ $cancellationRate }} %</p></div>
    </div>

    <div class="card">
        <h2>Citas por estado</h2>
        <table>
            <thead><tr><th scope="col">Estado</th><th scope="col">Total</th></tr></thead>
            <tbody>
            @forelse ($byStatus as $status => $count)
                <tr><td>{{ ucfirst($status) }}</td><td>{{ $count }}</td></tr>
            @empty
                <tr><td colspan="2">Sin datos.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Citas del mes por odontólogo</h2>
        <table>
            <thead><tr><th scope="col">Odontólogo</th><th scope="col">Citas (sin canceladas)</th></tr></thead>
            <tbody>
            @foreach ($perDentist as $dentist)
                <tr><td>{{ $dentist->name }}</td><td>{{ $dentist->month_total }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
