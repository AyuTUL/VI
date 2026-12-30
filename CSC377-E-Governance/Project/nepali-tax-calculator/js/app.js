let rules = RULES[CURRENT_FY];
const rulesReady = fetch('php/slabs.php').then(response => response.ok ? response.json() : null)
  .then(data => { if (data?.brackets?.length) rules.brackets = data.brackets.map(band => [band.upper ?? Infinity, band.rate]); })
  .catch(() => { });
const $ = s => document.querySelector(s);
const pct = r => `${Math.round(r * 100)}%`;
const cards = list => `<div class="cards">${list.map(([k, v]) => `<div><span>${k}</span><strong>${v}</strong></div>`).join('')}</div>`;
const slabTable = rows => `<div class="scroll"><table><thead><tr><th>Income Bracket</th><th>Taxable Amount</th><th>Tax Rate</th><th>Tax Amount</th></tr></thead><tbody>${rows.map(r => `<tr><td>${r.upper === Infinity ? 'Above ' + npr(r.lower) : npr(r.lower) + ' – ' + npr(r.upper)}</td><td>${npr(r.amount)}</td><td>${pct(r.rate)}</td><td>${npr(r.tax)}</td></tr>`).join('')}</tbody></table></div>`;
const note = t => `<p class="note">${t}</p>`;
const steps = list => `<h3>Step by step</h3><ol>${list.map(t => `<li>${t}</li>`).join('')}</ol>`;
const bands = rows => rows.filter(r => r.amount > 0).map(r => `${npr(r.amount)} × ${pct(r.rate)} = ${npr(r.tax)}`);
const sum = rows => rows.filter(r => r.amount > 0).map(r => npr(r.tax)).join(' + ') || npr(0);
const printBtn = '<button type="button" class="print">Print results</button>';

const handlers = {
  income(f, num) {
    const r = incomeTax({
      gross: num('gross', 'Annual gross income'), type: f.type.value, fund: f.fund.value,
      contribution: num('contribution', 'Contribution', false), life: num('life', 'Life insurance', false),
      health: num('health', 'Health insurance', false), building: num('building', 'Building insurance', false),
      registered: f.registered.checked, female: f.female.checked,
    }, rules);
    return cards([['Gross income', npr(r.gross)], ['Total deductions', npr(r.deductions)], ['Taxable income', npr(r.taxable)],
    ['Annual tax (estimate)', npr(r.annual)], ['Monthly (annual ÷ 12)', npr(r.monthly)]]) + steps([
      `Taxable income = ${npr(r.gross)} − ${npr(r.deductions)} = ${npr(r.taxable)}`,
      ...bands(r.rows),
      `Add band taxes: ${sum(r.rows)}`,
      ...(r.rebate ? [`Female rebate: subtract ${npr(r.rebate)}`] : []),
      `Annual tax = ${npr(r.annual)}`,
      `Monthly = ${npr(r.annual)} ÷ 12 = ${npr(r.monthly)}`,
    ]) + slabTable(r.rows) +
      note(`Allowed deductions: retirement ${npr(r.allowed.retirement)}, life ${npr(r.allowed.life)}, health ${npr(r.allowed.health)}, building ${npr(r.allowed.building)}.`) +
      note(`Taxable = gross − allowed deductions. Each rate applies only to income inside its band.${r.waive ? ' The 1% band is not charged in your case.' : ''}${r.rebate ? ` Female rebate subtracted: ${npr(r.rebate)}.` : ''}`) +
      note('Monthly figure is annual ÷ 12, not your employer’s actual payroll withholding. Medical tax credit, donations, disability and remote-area reliefs are not covered.');
  },
  vat(f, num) {
    const custom = f.rateType.value === 'custom';
    const rate = custom ? num('rate', 'Custom VAT rate', true, 100) : rules.vatRate;
    const r = vat(num('amount', 'Amount'), rate, f.mode.value);
    return cards([['Base amount', npr(r.base)], ['VAT amount', npr(r.tax)], ['Total incl. VAT', npr(r.total)]]) +
      steps(f.mode.value === 'exclusive'
        ? [`VAT = ${npr(r.base)} × ${rate} / 100 = ${npr(r.tax)}`, `Total = ${npr(r.base)} + ${npr(r.tax)} = ${npr(r.total)}`]
        : [`Base = ${npr(r.total)} / (1 + ${rate} / 100) = ${npr(r.base)}`, `VAT = ${npr(r.total)} − ${npr(r.base)} = ${npr(r.tax)}`]) +
      note(`${custom ? 'User-entered' : 'Standard'} rate: ${rate}%. ` + (f.mode.value === 'exclusive'
        ? 'VAT = base × rate / 100; total = base + VAT.' : 'Base = total / (1 + rate / 100); VAT = total − base.')) +
      note('Arithmetic only. No VAT returns, input tax credit or exemptions.');
  },
  business(f, num) {
    const r = businessTax({
      category: f.category.value, revenue: num('revenue', 'Gross revenue'),
      expenses: num('expenses', 'Expenses'), addBack: num('addBack', 'Non-deductible expenses', false), registered: f.registered.checked
    }, rules);
    const company = r.category === 'company';
    return (r.loss ? '<p class="warn"><b>Warning:</b> Expenses exceed revenue. This is a loss. Tax shown is zero; loss carry-forward is not calculated.</p>' : '') +
      cards([['Category', company ? 'Private limited company' : 'Sole proprietorship'], ['Gross revenue', npr(r.revenue)], ['Expenses', npr(r.expenses)],
      ['Taxable profit', npr(r.taxable)], ['Tax rate', company ? pct(rules.companyRate) : 'Progressive (below)'], ['Estimated tax', npr(r.tax)], ['After-tax profit', npr(r.afterTax)]]) +
      steps([
        `Accounting profit = ${npr(r.revenue)} − ${npr(r.expenses)} = ${npr(r.profit)}`,
        `Taxable profit = profit + non-deductible expenses, not below zero = ${npr(r.taxable)}`,
        ...(company ? [`Tax = ${npr(r.taxable)} × ${pct(rules.companyRate)} = ${npr(r.tax)}`]
          : [...bands(r.rows), `Add band taxes: ${sum(r.rows)} = ${npr(r.tax)}`]),
        `After-tax profit = ${npr(r.profit)} − ${npr(r.tax)} = ${npr(r.afterTax)}`,
      ]) + (r.rows ? slabTable(r.rows) : '') +
      note('Taxable profit = revenue − expenses + non-deductible expenses. Accounting and taxable profit can differ.') +
      note('General case only. Depreciation pools, loss carry-forward, concessions, presumptive/turnover tax and 30% sectors are not covered.');
  },
};

for (const form of document.querySelectorAll('form[data-calc]')) {
  const out = $(`#${form.dataset.calc}-result`);
  form.addEventListener('submit', async e => {
    e.preventDefault();
    const f = form.elements;
    form.querySelectorAll('[aria-invalid]').forEach(el => el.removeAttribute('aria-invalid'));
    const num = (name, label, required = true, max) => {
      try { return parseAmount(f[name].value, label, { required, max }); }
      catch (err) { f[name].setAttribute('aria-invalid', 'true'); f[name].focus(); throw err; }
    };
    try {
      await rulesReady; out.innerHTML = handlers[form.dataset.calc](f, num) + printBtn +
        '<button type="button" class="save-result">Save to history</button><p class="save-status" role="status"></p>';
    }
    catch (err) { out.innerHTML = `<p class="warn"><b>Error:</b> ${err.message}</p>`; }
  });
  // clear stale results on reset or any input change
  const clear = () => { out.innerHTML = ''; form.querySelectorAll('[aria-invalid]').forEach(el => el.removeAttribute('aria-invalid')); };
  form.addEventListener('reset', clear);
  form.addEventListener('input', clear);
}

document.addEventListener('click', e => {
  if (e.target.matches('.print')) window.print();
  const tab = e.target.closest('nav button');
  if (!tab?.dataset.tab) return;
  document.querySelectorAll('nav button').forEach(b => b.toggleAttribute('aria-current', b === tab));
  document.querySelectorAll('main > section').forEach(s => { s.hidden = s.id !== tab.dataset.tab; });
});

$('#fy').textContent = `FY ${CURRENT_FY}`;
$('#period').textContent = rules.period;
if ($('#source-rows')) $('#source-rows').innerHTML = rules.sources.map(([name, value, doc, url, sec, status]) =>
  `<tr><td>${name}</td><td>${CURRENT_FY}</td><td>${value}</td><td><a href="${url}" target="_blank" rel="noopener">${doc}</a></td><td>${sec}</td><td>${rules.verifiedOn}</td><td>${status}</td></tr>`).join('');
function renderSlabs() {
  const year = $('#slab-year'), body = $('#slab-rows');
  if (!body) return;
  if (year) year.textContent = `FY ${CURRENT_FY} · Resident individuals`;
  body.replaceChildren();
  let lower = 0;
  for (const [upper, rate] of rules.brackets) {
    const row = body.insertRow();
    row.insertCell().textContent = upper === Infinity ? `Above ${npr(lower)}` : `${npr(lower)} – ${npr(upper)}`;
    row.insertCell().textContent = pct(rate);
    lower = upper;
  }
}
rulesReady.then(renderSlabs);
