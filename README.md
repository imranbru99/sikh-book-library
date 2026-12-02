# Gurbanilib

Gurbanilib shelves a gutka or a history, the language, and who has borrowed it from the gurdwara shelf.

![List in Gurbanilib](docs/screenshots/list.svg)

![Form in Gurbanilib](docs/screenshots/form.svg)

![Pocket view of Gurbanilib](docs/screenshots/pocket.svg)

Gurbanilib is a Sikhism desk for **Sikh Book Library**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Library** and **Families**.

## Why it exists now

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Gurbanilib, that week is not a banner. You open **Library** and write **Title** while the date is still true. Gurbanilib shelves a gutka or a history, the language, and who has borrowed it from the gurdwara shelf.

## Pictures

The three pictures are this product. The list shows saved library rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `book_title` | string | written by the steward |
| Language | `language_name` | select | punjabi, english, hindi |
| Borrowed | `borrowed_on` | date | written by the steward |
| Borrower | `borrower` | string | written by the steward |
| Returned | `returned` | bool | written by the steward |
| Shelf | `shelf_code` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Title.** On the Library form this is the string a steward fills for Gurbanilib. A saved example from the seeder looks like: Title 1.

**Language.** On the Library form this is the select a steward fills for Gurbanilib. A saved example from the seeder looks like: punjabi.

**Borrowed.** On the Library form this is the date a steward fills for Gurbanilib. A saved example from the seeder looks like: 2026-12-02.

**Borrower.** On the Library form this is the string a steward fills for Gurbanilib. A saved example from the seeder looks like: Borrower 1.

**Returned.** On the Library form this is the bool a steward fills for Gurbanilib. A saved example from the seeder looks like: yes.

**Shelf.** On the Library form this is the string a steward fills for Gurbanilib. A saved example from the seeder looks like: Shelf 1.

**Note.** On the Library form this is the text a steward fills for Gurbanilib. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Title | Language | Borrowed | Borrower | Returned | Shelf | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | punjabi | 2026-12-02 | Borrower 1 | yes | Shelf 1 | Notes for note on record 1. |
| Title 2 | english | 2026-12-03 | Borrower 2 | no | Shelf 2 | Notes for note on record 2. |
| Title 3 | hindi | 2026-12-04 | Borrower 3 | yes | Shelf 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Library can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts library rows and families.
3. Open **Library**. Edit a seeded row or create one.
4. Fill Title, Language, Borrowed, Borrower, Returned, Shelf, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Gurbanilib does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `gurbani_books` when a household asks for its own copy.
- Remind stewards the day before a dated **Language** falls due.
- Let two people edit the same Gurbanilib row without overwriting each other’s last note.
- Keep a weekly digest that lists open library rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

