<!-- ========== Scripts ========== -->
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ========== Revenue Bar Chart Script ========== -->
<script>
  // Get canvas context
  const ctx = document.getElementById('revenueChart').getContext('2d');

  // Chart data for daily, monthly, and yearly
  const chartDatasets = {
    daily: {
      labels: [1, 2, 3, 4, 5, 6, 7],
      datasets: [
        {
          data: [7, 7, 7, 7, 7, 7, 7],
          backgroundColor: 'rgba(200, 200, 200, 0.4)',
          order: 1,
        },
        {
          data: [6, 4.5, 5, 2, 4.5, 4.5, 4],
          backgroundColor: '#3f51b5',
          order: 2,
        }
      ]
    },
    monthly: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [
        {
          data: [7, 7, 7, 7, 7, 7],
          backgroundColor: 'rgba(200, 200, 200, 0.4)',
          order: 1,
        },
        {
          data: [5.5, 6.2, 4.8, 5.9, 6.5, 7],
          backgroundColor: '#3f51b5',
          order: 2,
        }
      ]
    },
    yearly: {
      labels: ['2021', '2022', '2023', '2024', '2025'],
      datasets: [
        {
          data: [7, 7, 7, 7, 7],
          backgroundColor: 'rgba(200, 200, 200, 0.4)',
          order: 1,
        },
        {
          data: [4, 5, 6, 6.5, 7],
          backgroundColor: '#3f51b5',
          order: 2,
        }
      ]
    }
  };

  // Initialize revenue chart
  let revenueChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: chartDatasets.monthly.labels,
      datasets: chartDatasets.monthly.datasets
    },
    options: {
      plugins: {
        legend: { display: false },
        tooltip: { enabled: false }
      },
      scales: {
        x: { stacked: true, grid: { display: false } },
        y: { beginAtZero: true, max: 10, grid: { display: false } }
      }
    }
  });

  // Dropdown filter for revenue chart
  document.getElementById('revenueFilter').addEventListener('change', function () {
    const value = this.value;
    revenueChart.data.labels = chartDatasets[value].labels;
    revenueChart.data.datasets = chartDatasets[value].datasets;
    revenueChart.update();
  });
</script>

<!-- ========== Sales Chart (Bar + Line) ========== -->
<script>
  new Chart(document.getElementById('salesChart'), {
    data: {
      labels: [1, 2, 3, 4, 5, 6, 7],
      datasets: [
        {
          type: 'bar',
          label: 'Target',
          data: [5.5, 4, 4, 8, 6, 7, 6],
          backgroundColor: 'rgba(200, 200, 200, 0.4)'
        },
        {
          type: 'line',
          label: 'Sales',
          data: [4, 3, 3, 6, 3, 3, 2],
          borderColor: '#3f51b5',
          backgroundColor: '#3f51b5',
          tension: 0.4,
          fill: false
        }
      ]
    },
    options: {
      plugins: {
        legend: { display: false },
        tooltip: { enabled: false }
      },
      scales: {
        x: { grid: { display: false } },
        y: { grid: { display: false } }
      }
    }
  });

  // ========== Bubble Chart ==========
  new Chart(document.getElementById('bubbleChart'), {
    type: 'bubble',
    data: {
      datasets: [{
        data: [
          { x: 4, y: 2, r: 10 },
          { x: 5, y: 6, r: 15 },
          { x: 6, y: 5, r: 20 },
          { x: 7, y: 12, r: 25 },
          { x: 8, y: 4.5, r: 10 }
        ],
        backgroundColor: '#3f51b5'
      }]
    },
    options: {
      scales: {
        x: { beginAtZero: true },
        y: { beginAtZero: true }
      },
      plugins: {
        legend: { display: false },
        tooltip: { enabled: false }
      }
    }
  });
</script>

<!-- ========== Fullscreen & Scroll Behavior ========== -->
<script>
  // Toggle fullscreen mode
  document.getElementById("fullscreenToggle")?.addEventListener("click", () => {
    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen();
    } else {
      document.exitFullscreen();
    }
  });

  // Add class when user scrolls down
  window.addEventListener("scroll", () => {
    if (window.scrollY) {
      document.body.classList.add("scrolled");
    } else {
      document.body.classList.remove("scrolled");
    }
  });
</script>

<!-- ========== Sidebar Toggle & Layout Resize ========== -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const main = document.querySelector(".main-content");
    const toggleButton = document.querySelector("[data-bs-toggle='offcanvas']");
    const body = document.body;
    const offcanvasEl = document.getElementById("sidebar");

    // Function to check screen width and handle sidebar
    function checkSidebar() {
      if (window.innerWidth >= 992) {
        body.classList.add("sidebar-open");
        if (!offcanvasEl.classList.contains("show")) {
          const bsOffcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
          bsOffcanvas?.show();
        }
      } else {
        body.classList.remove("sidebar-open");
        if (offcanvasEl.classList.contains("show")) {
          const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
          bsOffcanvas?.hide();
        }
      }
    }

    // Initial and on-resize check
    checkSidebar();
    window.addEventListener("resize", checkSidebar);

    // Add/remove class when sidebar is toggled
    if (offcanvasEl) {
      offcanvasEl.addEventListener("shown.bs.offcanvas", () => {
        body.classList.add("sidebar-open");
      });
      offcanvasEl.addEventListener("hidden.bs.offcanvas", () => {
        body.classList.remove("sidebar-open");
      });
    }
  });

  //  Increment/Decrement Quantity Script

    function updateQuantity(change) {
      const input = document.getElementById("productStock");
      let currentValue = parseInt(input.value) || 0;
      currentValue += change;
      if (currentValue < 1) currentValue = 1;
      input.value = currentValue;
    }
</script>
