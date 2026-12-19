# israel-legal-calculators

Open data and small JavaScript functions for common calculations under Israeli law: severance pay, wage delay compensation, weekday overtime, recuperation pay (דמי הבראה), notice period and purchase tax (מס רכישה).

נתונים פתוחים ופונקציות JavaScript לחישובים נפוצים לפי הדין בישראל: פיצויי פיטורים, פיצויי הלנת שכר, שעות נוספות, דמי הבראה, הודעה מוקדמת ומס רכישה. כל שיעור בקובצי הנתונים מגיע עם המקור שלו ועם תאריך הבדיקה.

## Data

| File | Content | Checked |
|---|---|---|
| `data/labor.json` | severance, wage delay, overtime, recuperation, notice | 2026-12-18 |
| `data/purchase_tax.json` | purchase tax brackets, single and additional apartment, valid 16.1.2025 to 15.1.2028 | 2026-12-18 |

Each entry lists its statute and sources (gov.il, the statute text, or two independent sites when the official page was unreachable).

## Usage

```js
const C = require("./src/calculators.js");
const P = require("./data/purchase_tax.json");
C.severance(12000, 5);                                   // 60000
C.wageDelay(10000, 20);                                  // 19500 (195%)
C.purchaseTax(3000000, P.single_apartment_brackets_ils); // 45538
```

In the browser, `index.html` loads the same functions. Run the tests with `node test/test.js`.

## Accuracy

Results are estimates, not legal advice. Rates change; open an issue with the official source if a figure is out of date.

## License

Code: MIT. Data: CC BY 4.0.

Maintained by [Kobi Bell Law Firm](https://kobibell.com/), Modiin and Tel Aviv. Full calculators with explanations: [kobibell.com calculators](https://kobibell.com/machshevon-ma-magia-lamefutar.html).
