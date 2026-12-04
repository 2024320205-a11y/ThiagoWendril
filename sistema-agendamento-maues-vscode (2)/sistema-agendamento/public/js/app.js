document.addEventListener('submit', e => { const form=e.target; if(form.matches('[data-confirm]') && !confirm(form.dataset.confirm)) e.preventDefault(); });

document.querySelectorAll('.edit-space').forEach(button => {
  button.addEventListener('click', () => {
    const data = JSON.parse(button.dataset.space);
    const form = document.querySelector('form[action="/admin/espacos/salvar"]');
    if (!form) return;
    Object.entries(data).forEach(([key, value]) => {
      const field = form.elements.namedItem(key);
      if (!field) return;
      if (key === 'ativo') field.checked = Number(value) === 1;
      else field.value = value ?? '';
    });
    form.scrollIntoView({behavior:'smooth', block:'center'});
  });
});

const dateInput = document.querySelector('#booking-date');
if (dateInput) {
  const output = document.querySelector('#availability-result');
  dateInput.addEventListener('change', async () => {
    if (!dateInput.value) return;
    output.textContent = 'Consultando disponibilidade…';
    try {
      const response = await fetch(`/api/disponibilidade?espaco=${encodeURIComponent(dateInput.dataset.space)}&data=${encodeURIComponent(dateInput.value)}`);
      if (!response.ok) throw new Error('Falha na consulta');
      const data = await response.json();
      const busy = data.reservas.map(item => `${item.hora_inicio.slice(0,5)}–${item.hora_fim.slice(0,5)} (${item.status})`);
      const blocked = data.bloqueios.map(item => `${item.hora_inicio ? item.hora_inicio.slice(0,5) : 'dia todo'}–${item.hora_fim ? item.hora_fim.slice(0,5) : 'dia todo'} (${item.motivo})`);
      const items = [...busy, ...blocked];
      output.textContent = items.length ? `Períodos ocupados/bloqueados: ${items.join('; ')}. A confirmação final ocorre ao enviar a solicitação.` : 'Nenhuma reserva ou bloqueio registrado para esta data. A confirmação final ocorre ao enviar a solicitação.';
    } catch (error) { output.textContent = 'Não foi possível consultar os horários agora.'; }
  });
}
