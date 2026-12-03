// JS de reservas: cancelar con confirmación y ayudas para reservar.php.
// Se carga con $extraJs = 'assets/js/reservas.js' (footer.php). Todo está protegido: si un elemento no existe, no hace nada.
(() => {
  const $ = s => document.querySelector(s);

  // mis_reservas.php: pedir confirmación antes de cancelar una cita
  document.querySelectorAll('form[data-confirmar-cancelar]').forEach(f =>
    f.addEventListener('submit', e => {
      if (!confirm('¿Seguro que quieres cancelar esta reserva?')) e.preventDefault();
    }));

  // admin.php: confirmar cuando se cambia una reserva a "cancelada"
  document.querySelectorAll('.form-estado').forEach(f =>
    f.addEventListener('submit', e => {
      if (f.elements.estado.value === 'cancelada' && !confirm('¿Marcar esta reserva como cancelada?')) e.preventDefault();
    }));

  // reservar.php (opcional, si usa estos ids): fecha mínima hoy, horario del estudio y total estimado
  const fecha = $('#fecha');
  if (fecha) fecha.min = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  const hora = $('#hora');
  if (hora) { hora.min = '10:00'; hora.max = '19:00'; }
  const serv = $('#servicio'), total = $('#total');
  if (serv && total) {
    const calc = () => {
      const p = serv.selectedOptions[0]?.dataset.precio;
      total.textContent = p ? 'Total estimado: $' + Number(p).toLocaleString('es-MX') + ' MXN' : '';
    };
    serv.addEventListener('change', calc); calc();
  }
})();
