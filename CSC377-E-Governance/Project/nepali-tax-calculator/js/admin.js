async function adminRequest(url, options = {}) {
  const response = await fetch(url, options);
  const result = await response.json();
  if (!response.ok) throw new Error(result.error || 'Request failed.');
  return result;
}

async function changeUser(user, action, role) {
  if (action === 'delete' && !window.confirm(`Remove account for ${user.name}?`)) return;
  try {
    await adminRequest('php/admin-users.php', {
      method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action, id: user.id, ...(role ? { role } : {}) })
    });
    await loadUsers();
  } catch (error) { window.alert(error.message); }
}

async function loadUsers() {
  const list = document.querySelector('#user-list'); list.textContent = 'Loading…';
  try {
    const { users } = await adminRequest('php/admin-users.php');
    const table = document.createElement('table'), head = table.createTHead().insertRow(), body = table.createTBody();
    for (const label of ['Name', 'Email', 'Role', 'Created', 'Actions']) head.insertCell().textContent = label;
    const actor = Number(document.querySelector('#users').dataset.currentUser);
    for (const user of users) {
      const row = body.insertRow();
      for (const value of [user.name, user.email]) row.insertCell().textContent = value;
      const role = row.insertCell(), select = document.createElement('select');
      for (const value of ['citizen', 'admin']) { const option = document.createElement('option'); option.value = value; option.textContent = value; option.selected = value === user.role; select.append(option); }
      role.append(select); row.insertCell().textContent = user.created_at;
      const actions = row.insertCell(), save = document.createElement('button'), remove = document.createElement('button');
      save.type = remove.type = 'button'; save.textContent = 'Save role'; remove.textContent = 'Remove';
      save.disabled = remove.disabled = Number(user.id) === actor;
      save.addEventListener('click', () => changeUser(user, 'role', select.value));
      remove.addEventListener('click', () => changeUser(user, 'delete'));
      actions.append(save, remove);
    }
    list.replaceChildren(table);
  } catch (error) { list.textContent = error.message; }
}

function renderSlabEditor(brackets) {
  const editor = document.querySelector('#slab-editor'); editor.replaceChildren();
  brackets.forEach((band, index) => {
    const row = document.createElement('div'); row.className = 'slab-edit-row';
    const upperLabel = document.createElement('label'), rateLabel = document.createElement('label');
    upperLabel.textContent = index === brackets.length - 1 ? `Band ${index + 1} upper limit (final band)` : `Band ${index + 1} upper limit (NPR)`;
    rateLabel.textContent = `Band ${index + 1} marginal rate (%)`;
    const upper = document.createElement('input'); upper.type = 'number'; upper.min = '1'; upper.step = '0.01'; upper.value = band.upper ?? ''; upper.disabled = index === brackets.length - 1;
    const rate = document.createElement('input'); rate.type = 'number'; rate.min = '0'; rate.max = '100'; rate.step = '0.01'; rate.value = band.rate * 100;
    upperLabel.append(upper); rateLabel.append(rate); row.append(upperLabel, rateLabel);
    if (brackets.length > 2) { const remove = document.createElement('button'); remove.type = 'button'; remove.textContent = 'Remove band'; remove.addEventListener('click', () => { brackets.splice(index, 1); renderSlabEditor(brackets); }); row.append(remove); }
    editor.append(row);
  });
}

loadUsers();
let editableBrackets = [];
adminRequest('php/slabs.php').then(({ brackets }) => { editableBrackets = brackets; renderSlabEditor(editableBrackets); })
  .catch(error => { document.querySelector('#slab-status').textContent = error.message; });
document.querySelector('#add-slab').addEventListener('click', () => {
  const rows = [...document.querySelectorAll('.slab-edit-row')];
  const lastUpper = Number(rows.at(-2)?.querySelector('input')?.value || 0);
  editableBrackets.splice(-1, 0, { upper: lastUpper + 500000, rate: 0 }); renderSlabEditor(editableBrackets);
});
document.querySelector('#slab-form').addEventListener('submit', async event => {
  event.preventDefault();
  const rows = [...document.querySelectorAll('.slab-edit-row')];
  const brackets = rows.map((row, index) => ({ upper: index === rows.length - 1 ? null : Number(row.querySelectorAll('input')[0].value), rate: Number(row.querySelectorAll('input')[1].value) / 100 }));
  const status = document.querySelector('#slab-status'); status.textContent = 'Saving…';
  try {
    await adminRequest('php/slabs.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ brackets }) });
    editableBrackets = brackets; status.textContent = 'Tax slabs saved. New calculations use them.';
  } catch (error) { status.textContent = error.message; }
});
