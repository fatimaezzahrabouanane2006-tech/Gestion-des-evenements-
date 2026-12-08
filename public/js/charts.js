function drawLine(id, labels, data) {
  const c = document.getElementById(id), x = c.getContext('2d'), w = c.width = c.clientWidth, h = c.height = 220, p = 28, m = Math.max(1, ...data);
  const px = i => p + (data.length > 1 ? i * (w - p - 14) / (data.length - 1) : (w - p - 14) / 2), py = v => h - p - (v / m) * (h - p - 16);
  x.strokeStyle = '#e4dfd4'; x.beginPath(); x.moveTo(p, h - p); x.lineTo(w - 8, h - p); x.stroke();
  x.strokeStyle = '#7B1E3A'; x.lineWidth = 2.5; x.beginPath();
  data.forEach((v, i) => i ? x.lineTo(px(i), py(v)) : x.moveTo(px(i), py(v))); x.stroke();
  x.fillStyle = '#C9A27E'; data.forEach((v, i) => { x.beginPath(); x.arc(px(i), py(v), 4, 0, 7); x.fill(); });
  x.fillStyle = '#6b6880'; x.font = '11px sans-serif'; x.fillText(m, 2, py(m) + 4); x.fillText('0', 10, h - p + 4);
  if (labels.length) { x.fillText(labels[0], p, h - 8); x.fillText(labels[labels.length - 1], w - 72, h - 8); }
}
function drawDonut(id, labels, data) {
  const c = document.getElementById(id), x = c.getContext('2d'), w = c.width = c.clientWidth, h = c.height = 220, r = 90, cx = r + 14, cy = h / 2;
  const colors = ['#4A1020', '#7B1E3A', '#C9A27E', '#A8506A', '#E3C9A8', '#8C5A3C', '#D9B8C0', '#B07A4F'], t = data.reduce((a, b) => a + b, 0);
  if (!t) { x.fillStyle = '#6b6880'; x.fillText('Aucune donnée', 20, cy); return; }
  let a = -Math.PI / 2;
  data.forEach((v, i) => { const e = a + v / t * 2 * Math.PI; x.fillStyle = colors[i % 8]; x.beginPath(); x.moveTo(cx, cy); x.arc(cx, cy, r, a, e); x.fill(); a = e; });
  x.fillStyle = '#fff'; x.beginPath(); x.arc(cx, cy, r * .55, 0, 7); x.fill();
  x.font = '12px sans-serif'; labels.forEach((l, i) => { x.fillStyle = colors[i % 8]; x.fillRect(cx + r + 24, 24 + i * 22, 12, 12); x.fillStyle = '#1d1b33'; x.fillText(l + ' (' + data[i] + ')', cx + r + 44, 34 + i * 22); });
}
