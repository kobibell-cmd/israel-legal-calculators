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

## Plugins

- **WordPress**: every calculator as a shortcode, source in `wordpress/`, ready zip at https://kobibell.com/machshevonim-lehatmaa.html
- **Claude**: questions on Israeli law, deadlines and Hebrew sample documents, in `claude-plugin/`. In Claude Code: `/plugin marketplace add kobibell-cmd/israel-legal-calculators`, then `/plugin install israeli-law@kobibell-legal`
- **Gemini CLI**: `gemini extensions install https://github.com/kobibell-cmd/israel-legal-calculators`
- **MCP registry**: `io.github.kobibell-cmd/israeli-law` (`server.json`)

## Accuracy

Results are estimates, not legal advice. Rates change; open an issue with the official source if a figure is out of date.

## License

Code: MIT. Data: CC BY 4.0.

Maintained by [Kobi Bell Law Firm](https://kobibell.com/), Modiin and Tel Aviv. Full calculators with explanations: [kobibell.com calculators](https://kobibell.com/machshevon-ma-magia-lamefutar.html).

## All calculators and legal tools (live, Hebrew)

- [סורק דגלים אדומים לחוזה לפני חתימה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/bdikat-dgalim-adumim-bechozim.html), full explanation: https://kobibell.com/bdikat-dgalim-adumim-bechozim.html
- [בדיקת מועד: עוד אפשר להתנגד לצוואה?](https://kobibell-cmd.github.io/israel-legal-calculators/tools/bdikat-hitnagdut-latzavaa-od-efshar.html), full explanation: https://kobibell.com/bdikat-hitnagdut-latzavaa-od-efshar.html
- [בדיקת פטור ממס שבח](https://kobibell-cmd.github.io/israel-legal-calculators/tools/bdikat-ptor-mas-shevach.html), full explanation: https://kobibell.com/bdikat-ptor-mas-shevach.html
- [בדיקת זימון לשימוע](https://kobibell-cmd.github.io/israel-legal-calculators/tools/bdikat-zimun-leshimua.html), full explanation: https://kobibell.com/bdikat-zimun-leshimua.html
- [מחשבון דמי הבראה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-dmei-havraa.html), full explanation: https://kobibell.com/machshevon-dmei-havraa.html
- [מחשבון הלנת שכר](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-halanat-sachar.html), full explanation: https://kobibell.com/machshevon-halanat-sachar.html
- [מחשבון היטל השבחה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-heitel-hashbacha.html), full explanation: https://kobibell.com/machshevon-heitel-hashbacha.html
- [מחשבון מועד להתנגדות לתוכנית בנייה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-hitnagdut-letochnit.html), full explanation: https://kobibell.com/machshevon-hitnagdut-letochnit.html
- [מחשבון התיישנות: עד מתי אפשר לתבוע](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-hityashnut-tviaa.html), full explanation: https://kobibell.com/machshevon-hityashnut-tviaa.html
- [מחשבון הודעה מוקדמת](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-hodaa-mukdemet.html), full explanation: https://kobibell.com/machshevon-hodaa-mukdemet.html
- [מחשבון פיצוי על איחור במסירה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-ichur-mesira.html), full explanation: https://kobibell.com/machshevon-ichur-mesira.html
- [מחשבון איזון משאבים](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-izun-mashabim.html), full explanation: https://kobibell.com/machshevon-izun-mashabim.html
- [מה מגיע לעובד שפוטר](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-ma-magia-lamefutar.html), full explanation: https://kobibell.com/machshevon-ma-magia-lamefutar.html
- [מחשבון מס רכישה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-mas-rechisha.html), full explanation: https://kobibell.com/machshevon-mas-rechisha.html
- [מחשבון מס שבח](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-mas-shevach.html), full explanation: https://kobibell.com/machshevon-mas-shevach.html
- [מחשבון מועדים להגשה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-moadim.html), full explanation: https://kobibell.com/machshevon-moadim.html
- [מחשבון פדיון חופשה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-pidyon-chufsha.html), full explanation: https://kobibell.com/machshevon-pidyon-chufsha.html
- [מחשבון פיצויי פיטורים](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-pitzuei-piturim.html), full explanation: https://kobibell.com/machshevon-pitzuei-piturim.html
- [מחשבון מועד לרשות ערעור בבית הדין לעבודה](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-rashut-erur-avoda.html), full explanation: https://kobibell.com/machshevon-rashut-erur-avoda.html
- [מחשבון שעות נוספות](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-shaot-nosafot.html), full explanation: https://kobibell.com/machshevon-shaot-nosafot.html
- [מחשבון ירושה על פי דין](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-yerusha.html), full explanation: https://kobibell.com/machshevon-yerusha.html
- [מחשבון מועדים ביישוב סכסוך](https://kobibell-cmd.github.io/israel-legal-calculators/tools/machshevon-yishuv-sichsuch.html), full explanation: https://kobibell.com/machshevon-yishuv-sichsuch.html
- [מחולל מכתב דרישה למעסיק: תלושי שכר וגמר חשבון](https://kobibell-cmd.github.io/israel-legal-calculators/tools/michtav-drisha-lemaasik-gmar-cheshbon.html), full explanation: https://kobibell.com/michtav-drisha-lemaasik-gmar-cheshbon.html
- [מחולל מכתב התראה על הפרת הסכם שכירות](https://kobibell-cmd.github.io/israel-legal-calculators/tools/michtav-hafarat-schirut.html), full explanation: https://kobibell.com/michtav-hafarat-schirut.html
- [מחולל מכתב התראה לקבלן על ליקויים ואיחור](https://kobibell-cmd.github.io/israel-legal-calculators/tools/michtav-hatraa-lekablan.html), full explanation: https://kobibell.com/michtav-hatraa-lekablan.html

## Israeli civil and administrative rulings digest (open data)

338 Hebrew summaries of court rulings and quasi-judicial decisions, by field, each linked to the full analysis on kobibell.com: [browse](https://kobibell-cmd.github.io/israel-legal-calculators/rulings/), [CSV](data/rulings_digest.csv), [JSON](data/rulings_digest.json). Summaries by Kobi Bell Law Firm, CC BY 4.0.

21 amounts awarded in Israeli court rulings (construction defects, late delivery, defamation, breach of contract, labour), each with the court, the date and a link: [CSV](data/court_awards.csv). Not a sample and not a forecast. Explained in Hebrew: [kobibell.com/kama-psku-sachum-psika.html](https://kobibell.com/kama-psku-sachum-psika.html). CC BY 4.0.

Filing and limitation periods in Israel, in English (24 rows: appeals, petitions, objections, demolition orders, wage claims, defects, wills, purchase tax), each with the rule: [CSV](data/israel-legal-deadlines-en.csv). General periods; service date, rest days and court recess can change the last day. Source page: [kobibell.com](https://kobibell.com/en/israel-days-between-dates-calculator.html). CC BY 4.0.
