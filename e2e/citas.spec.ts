import { test, expect } from '@playwright/test';

// Requiere la base sembrada: php artisan migrate:fresh --seed (odontólogos "Dra. Ana Martínez" y "Dr. Luis Hernández").

function siguienteDiaHabil(diasMinimos = 2): string {
  const d = new Date();
  d.setDate(d.getDate() + diasMinimos);
  while (d.getDay() === 0 || d.getDay() === 6) d.setDate(d.getDate() + 1);
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const dd = String(d.getDate()).padStart(2, '0');
  return `${d.getFullYear()}-${mm}-${dd}`;
}

async function registrarPaciente(page, nombre: string, correo: string) {
  await page.goto('/pacientes');
  await page.locator('#name').fill(nombre);
  await page.locator('#email').fill(correo);
  await page.getByRole('button', { name: 'Guardar paciente' }).click();
  await expect(page.getByRole('status')).toContainText('Paciente registrado correctamente.');
}

async function agendar(page, paciente: string, dentista: string, fecha: string, hora: string) {
  await page.goto('/citas');
  await page.locator('#patient_id').selectOption({ label: paciente });
  await page.locator('#dentist_id').selectOption({ label: dentista });
  await page.locator('#date').fill(fecha);
  await page.locator('#time').fill(hora);
  await page.getByRole('button', { name: 'Agendar cita' }).click();
}

test.describe.configure({ mode: 'serial' });

const id = Date.now();
const pacienteA = `Paciente A ${id}`;
const pacienteB = `Paciente B ${id}`;
const dentista = 'Dra. Ana Martínez';
const fecha = siguienteDiaHabil();

test('registra pacientes y agenda una cita', async ({ page }) => {
  await registrarPaciente(page, pacienteA, `a${id}@example.com`);
  await registrarPaciente(page, pacienteB, `b${id}@example.com`);

  await agendar(page, pacienteA, dentista, fecha, '10:00');

  await expect(page.getByRole('status')).toContainText('Cita agendada correctamente.');
  await expect(page.getByRole('row', { name: new RegExp(pacienteA) })).toBeVisible();
});

test('rechaza una cita que se empalma con otra del mismo odontólogo', async ({ page }) => {
  await agendar(page, pacienteB, dentista, fecha, '10:15');

  await expect(page.getByRole('alert')).toContainText('se empalma');
  await expect(page.getByRole('row', { name: new RegExp(pacienteB) })).toHaveCount(0);
});

test('rechaza una cita fuera del horario de atención', async ({ page }) => {
  await agendar(page, pacienteB, dentista, fecha, '07:00');

  await expect(page.getByRole('alert')).toContainText('horario de atención');
});

test('valida campos obligatorios', async ({ page }) => {
  await page.goto('/citas');
  await page.getByRole('button', { name: 'Agendar cita' }).click();

  await expect(page.getByText('Selecciona un paciente.')).toBeVisible();
  await expect(page.getByText('Selecciona un odontólogo.')).toBeVisible();
});

test('cancela una cita y libera el horario', async ({ page }) => {
  await page.goto('/citas');
  await page.locator('#filterDate').fill(fecha);
  await page.getByRole('button', { name: `Cancelar cita de ${pacienteA}` }).click();
  await expect(page.getByRole('status')).toContainText('Cita cancelada.');

  await agendar(page, pacienteB, dentista, fecha, '10:00');
  await expect(page.getByRole('status')).toContainText('Cita agendada correctamente.');
});
