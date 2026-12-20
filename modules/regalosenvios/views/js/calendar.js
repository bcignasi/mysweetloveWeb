document.addEventListener('change', (event) => {
  const carrier = event.target;
  if (!(carrier instanceof HTMLInputElement) || !carrier.name.startsWith('delivery_option[') || !carrier.checked) {
    return;
  }

  const selectedCarrierIds = carrier.value.split(',');
  document.querySelectorAll('.regalos-calendar').forEach((calendar) => {
    if (!selectedCarrierIds.includes(calendar.dataset.regalosCarrierId)) {
      // El tema oculta el contenido del otro transportista, pero no borra sus radios.
      calendar.querySelectorAll('input[name="regalos_delivery_date"]:checked').forEach((date) => {
        date.checked = false;
      });
    }
  });
}, true);
