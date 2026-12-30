function progressiveTax(taxable, waiveFirst, rules = RULES[CURRENT_FY]) {
  check(taxable, 'Taxable income');
  let lower = 0;
  const rows = rules.brackets.map(([upper, rate], i) => {
    const amount = Math.max(0, Math.min(taxable, upper) - lower); // only the part inside this band
    const applied = i === 0 && waiveFirst ? 0 : rate;
    const row = { lower, upper, amount: round2(amount), rate: applied, tax: round2(amount * applied) };
    lower = upper;
    return row;
  });
  return { rows, total: round2(rows.reduce((s, r) => s + r.tax, 0)) };
}

function incomeTax({ gross, type, fund = 'none', contribution = 0, life = 0, health = 0,
  building = 0, registered = false, female = false }, rules = RULES[CURRENT_FY]) {
  if (!['salaried', 'self'].includes(type)) throw new Error('Select an income type.');
  if (!['none', 'ssf', 'pension'].includes(fund)) throw new Error('Select a fund option.');
  Object.entries({ gross, contribution, life, health, building }).forEach(([k, v]) => check(v, k));
  if (fund !== 'none' && contribution === 0) throw new Error('Enter your SSF / Pension Fund contribution, or choose "None".');
  if (contribution > gross) throw new Error('Contribution cannot exceed gross income.');

  const { retirement: r, limits } = rules;
  const allowed = {
    retirement: Math.min(contribution, gross * r.fraction, fund === 'ssf' ? r.capSSF : r.capOther),
    life: Math.min(life, limits.life),
    health: Math.min(health, limits.health),
    building: Math.min(building, limits.building),
  };
  const deductions = round2(Math.min(gross, Object.values(allowed).reduce((a, b) => a + b, 0)));
  const taxable = round2(gross - deductions);
  // 1% is not charged to fund contributors or registered sole proprietorships.
  const waive = fund !== 'none' || (type === 'self' && registered);
  const { rows, total } = progressiveTax(taxable, waive, rules);
  const rebate = female && type === 'salaried' ? round2(total * rules.femaleRebate) : 0;
  const annual = round2(total - rebate);
  return { gross, deductions, allowed, taxable, rows, rebate, annual, monthly: round2(annual / 12), waive };
}
