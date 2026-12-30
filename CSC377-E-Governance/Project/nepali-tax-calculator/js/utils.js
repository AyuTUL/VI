const MAX = 1e12;
const round2 = n => Math.round((n + Number.EPSILON) * 100) / 100;
const npr = n => (n < 0 ? '-' : '') + 'NPR ' +
  Math.abs(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

function check(value, label, max = MAX) {
  if (!Number.isFinite(value) || value < 0 || value > max) {
    throw new Error(`${label} must be a number from 0 to ${max.toLocaleString('en-IN')}.`);
  }
  return value;
}

function parseAmount(text, label, { required = true, max = MAX } = {}) {
  const t = String(text).trim().replace(/,/g, '');
  if (t === '') {
    if (required) throw new Error(`${label} is required.`);
    return 0;
  }
  if (!/^\d+(\.\d+)?$/.test(t)) throw new Error(`${label}: use digits only, no negative values.`);
  return check(Number(t), label, max);
}
