function businessTax({ category, revenue, expenses, addBack = 0, registered = false }, rules = RULES[CURRENT_FY]) {
  if (!['sole', 'company'].includes(category)) throw new Error('Select a business category.');
  check(revenue, 'Revenue'); check(expenses, 'Expenses'); check(addBack, 'Add-back');
  if (addBack > expenses) throw new Error('Non-deductible expenses cannot exceed total expenses.');
  const profit = round2(revenue - expenses);
  const adjusted = round2(profit + addBack);
  const taxable = Math.max(0, adjusted); // loss: no tax; carry-forward not handled
  const slab = category === 'sole' ? progressiveTax(taxable, registered, rules) : null;
  const tax = slab ? slab.total : round2(taxable * rules.companyRate);
  return { category, revenue, expenses, profit, taxable, loss: adjusted < 0, rows: slab?.rows, tax, afterTax: round2(profit - tax) };
}
