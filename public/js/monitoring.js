const labels = window.chartLabels || [];
  const data   = window.chartData || [];
  const catLabels = window.catLabels || [];
  const catData   = window.catData || [];

  const ctxHarian = document.getElementById('chartHarian').getContext('2d');
  
  // Custom Area Gradient
  const areaGradient = ctxHarian.createLinearGradient(0, 0, 0, 400);
  areaGradient.addColorStop(0, 'rgba(59, 130, 246, 0.45)');
  areaGradient.addColorStop(0.5, 'rgba(129, 140, 248, 0.1)');
  areaGradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');

  // Custom Line Gradient
  const lineGradient = ctxHarian.createLinearGradient(0, 0, 800, 0);
  lineGradient.addColorStop(0, '#3b82f6');
  lineGradient.addColorStop(0.5, '#22d3ee');
  lineGradient.addColorStop(1, '#818cf8');

  new Chart(ctxHarian, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Chat Activity',
        data: data,
        fill: true,
        backgroundColor: areaGradient,
        borderColor: lineGradient,
        borderWidth: 4,
        pointBackgroundColor: '#fff',
        pointBorderColor: '#3b82f6',
        pointBorderWidth: 3,
        pointRadius: 5,
        pointHoverRadius: 8,
        pointHoverBorderWidth: 4,
        tension: 0.45
      }]
    },
    options: {
      maintainAspectRatio: false,
      interaction: { intersect: false, mode: 'index' },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(14, 22, 38, 0.95)',
          backdropFilter: 'blur(8px)',
          titleFont: { family: 'Syne', size: 14, weight: '700' },
          bodyFont: { family: 'JetBrains Mono', size: 12 },
          padding: 16,
          cornerRadius: 15,
          borderColor: 'rgba(99,160,255,0.2)',
          borderWidth: 1,
          displayColors: false,
          callbacks: {
            label: (ctx) => ` ⚡ ${ctx.raw} Conversations`
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { color: 'rgba(180,210,255,0.4)', font: { family: 'JetBrains Mono', size: 10 }, stepSize: 5, padding: 10 },
          grid: { color: 'rgba(99,160,255,0.04)', drawBorder: false }
        },
        x: {
          ticks: { color: 'rgba(180,210,255,0.4)', font: { family: 'JetBrains Mono', size: 10 }, padding: 10 },
          grid: { display: false }
        }
      }
    }
  });

  new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
      labels: catLabels,
      datasets: [{
        data: catData,
        backgroundColor: [
          '#3b82f6', '#22d3ee', '#818cf8', '#34d399', '#fbbf24', '#f87171'
        ],
        hoverBackgroundColor: [
          '#60a5fa', '#67e8f9', '#a5b4fc', '#6ee7b7', '#fcd34d', '#fca5a5'
        ],
        borderWidth: 0,
        borderRadius: 5,
        spacing: 5
      }]
    },
    options: {
      maintainAspectRatio: false,
      cutout: '82%',
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: 'rgba(180,210,255,0.6)',
            font: { family: 'JetBrains Mono', size: 9 },
            padding: 20,
            usePointStyle: true,
            pointStyle: 'rectRounded'
          }
        }
      },
      animation: {
        animateRotate: true,
        animateScale: true,
        duration: 2000,
        easing: 'easeOutQuart'
      }
    }
  });

  // Modal Script
  function openModal(btn) {
    const question = btn.getAttribute('data-question');
    const answer = btn.getAttribute('data-answer');
    
    document.getElementById('modalQuestion').textContent = question;
    document.getElementById('modalAnswer').textContent = answer;
    
    document.getElementById('chatModal').classList.add('active');
  }

  function closeModal(event) {
    if (event && event.target.id !== 'chatModal' && !event.target.classList.contains('modal-close')) return;
    document.getElementById('chatModal').classList.remove('active');
  }