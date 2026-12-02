# Quietnet

Quietnet is a privacy check: the account, the setting you changed, and the date.

![List of Privacy Tools records in Quietnet](docs/screenshots/list.svg)

![New Privacy form in Quietnet](docs/screenshots/form.svg)

![Pocket view of Quietnet](docs/screenshots/pocket.svg)

Quietnet is the Privacy Tools for a person in Helsinki. The only working list in the admin is **Privacy**. Records live in `privacy_checks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Quietnet when they need account written down before the day moves on. Quietnet is a privacy check: the account, the setting you changed, and the date. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Privacy, and add a row. Each row is one privacy tools entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Quietnet screens, not a shared mock. The list shows saved rows. The form shows a new privacy entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Account, Setting, Changed, Made tighter.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Account | `account` | string | free value |
| Setting | `setting` | string | free value |
| Changed | `changed_on` | date | free value |
| Made tighter | `tighter` | bool | free value |

- **Account** (`account`) is the string a person fills when they are working in Quietnet. On the Privacy screen it is not optional decoration. Example: Account 1.
- **Setting** (`setting`) is the string a person fills when they are working in Quietnet. On the Privacy screen it is not optional decoration. Example: Setting 1.
- **Changed** (`changed_on`) is the date a person fills when they are working in Quietnet. On the Privacy screen it is not optional decoration. Example: 2026-12-02.
- **Made tighter** (`tighter`) is the bool a person fills when they are working in Quietnet. On the Privacy screen it is not optional decoration. Example: yes.

## A worked week

| Account | Setting | Changed | Made tighter |
| --- | --- | --- | --- |
| Account 1 | Setting 1 | 2026-12-02 | yes |
| Account 2 | Setting 2 | 2026-12-03 | no |
| Account 3 | Setting 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many privacy rows exist.
3. Open **Privacy**.
4. Create a row. Start with **Account**.
5. Fill Setting, Changed, Made tighter.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Quietnet does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on privacy tools.

## Road ahead

- Export the `privacy_checks` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Setting** falls due.
- Let two people share one Quietnet login without overwriting each other's last edit.
- Add a quiet weekly email that lists open privacy rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

