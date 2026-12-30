// All tax numbers live here. New fiscal year: add a new key, change CURRENT_FY.
const IRD = 'https://ird.gov.np/content/13609/tax-rate-for-natural-persons-for-the/';
const ENTITY = 'https://ird.gov.np/content/13608/income-tax-rate-for-the-entity-for/';
const ACT = 'https://ird.gov.np/category/incometaxact/';
const VAT = 'https://ird.gov.np/category/valueaddedtaxact/';
// Honest status: rate values were cross-checked in secondary publications, NOT read from the official text.
const SEC = 'Secondary sources agree; official text not read';

const CURRENT_FY = '2083/84';
const RULES = {
  '2083/84': {
    period: '1 Shrawan 2083 to end of Asar 2084 (17 July 2026 – 16 July 2027)',
    verifiedOn: '2026-12-30',
    // [upper limit of band, rate]
    brackets: [[1000000, 0.01], [1500000, 0.10], [2500000, 0.20], [4000000, 0.27], [Infinity, 0.29]],
    retirement: { fraction: 1 / 3, capSSF: 500000, capOther: 500000 },
    limits: { life: 40000, health: 20000, building: 10000 },
    femaleRebate: 0.10,
    companyRate: 0.25,
    vatRate: 13,
    sources: [
      ['Individual slabs (single = couple)', '1% to 10L, 10% to 15L, 20% to 25L, 27% to 40L, 29% above', 'Finance Act 2083; IRD natural person rate sheet', IRD, 'Income Tax Act Sch. 1', SEC],
      ['1% Social Security Tax exception', '0% for SSF/Pension Fund contributor, registered sole proprietorship', 'IRD natural person rate sheet', IRD, 'Sch. 1 proviso', SEC],
      ['Retirement contribution', 'Lower of actual, 1/3 income, NPR 5L for approved funds', 'Income Tax Act 2058', ACT, 's. 63; Rule 21', 'Secondary guidance; verify fund eligibility'],
      ['Insurance limits', 'Life 40,000; health 20,000; building 10,000', 'Income Tax Act 2058 / Finance Act 2083', ACT, 'Section not checked', SEC],
      ['Female rebate', '10% of tax, employment income only', 'Income Tax Act 2058', ACT, 'Sch. 1', SEC],
      ['General company rate', '25%', 'IRD entity rate sheet', ENTITY, 'Sch. 1', SEC],
      ['Standard VAT', '13% (some special supplies 5%, not covered)', 'VAT Act 2052', VAT, 's. 7', SEC],
    ],
  },
};
