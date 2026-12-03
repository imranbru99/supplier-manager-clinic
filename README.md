# Atlasandco

Supplier Manager Clinic is the operating desk Atlasandco uses in Casablanca for healthcare work: customers, stock, money, and the people on the clinic.

![Dashboard of Atlasandco](docs/screenshots/dashboard.svg)

Supplier Manager Clinic is the healthcare desk Atlasandco runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Atlasandco
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ATLA-0305`
- Three roles: owner, lead, and floor
- Sample rows that name Atlasandco and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 405 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Atlasandco uses Supplier Manager Clinic to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ATLA-0305`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Atlasandco only.

## Books

### Supplier Manager Clinic

Table `b0305_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Supplier Manager Clinic record 1 · Amara Osei Atlasandco · Atlasandco · 1035.00
- Supplier Manager Clinic record 2 · Chika Boateng Atlasandco · Atlasandco · 1059.00
- Supplier Manager Clinic record 3 · Kwame Osei Atlasandco · Atlasandco · 1083.00
- Supplier Manager Clinic record 4 · Amina Boateng Atlasandco · Atlasandco · 1107.00

### Accounts · Supplier Manager Clinic

Table `b0305_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Priority** (`priority_band`, select)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Supplier Manager Clinic party 1 · Jelani Osei Atlasandco · Atlasandco · 1046.00
- Supplier Manager Clinic party 2 · Zuri Boateng Atlasandco · Atlasandco · 1070.00
- Supplier Manager Clinic party 3 · Kofi Osei Atlasandco · Atlasandco · 1094.00
- Supplier Manager Clinic party 4 · Ayo Boateng Atlasandco · Atlasandco · 1118.00

### Money · Atlasandco

Table `b0305_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Supplier Manager Clinic cash 1 · Imani Osei Atlasandco · Atlasandco · 1057.00
- Supplier Manager Clinic cash 2 · Thabo Boateng Atlasandco · Atlasandco · 1081.00
- Supplier Manager Clinic cash 3 · Nia Osei Atlasandco · Atlasandco · 1105.00
- Supplier Manager Clinic cash 4 · Sefu Boateng Atlasandco · Atlasandco · 1129.00

### Crew · Casablanca

Table `b0305_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Supplier Manager Clinic crew 1 · Amara Osei Atlasandco · Atlasandco · 1068.00
- Supplier Manager Clinic crew 2 · Chika Boateng Atlasandco · Atlasandco · 1092.00
- Supplier Manager Clinic crew 3 · Kwame Osei Atlasandco · Atlasandco · 1116.00
- Supplier Manager Clinic crew 4 · Amina Boateng Atlasandco · Atlasandco · 1140.00

### Suppliers · Supplier Manager Clinic

Table `b0305_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Supplier Manager Clinic supply 1 · Jelani Osei Atlasandco · Atlasandco · 1079.00
- Supplier Manager Clinic supply 2 · Zuri Boateng Atlasandco · Atlasandco · 1103.00
- Supplier Manager Clinic supply 3 · Kofi Osei Atlasandco · Atlasandco · 1127.00
- Supplier Manager Clinic supply 4 · Ayo Boateng Atlasandco · Atlasandco · 1151.00

### Diary · Atlasandco

Table `b0305_diary`.

- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Supplier Manager Clinic diary 1 · Imani Osei Atlasandco · Atlasandco · 1090.00
- Supplier Manager Clinic diary 2 · Thabo Boateng Atlasandco · Atlasandco · 1114.00
- Supplier Manager Clinic diary 3 · Nia Osei Atlasandco · Atlasandco · 1138.00
- Supplier Manager Clinic diary 4 · Sefu Boateng Atlasandco · Atlasandco · 1162.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Atlasandco Owner | admin@example.com | password | Every book, settings, and users |
| Amara Osei Atlasandco | manager@supplier-manager-clinic.test | password | Money, crew, and suppliers |
| Chika Boateng Atlasandco | staff@supplier-manager-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Supplier Manager Clinic**. The first sample already there is “Supplier Manager Clinic record 1 · Amara Osei Atlasandco · Atlasandco”.
3. The lead checks **Money · Atlasandco** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Supplier Manager Clinic**.
5. The day closes with a line on **Diary · Atlasandco**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Atlasandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Atlasandco uses it for the desk assistant: draft a reply, summarize **Diary · Atlasandco**, or turn a healthcare note into a customer message in the language of Morocco.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Atlasandco uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `ATLA-0305`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Supplier Manager Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Supplier Manager Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Atlasandco in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

