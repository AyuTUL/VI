function vat(amount, rate, mode) {
  check(amount, 'Amount');
  check(rate, 'VAT rate', 100);
  if (mode === 'exclusive') {
    const tax = round2(amount * rate / 100);
    return { base: round2(amount), tax, total: round2(amount + tax) };
  }
  if (mode === 'inclusive') {
    const base = round2(amount / (1 + rate / 100));
    return { base, tax: round2(amount - base), total: round2(amount) };
  }
  throw new Error('Select a VAT mode.');
}
