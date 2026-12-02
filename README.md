# Versebell

Versebell rings a single verse at dawn, names the translation, and stores whether you still carried that sentence past noon.

![List in Versebell](docs/screenshots/list.svg)

![Form in Versebell](docs/screenshots/form.svg)

![Pocket view of Versebell](docs/screenshots/pocket.svg)

Versebell is a Christianity desk for **Bible Verse of the Day**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Verses** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Versebell, that week is not a banner. You open **Verses** and write **Verse** while the date is still true. Versebell rings a single verse at dawn, names the translation, and stores whether you still carried that sentence past noon.

## Visuals

The three pictures are this product. The list shows saved verses rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Verse | `verse_ref` | string | written by the steward |
| Shown on | `shown_on` | date | written by the steward |
| Translation | `translation` | select | niv, esv, nab, message |
| Carried past noon | `carried` | bool | written by the steward |
| Where it was used | `audience` | select | personal, pulpit, class |
| Why this verse | `gloss` | text | written by the steward |

**Verse.** On the Verses form this is the string a steward fills for Versebell. A saved example from the seeder looks like: Verse 1.

**Shown on.** On the Verses form this is the date a steward fills for Versebell. A saved example from the seeder looks like: 2026-12-02.

**Translation.** On the Verses form this is the select a steward fills for Versebell. A saved example from the seeder looks like: niv.

**Carried past noon.** On the Verses form this is the bool a steward fills for Versebell. A saved example from the seeder looks like: yes.

**Where it was used.** On the Verses form this is the select a steward fills for Versebell. A saved example from the seeder looks like: personal.

**Why this verse.** On the Verses form this is the text a steward fills for Versebell. A saved example from the seeder looks like: Notes for why this verse on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Verse | Shown on | Translation | Carried past noon | Where it was used | Why this verse |
| --- | --- | --- | --- | --- | --- |
| Verse 1 | 2026-12-02 | niv | yes | personal | Notes for why this verse on record 1. |
| Verse 2 | 2026-12-03 | esv | no | pulpit | Notes for why this verse on record 2. |
| Verse 3 | 2026-12-04 | nab | yes | class | Notes for why this verse on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Verses can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts verses rows and households.
3. Open **Verses**. Edit a seeded row or create one.
4. Fill Verse, Shown on, Translation, Carried past noon, Where it was used, Why this verse.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Versebell does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `verse_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Shown on** falls due.
- Let two people edit the same Versebell row without overwriting each other’s last note.
- Keep a weekly digest that lists open verses rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

