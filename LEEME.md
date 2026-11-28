# Sistema de citas dental (Laravel 11/12 + Livewire 3)

## Instalación rápida
    bash setup.sh dental-citas

El script crea un proyecto Laravel limpio, instala Livewire, Pest y Playwright y copia este código encima.
Después crea la base `dental_citas` en MySQL y ejecuta `php artisan migrate --seed && php artisan serve`.

## Qué incluye
- `app/Services/AppointmentScheduler.php`: agenda sin empalmes (odontólogo y paciente), con transacción y bloqueo de fila.
- `app/Services/SchedulingRules.php`: reglas puras de horario (lun-vie, 09:00-18:00).
- `app/Livewire/*`: pacientes, agenda de citas y reportes.
- `app/Console/Commands/SendAppointmentReminders.php`: recordatorios por correo (programado cada hora).
- `tests/`: pruebas unitarias e integración con Pest. `e2e/`: pruebas Playwright.
- `.github/workflows/calidad.yml`: pruebas con cobertura mínima 70 %, SonarCloud con quality gate, E2E y Lighthouse.

## Comandos
- Pruebas + cobertura: `vendor/bin/pest --coverage --min=70`
- E2E: `npm run e2e`
- Recordatorios manuales: `php artisan citas:enviar-recordatorios` (con MAIL_MAILER=log los correos quedan en storage/logs)
- Programador (producción): `* * * * * php artisan schedule:run`

## SonarCloud
1. Crea el proyecto en sonarcloud.io, copia tu organización en `sonar-project.properties`.
2. Agrega el secreto `SONAR_TOKEN` en GitHub > Settings > Secrets.
