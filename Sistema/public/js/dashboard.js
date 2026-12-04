(() => {
  const dataElement = document.getElementById('dashboard-data');
  if (!dataElement) return;

  const data = JSON.parse(dataElement.textContent);
  const currency = document.querySelector('.dashboard-currency')?.dataset.currency || 'S/';
  const statusMessage = 'No se pudieron cargar los gráficos. Recarga la página para intentarlo nuevamente.';

  if (!window.Chart) {
    document.querySelectorAll('.dashboard-chart').forEach((container) => {
      const status = document.createElement('p');
      status.className = 'dashboard-chart-status';
      status.textContent = statusMessage;
      container.append(status);
    });
    return;
  }

  const colors = ['#d2141b', '#198754', '#f0a800', '#3d6c9e', '#8054a1', '#dc7b36', '#4b9b9b'];
  const money = (value) => `${currency} ${Number(value).toFixed(2)}`;
  const sharedOptions = {
    responsive: true,
    maintainAspectRatio: false,
    animation: false,
    plugins: {
      legend: { labels: { usePointStyle: true, padding: 18 } },
    },
  };

  const charts = [];
  charts.push(new Chart(document.getElementById('sales-by-day-chart'), {
    type: 'line',
    data: {
      labels: data.salesByDay.map((day) => day.label),
      datasets: [{
        label: 'Ventas',
        data: data.salesByDay.map((day) => day.total),
        borderColor: '#d2141b',
        backgroundColor: 'rgba(210, 20, 27, 0.12)',
        pointBackgroundColor: '#d2141b',
        pointRadius: 4,
        pointHoverRadius: 6,
        fill: true,
        tension: 0.35,
      }],
    },
    options: {
      ...sharedOptions,
      plugins: {
        ...sharedOptions.plugins,
        legend: { display: false },
        tooltip: { callbacks: { label: (context) => ` ${money(context.parsed.y)}` } },
      },
      scales: {
        y: { beginAtZero: true, ticks: { callback: (value) => `${currency} ${value}` } },
        x: { grid: { display: false } },
      },
    },
  }));

  const categoryCanvas = document.getElementById('category-sales-chart');
  if (data.categorySales.length) {
    charts.push(new Chart(categoryCanvas, {
      type: 'doughnut',
      data: {
        labels: data.categorySales.map((category) => category.nombre),
        datasets: [{
          data: data.categorySales.map((category) => category.total),
          backgroundColor: colors,
          borderColor: '#fff',
          borderWidth: 3,
          hoverOffset: 6,
        }],
      },
      options: {
        ...sharedOptions,
        cutout: '62%',
        plugins: {
          ...sharedOptions.plugins,
          tooltip: { callbacks: { label: (context) => ` ${context.label}: ${money(context.parsed)}` } },
        },
      },
    }));
  } else {
    categoryCanvas.insertAdjacentHTML('afterend', '<p class="dashboard-chart-status">Aún no hay ventas confirmadas este mes.</p>');
    categoryCanvas.hidden = true;
  }

  const productChart = new Chart(document.getElementById('top-products-chart'), {
    type: 'bar',
    data: { labels: [], datasets: [] },
    options: {
      ...sharedOptions,
      indexAxis: 'y',
      plugins: { ...sharedOptions.plugins, legend: { display: false } },
      scales: {
        x: { beginAtZero: true, ticks: { precision: 0 } },
        y: { grid: { display: false } },
      },
    },
  });
  charts.push(productChart);

  const periodLabels = {
    diario: 'Ventas de hoy',
    quincenal: 'Últimos 15 días',
    mensual: 'Mes actual',
  };

  function showPeriod(period) {
    const products = data.productSales[period];
    productChart.data.labels = products.length
      ? products.map((product) => product.nombre)
      : ['Sin ventas confirmadas'];
    productChart.data.datasets = [{
      label: 'Unidades vendidas',
      data: products.length ? products.map((product) => product.unidades) : [0],
      backgroundColor: products.map((_, index) => colors[index % colors.length]),
      borderRadius: 6,
      maxBarThickness: 30,
    }];
    productChart.update();
    document.getElementById('sales-period-caption').textContent = periodLabels[period];
    document.querySelectorAll('[data-ranking-period]').forEach((panel) => {
      panel.classList.toggle('active', panel.dataset.rankingPeriod === period);
    });
    document.querySelectorAll('[data-sales-period]').forEach((button) => {
      const selected = button.dataset.salesPeriod === period;
      button.classList.toggle('active', selected);
      button.setAttribute('aria-pressed', String(selected));
    });
  }

  document.querySelectorAll('[data-sales-period]').forEach((button) => {
    button.addEventListener('click', () => showPeriod(button.dataset.salesPeriod));
  });
  showPeriod('diario');

  window.addEventListener('beforeprint', () => charts.forEach((chart) => chart.resize()));
})();
