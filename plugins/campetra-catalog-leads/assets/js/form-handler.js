document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('campetra-lead-form');
  const feedback = document.getElementById('campetra-form-feedback');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    feedback.textContent = 'A enviar pedido...';
    feedback.style.color = '#334e68';

    const formData = new FormData(form);
    formData.append('action', 'campetra_submit_lead');
    formData.append('nonce', CampetraAjax.nonce);

    try {
      const response = await fetch(CampetraAjax.ajaxUrl, {
        method: 'POST',
        body: formData,
      });
      const result = await response.json();

      if (result.success) {
        feedback.textContent = result.data.message;
        feedback.style.color = '#1b4332';
        form.reset();
      } else {
        feedback.textContent = result.data?.message || 'Erro ao submeter formulário.';
        feedback.style.color = '#b91c1c';
      }
    } catch (err) {
      feedback.textContent = 'Falha de ligação ao servidor.';
      feedback.style.color = '#b91c1c';
    }
  });
});
