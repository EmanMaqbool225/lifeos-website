/**
 * LifeOS — Smooth Biometric & Flow Rhythm Wave Canvas
 */
(function () {
  "use strict";

  const cnv = document.getElementById("dashFlowWaveCanvas");
  if (!cnv) return;

  const ctx = cnv.getContext("2d");
  const w = cnv.width;
  const h = cnv.height;

  const seriesA = [58, 72, 65, 88, 92, 81, 87];
  const seriesB = [42, 55, 60, 74, 68, 79, 84];
  const labels  = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];

  ctx.clearRect(0, 0, w, h);

  function drawCurve(data, strokeColor, fillColor) {
    const stepX = (w - 120) / (data.length - 1);
    const startX = 60;
    const baseY = h - 34;

    ctx.beginPath();
    data.forEach((val, idx) => {
      const x = startX + idx * stepX;
      const y = baseY - (val / 100) * (h - 65);
      if (idx === 0) ctx.moveTo(x, y);
      else ctx.lineTo(x, y);
    });
    ctx.strokeStyle = strokeColor;
    ctx.lineWidth = 2.6;
    ctx.stroke();

    ctx.lineTo(startX + (data.length - 1) * stepX, baseY);
    ctx.lineTo(startX, baseY);
    ctx.closePath();
    ctx.fillStyle = fillColor;
    ctx.fill();
  }

  drawCurve(seriesB, "#38bdf8", "rgba(56, 189, 248, 0.12)");
  drawCurve(seriesA, "#10b981", "rgba(16, 185, 129, 0.16)");

  const stepX = (w - 120) / (labels.length - 1);
  ctx.fillStyle = "#7f8fa0";
  ctx.font = "12px sans-serif";
  ctx.textAlign = "center";
  labels.forEach((lb, i) => {
    ctx.fillText(lb, 60 + i * stepX, h - 12);
  });
})();
