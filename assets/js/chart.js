// Fungsi grafik generik dipakai data-petani.php & data-panen.php
const CHART_COLORS = ['#2F5233', '#4A7C3F', '#6F4E37'];

function drawBarChart(canvas, items) {
  const ctx = canvas.getContext('2d');
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  if (!items || items.length === 0) {
    ctx.fillStyle = '#6B6256';
    ctx.font = '14px "Source Sans 3", sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('Belum ada data untuk ditampilkan.', canvas.width / 2, canvas.height / 2);
    return;
  }
  const sorted = [...items].sort((a, b) => b.value - a.value);
  const max = Math.max(...sorted.map(d => d.value)) * 1.2 || 1;
  const barW = 110, gap = 50, baseY = 180, top = 20;
  const totalW = sorted.length * (barW + gap);
  const startX = Math.max(40, (canvas.width - totalW) / 2 + 20);

  sorted.forEach((d, i) => {
    const x = startX + i * (barW + gap);
    const h = (d.value / max) * (baseY - top);
    ctx.fillStyle = CHART_COLORS[i % CHART_COLORS.length];
    ctx.fillRect(x, baseY - h, barW, h);
    ctx.fillStyle = '#2B2420';
    ctx.font = '13px "Source Sans 3", sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(String(d.value), x + barW / 2, baseY - h - 8);
    ctx.fillText(d.label, x + barW / 2, baseY + 18);
  });

  ctx.strokeStyle = '#D8CBB4';
  ctx.beginPath();
  ctx.moveTo(20, baseY);
  ctx.lineTo(canvas.width - 20, baseY);
  ctx.stroke();
}
