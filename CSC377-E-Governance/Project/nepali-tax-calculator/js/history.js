async function historyRequest(options) {
  const response = await fetch('php/history.php', options);
  const data = await response.json();
  if (!response.ok) throw new Error(data.error || 'Could not access history.');
  return data;
}

async function loadHistory() {
  const list = document.querySelector('#history-list');
  list.textContent = 'Loading…';
  try {
    const { rows } = await historyRequest();
    list.replaceChildren();
    if (!rows.length) { list.textContent = 'No saved calculations yet.'; return; }
    for (const row of rows) {
      const item = document.createElement('details');
      const title = document.createElement('summary');
      title.textContent = `${row.calculator} · FY ${row.fiscal_year} · ${row.created_at}`;
      const content = document.createElement('pre');
      content.textContent = row.result_text;
      item.append(title, content);
      list.append(item);
    }
  } catch (error) { list.textContent = error.message; }
}

document.addEventListener('click', async event => {
  if (event.target.closest('[data-tab="history"]') || event.target.id === 'refresh-history') {
    await loadHistory();
    return;
  }
  if (!event.target.matches('.save-result')) return;
  const button = event.target;
  const result = button.closest('.result');
  const status = result.querySelector('.save-status');
  const calculator = result.id.replace('-result', '');
  const copy = result.cloneNode(true);
  copy.querySelectorAll('button, .save-status').forEach(el => el.remove());
  button.disabled = true;
  try {
    await historyRequest({
      method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ calculator, fiscal_year: CURRENT_FY, result_text: copy.innerText || copy.textContent })
    });
    status.textContent = 'Saved to history.';
  } catch (error) { status.textContent = error.message; button.disabled = false; }
});

async function loadReports() {
  const list = document.querySelector('#report-list');
  list.textContent = 'Loading…';
  try {
    const response = await fetch('php/reports.php');
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Could not load reports.');
    if (!data.rows.length) { list.textContent = 'No saved calculations yet.'; return; }
    const table = document.createElement('table');
    const header = table.createTHead().insertRow();
    for (const label of ['Month', 'Calculator', 'Saved estimates']) {
      const cell = document.createElement('th');
      cell.textContent = label;
      header.append(cell);
    }
    const body = table.createTBody();
    for (const item of data.rows) {
      const row = body.insertRow();
      for (const value of [item.month, item.calculator, item.total]) row.insertCell().textContent = value;
    }
    list.replaceChildren(table);
  } catch (error) { list.textContent = error.message; }
}

document.addEventListener('click', async event => {
  if (event.target.closest('[data-tab="reports"]') || event.target.id === 'refresh-reports') await loadReports();
});
