# Growthboard

Growthboard is a month of new customers, lost customers, and the reason you believe.

![List of Growth Dashboard records in Growthboard](docs/screenshots/list.svg)

![New Growth form in Growthboard](docs/screenshots/form.svg)

![Pocket view of Growthboard](docs/screenshots/pocket.svg)

Growthboard is the Growth Dashboard for a person in Osaka. The only working list in the admin is **Growth**. Records live in `growth_boards`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Growthboard when they need month written down before the day moves on. Growthboard is a month of new customers, lost customers, and the reason you believe. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Growth, and add a row. Each row is one growth dashboard entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Growthboard screens, not a shared mock. The list shows saved rows. The form shows a new growth entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Month, Gained, Lost, Reason you believe.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Month | `month` | string | free value |
| Gained | `gained` | int | free value |
| Lost | `lost` | int | free value |
| Reason you believe | `reason` | text | free value |

- **Month** (`month`) is the string a person fills when they are working in Growthboard. On the Growth screen it is not optional decoration. Example: Month 1.
- **Gained** (`gained`) is the int a person fills when they are working in Growthboard. On the Growth screen it is not optional decoration. Example: 3.
- **Lost** (`lost`) is the int a person fills when they are working in Growthboard. On the Growth screen it is not optional decoration. Example: 3.
- **Reason you believe** (`reason`) is the text a person fills when they are working in Growthboard. On the Growth screen it is not optional decoration. Example: Notes for reason you believe on record 1..

## A worked week

| Month | Gained | Lost | Reason you believe |
| --- | --- | --- | --- |
| Month 1 | 3 | 3 | Notes for reason you believe on record 1. |
| Month 2 | 7 | 7 | Notes for reason you believe on record 2. |
| Month 3 | 11 | 11 | Notes for reason you believe on record 3. |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many growth rows exist.
3. Open **Growth**.
4. Create a row. Start with **Month**.
5. Fill Gained, Lost, Reason you believe.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Growthboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on growth dashboard.

## Road ahead

- Export the `growth_boards` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Gained** falls due.
- Let two people share one Growthboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open growth rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

