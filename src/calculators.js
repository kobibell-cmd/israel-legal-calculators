// Israeli legal calculators. Estimates only, not legal advice. MIT License.
// Data: ../data/*.json (CC BY 4.0). Every rate carries its source there.
(function (root) {
  function brackets(amount, table) {
    let tax = 0, prev = 0;
    for (const [top, pct] of table) {
      const cap = top === null ? amount : Math.min(amount, top);
      if (cap > prev) tax += (cap - prev) * pct / 100;
      if (top === null || amount <= top) break;
      prev = top;
    }
    return Math.round(tax);
  }
  const C = {
    // one monthly salary per year, pro rata
    severance: (monthlySalary, years) => Math.round(monthlySalary * years),
    // 5% for the first week of delay, 10% for each further week
    wageDelayPct: (weeks) => weeks <= 0 ? 0 : 5 + 10 * (weeks - 1),
    wageDelay: (amount, weeks) => Math.round(amount * C.wageDelayPct(weeks) / 100),
    // weekday overtime: first two hours 125%, from the third 150%
    overtimeWeekday: (hourly, hours) =>
      Math.round(hourly * (Math.min(hours, 2) * 1.25 + Math.max(hours - 2, 0) * 1.5)),
    recuperationDays: (year, table) => { let d = 0; for (const [from, days] of table) if (year >= from) d = days; return d; },
    recuperation: (year, rate, table, partTimeFraction = 1) =>
      Math.round(C.recuperationDays(year, table) * rate * partTimeFraction * 100) / 100,
    // notice days for a monthly employee, by months of employment
    noticeDaysMonthly: (months) => months <= 6 ? months : months <= 12 ? 6 + 2.5 * (months - 6) : 30,
    purchaseTax: (price, table) => brackets(price, table)
  };
  if (typeof module !== "undefined") module.exports = C; else root.IsraelLegalCalc = C;
})(this);
