const palette = {
  navy: '#061d31',
  blue: '#2563eb',
  cyan: '#0ea5e9',
  yellow: '#facc15',
  amber: '#f59e0b',
  gray: '#cbd5e1',
  slate: '#64748b',
  green: '#22c55e',
  rose: '#f43f5e',
  purple: '#7c3aed'
};

const chartColors = [
  palette.navy,
  palette.yellow,
  palette.cyan,
  palette.green,
  palette.rose,
  palette.purple,
  palette.amber,
  palette.slate,
  palette.blue,
  palette.gray
];

Chart.defaults.font.family = "'Source Sans Pro', Arial, sans-serif";
Chart.defaults.color = '#334155';
Chart.defaults.plugins.legend.labels.usePointStyle = true;

function money(value) {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    maximumFractionDigits: 0
  }).format(value);
}

function getCanvas(id) {
  return document.getElementById(id);
}

function buildDataset(label, data, color, extraOptions = {}) {
  return {
    label,
    data,
    backgroundColor: color,
    borderColor: color,
    borderWidth: 2,
    ...extraOptions
  };
}

function createChart(id, config) {
  const canvas = getCanvas(id);
  if (!canvas) return;
  new Chart(canvas, config);
}

document.addEventListener('DOMContentLoaded', () => {
  createChart('categoryPieChart', {
    type: 'pie',
    data: {
      labels: chartData.categoryProducts.labels,
      datasets: [buildDataset('Products', chartData.categoryProducts.data, chartColors)]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });

  createChart('statusDonutChart', {
    type: 'doughnut',
    data: {
      labels: chartData.orderStatus.labels,
      datasets: [buildDataset('Orders', chartData.orderStatus.data, [palette.gray, palette.yellow, palette.cyan, palette.navy], {
        cutout: '58%'
      })]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });

  createChart('customerBarChart', {
    type: 'bar',
    data: {
      labels: chartData.topCustomers.labels,
      datasets: [buildDataset('Revenue', chartData.topCustomers.data, palette.navy)]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          callbacks: {
            label: context => money(context.parsed.x)
          }
        }
      },
      scales: {
        x: { beginAtZero: true, ticks: { callback: money } },
        y: { grid: { display: false } }
      }
    }
  });

  createChart('employeeColumnChart', {
    type: 'bar',
    data: {
      labels: chartData.employeeSales.labels,
      datasets: [buildDataset('Sales', chartData.employeeSales.data, palette.yellow)]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          callbacks: {
            label: context => money(context.parsed.y)
          }
        }
      },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, ticks: { callback: money } }
      }
    }
  });

  createChart('monthlyLineChart', {
    type: 'line',
    data: {
      labels: chartData.monthlySales.labels,
      datasets: [buildDataset('Revenue', chartData.monthlySales.revenue, palette.cyan, {
        backgroundColor: 'rgba(14, 165, 233, 0.12)',
        pointBackgroundColor: palette.cyan,
        tension: 0.25
      })]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          callbacks: {
            label: context => money(context.parsed.y)
          }
        }
      },
      scales: {
        y: { beginAtZero: true, ticks: { callback: money } }
      }
    }
  });

  createChart('monthlyMultiLineChart', {
    type: 'line',
    data: {
      labels: chartData.monthlySales.labels,
      datasets: [
        buildDataset('Revenue', chartData.monthlySales.revenue, palette.navy, {
          yAxisID: 'revenue',
          pointBackgroundColor: palette.navy,
          tension: 0.25
        }),
        buildDataset('Orders', chartData.monthlySales.orders, palette.yellow, {
          yAxisID: 'orders',
          pointBackgroundColor: palette.yellow,
          borderDash: [6, 4],
          tension: 0.25
        })
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      scales: {
        revenue: {
          type: 'linear',
          position: 'left',
          beginAtZero: true,
          ticks: { callback: money }
        },
        orders: {
          type: 'linear',
          position: 'right',
          beginAtZero: true,
          grid: { drawOnChartArea: false }
        }
      }
    }
  });

  createChart('inventoryAreaChart', {
    type: 'line',
    data: {
      labels: chartData.inventoryCategory.labels,
      datasets: [buildDataset('Purchased Quantity', chartData.inventoryCategory.data, palette.yellow, {
        fill: true,
        backgroundColor: 'rgba(250, 204, 21, 0.55)',
        pointBackgroundColor: palette.navy,
        tension: 0.32
      })]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  createChart('paymentStackedChart', {
    type: 'bar',
    data: {
      labels: chartData.paymentMethods.labels,
      datasets: chartData.paymentMethods.datasets.map((dataset, index) => ({
        ...dataset,
        backgroundColor: chartColors[index % chartColors.length],
        borderColor: chartColors[index % chartColors.length],
        borderWidth: 1
      }))
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        x: { stacked: true },
        y: { stacked: true, beginAtZero: true }
      }
    }
  });

  createChart('priceScatterChart', {
    type: 'scatter',
    data: {
      datasets: [buildDataset('Products', chartData.productPrices, palette.navy, {
        backgroundColor: palette.navy,
        pointRadius: 5,
        pointHoverRadius: 7
      })]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          callbacks: {
            label: context => {
              const point = context.raw;
              return `${point.label}: cost ${money(point.x)}, price ${money(point.y)}`;
            }
          }
        }
      },
      scales: {
        x: { title: { display: true, text: 'Standard Cost' }, ticks: { callback: money } },
        y: { title: { display: true, text: 'List Price' }, ticks: { callback: money } }
      }
    }
  });

  createChart('demandBubbleChart', {
    type: 'bubble',
    data: {
      datasets: [buildDataset('Products', chartData.productDemand, 'rgba(14, 165, 233, 0.65)', {
        borderColor: palette.navy,
        pointHoverBackgroundColor: palette.yellow
      })]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          callbacks: {
            label: context => {
              const point = context.raw;
              return `${point.label}: ${point.x} units, ${money(point.y)}`;
            }
          }
        }
      },
      scales: {
        x: { title: { display: true, text: 'Units Ordered' }, beginAtZero: true },
        y: { title: { display: true, text: 'Revenue' }, beginAtZero: true, ticks: { callback: money } }
      }
    }
  });
});
