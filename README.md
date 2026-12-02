# Eidtable

Eidtable plans the Eid prayer, who will call the takbir, what the family will wear, and the meal after the salah.

![List in Eidtable](docs/screenshots/list.svg)

![Form in Eidtable](docs/screenshots/form.svg)

![Pocket view of Eidtable](docs/screenshots/pocket.svg)

Eidtable is a Islam desk for **Eid Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Eid** and **Households**.

## The practice

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Eidtable, that week is not a banner. You open **Eid** and write **Plan** while the date is still true. Eidtable plans the Eid prayer, who will call the takbir, what the family will wear, and the meal after the salah.

## Visuals

The three pictures are this product. The list shows saved eid rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Plan | `plan_name` | string | written by the steward |
| Eid | `eid_name` | select | fitr, adha |
| Prayer | `prayer_on` | date | written by the steward |
| Masjid | `masjid_name` | string | written by the steward |
| Takbir | `takbir_lead` | string | written by the steward |
| Clothes | `clothes` | string | written by the steward |
| Meal planned | `meal_planned` | bool | written by the steward |
| Family note | `note` | text | written by the steward |

**Plan.** On the Eid form this is the string a steward fills for Eidtable. A saved example from the seeder looks like: Plan 1.

**Eid.** On the Eid form this is the select a steward fills for Eidtable. A saved example from the seeder looks like: fitr.

**Prayer.** On the Eid form this is the date a steward fills for Eidtable. A saved example from the seeder looks like: 2026-12-02.

**Masjid.** On the Eid form this is the string a steward fills for Eidtable. A saved example from the seeder looks like: Masjid 1.

**Takbir.** On the Eid form this is the string a steward fills for Eidtable. A saved example from the seeder looks like: Takbir 1.

**Clothes.** On the Eid form this is the string a steward fills for Eidtable. A saved example from the seeder looks like: Clothes 1.

**Meal planned.** On the Eid form this is the bool a steward fills for Eidtable. A saved example from the seeder looks like: yes.

**Family note.** On the Eid form this is the text a steward fills for Eidtable. A saved example from the seeder looks like: Notes for family note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Plan | Eid | Prayer | Masjid | Takbir | Clothes | Meal planned | Family note |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Plan 1 | fitr | 2026-12-02 | Masjid 1 | Takbir 1 | Clothes 1 | yes | Notes for family note on record 1. |
| Plan 2 | adha | 2026-12-03 | Masjid 2 | Takbir 2 | Clothes 2 | no | Notes for family note on record 2. |
| Plan 3 | fitr | 2026-12-04 | Masjid 3 | Takbir 3 | Clothes 3 | yes | Notes for family note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Eid can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts eid rows and households.
3. Open **Eid**. Edit a seeded row or create one.
4. Fill Plan, Eid, Prayer, Masjid, Takbir, Clothes, Meal planned, Family note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Eidtable does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `eid_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Eid** falls due.
- Let two people edit the same Eidtable row without overwriting each other’s last note.
- Keep a weekly digest that lists open eid rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

