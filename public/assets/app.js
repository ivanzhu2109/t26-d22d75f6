document.addEventListener('DOMContentLoaded', () => {
  const body = document.body;
  const refreshUrl = body.dataset.refreshUrl || '';
  const refreshSeconds = Math.max(parseInt(body.dataset.refreshSeconds || '60', 10) || 60, 15);
  const summaryRoot = document.querySelector('[data-dashboard-summary]');
  const tableRoot = document.querySelector('[data-dashboard-table]');
  const alertsRoot = document.querySelector('[data-dashboard-alerts]');
  const refreshedLabel = document.getElementById('last-refreshed');

  const applyFragment = (selector, html) => {
    const node = document.querySelector(selector);
    if (node && typeof html === 'string') {
      node.innerHTML = html;
    }
  };

  const refreshDashboard = async () => {
    if (!refreshUrl || !summaryRoot || !tableRoot || !alertsRoot) {
      return;
    }

    try {
      const response = await fetch(refreshUrl, {
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'fetch',
        },
      });
      if (!response.ok) {
        return;
      }

      const payload = await response.json();
      applyFragment('[data-dashboard-summary]', payload.summaryHtml || '');
      applyFragment('[data-dashboard-table]', payload.tableHtml || '');
      applyFragment('[data-dashboard-alerts]', payload.alertsHtml || '');

      if (refreshedLabel) {
        refreshedLabel.textContent = `Telemetry refreshed at ${new Date().toLocaleTimeString()}`;
      }
    } catch (error) {
      console.debug('Dashboard refresh failed', error);
    }
  };

  if (refreshUrl) {
    refreshDashboard();
    window.setInterval(refreshDashboard, refreshSeconds * 1000);
  }
});

