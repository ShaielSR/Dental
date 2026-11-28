<p>Hola {{ $appointment->patient->name }},</p>
<p>
    Te recordamos tu cita con {{ $appointment->dentist->name }}
    el {{ $appointment->starts_at->format('d/m/Y') }} a las {{ $appointment->starts_at->format('H:i') }}.
</p>
<p>Si no puedes asistir, por favor avísanos con anticipación.</p>
