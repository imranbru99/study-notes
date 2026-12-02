# Studyleaf

Studyleaf ties a note to a subject, a source page, and whether you can explain it aloud.

![List of Study Notes records in Studyleaf](docs/screenshots/list.svg)

![New Study form in Studyleaf](docs/screenshots/form.svg)

![Pocket view of Studyleaf](docs/screenshots/pocket.svg)

Studyleaf is the Study Notes for a person in Kampala. The only working list in the admin is **Study**. Records live in `study_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Studyleaf when they need subject written down before the day moves on. Studyleaf ties a note to a subject, a source page, and whether you can explain it aloud. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Study, and add a row. Each row is one study notes entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Studyleaf screens, not a shared mock. The list shows saved rows. The form shows a new study entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Subject, Source page, Note, Can explain aloud.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Subject | `subject` | string | free value |
| Source page | `source_page` | string | free value |
| Note | `note` | text | free value |
| Can explain aloud | `can_teach` | bool | free value |

- **Subject** (`subject`) is the string a person fills when they are working in Studyleaf. On the Study screen it is not optional decoration. Example: Subject 1.
- **Source page** (`source_page`) is the string a person fills when they are working in Studyleaf. On the Study screen it is not optional decoration. Example: Source page 1.
- **Note** (`note`) is the text a person fills when they are working in Studyleaf. On the Study screen it is not optional decoration. Example: Notes for note on record 1..
- **Can explain aloud** (`can_teach`) is the bool a person fills when they are working in Studyleaf. On the Study screen it is not optional decoration. Example: yes.

## Three saved records

| Subject | Source page | Note | Can explain aloud |
| --- | --- | --- | --- |
| Subject 1 | Source page 1 | Notes for note on record 1. | yes |
| Subject 2 | Source page 2 | Notes for note on record 2. | no |
| Subject 3 | Source page 3 | Notes for note on record 3. | yes |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many study rows exist.
3. Open **Study**.
4. Create a row. Start with **Subject**.
5. Fill Source page, Note, Can explain aloud.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Studyleaf does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on study notes.

## What ships next

- Export the `study_notes` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Source page** falls due.
- Let two people share one Studyleaf login without overwriting each other's last edit.
- Add a quiet weekly email that lists open study rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

