function atualizarContagem() {
  const diff = new Date('2026-05-03T22:00:00').getTime() - Date.now();

  const pad = n => String(Math.max(0, n)).padStart(2, '0');

  if (diff <= 0) {
    ['cd-dias','cd-horas','cd-minutos','cd-segundos']
      .forEach(id => document.getElementById(id).textContent = '00');
    return;
  }

  document.getElementById('cd-dias').textContent     = pad(Math.floor(diff / 86400000));
  document.getElementById('cd-horas').textContent    = pad(Math.floor((diff % 86400000) / 3600000));
  document.getElementById('cd-minutos').textContent  = pad(Math.floor((diff % 3600000) / 60000));
  document.getElementById('cd-segundos').textContent = pad(Math.floor((diff % 60000) / 1000));
}

// correr automaticamente
atualizarContagem();
setInterval(atualizarContagem, 1000);