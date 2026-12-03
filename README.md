# Anchorandco

Anchorandco's Clinic Integration is the healthcare record: a customer, a job, a price, and the person who did the work.

![Dashboard of Anchorandco](docs/screenshots/dashboard.svg)

Clinic Integration is the healthcare desk Anchorandco runs in Colombo, Sri Lanka. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in LKR. Tax is seeded as VAT at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Anchorandco
- Admin at `/admin` with a dashboard that counts every book in LKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ANCH-0327`
- Three roles: owner, lead, and floor
- Sample rows that name Anchorandco and are not the rows of another app
- Chat on the public site
- Sri Lanka profile: LKR, VAT 18%, timezone Asia/Colombo, locale en_LK, address 427 Galle Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Anchorandco uses Clinic Integration to keep the day's work in Colombo: the main record, the people who pay, the money in LKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ANCH-0327`

This copy is seeded for Sri Lanka (LKR, VAT 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Anchorandco only.

## Books

### Clinic Integration

Table `b0327_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Clinic Integration record 1 · Amina Sultana Anchorandco · Anchorandco · 1453.00
- Clinic Integration record 2 · Yusuf Hossain Anchorandco · Anchorandco · 1477.00
- Clinic Integration record 3 · Noor Sultana Anchorandco · Anchorandco · 1501.00
- Clinic Integration record 4 · Farid Hossain Anchorandco · Anchorandco · 1525.00

### Accounts · Clinic Integration

Table `b0327_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Clinic Integration party 1 · Hana Sultana Anchorandco · Anchorandco · 1464.00
- Clinic Integration party 2 · Imran Hossain Anchorandco · Anchorandco · 1488.00
- Clinic Integration party 3 · Sadia Sultana Anchorandco · Anchorandco · 1512.00
- Clinic Integration party 4 · Rahim Hossain Anchorandco · Anchorandco · 1536.00

### Money · Anchorandco

Table `b0327_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)

Sample rows already loaded:

- Clinic Integration cash 1 · Lamia Sultana Anchorandco · Anchorandco · 1475.00
- Clinic Integration cash 2 · Kabir Hossain Anchorandco · Anchorandco · 1499.00
- Clinic Integration cash 3 · Nusrat Sultana Anchorandco · Anchorandco · 1523.00
- Clinic Integration cash 4 · Tariq Hossain Anchorandco · Anchorandco · 1547.00

### Crew · Colombo

Table `b0327_crew`.

- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Clinic Integration crew 1 · Amina Sultana Anchorandco · Anchorandco · 1486.00
- Clinic Integration crew 2 · Yusuf Hossain Anchorandco · Anchorandco · 1510.00
- Clinic Integration crew 3 · Noor Sultana Anchorandco · Anchorandco · 1534.00
- Clinic Integration crew 4 · Farid Hossain Anchorandco · Anchorandco · 1558.00

### Suppliers · Clinic Integration

Table `b0327_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Clinic Integration supply 1 · Hana Sultana Anchorandco · Anchorandco · 1497.00
- Clinic Integration supply 2 · Imran Hossain Anchorandco · Anchorandco · 1521.00
- Clinic Integration supply 3 · Sadia Sultana Anchorandco · Anchorandco · 1545.00
- Clinic Integration supply 4 · Rahim Hossain Anchorandco · Anchorandco · 1569.00

### Diary · Anchorandco

Table `b0327_diary`.

- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Clinic Integration diary 1 · Lamia Sultana Anchorandco · Anchorandco · 1508.00
- Clinic Integration diary 2 · Kabir Hossain Anchorandco · Anchorandco · 1532.00
- Clinic Integration diary 3 · Nusrat Sultana Anchorandco · Anchorandco · 1556.00
- Clinic Integration diary 4 · Tariq Hossain Anchorandco · Anchorandco · 1580.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Anchorandco Owner | admin@example.com | password | Every book, settings, and users |
| Amina Sultana Anchorandco | manager@clinic-integration.test | password | Money, crew, and suppliers |
| Yusuf Hossain Anchorandco | staff@clinic-integration.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Integration**. The first sample already there is “Clinic Integration record 1 · Amina Sultana Anchorandco · Anchorandco”.
3. The lead checks **Money · Anchorandco** and marks what was paid.
4. Crew changes go on **Crew · Colombo**. Supplier changes go on **Suppliers · Clinic Integration**.
5. The day closes with a line on **Diary · Anchorandco**.
6. Settings is where the owner changes the logo, the Sri Lanka tax, or the LKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Anchorandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Anchorandco uses it for the desk assistant: draft a reply, summarize **Diary · Anchorandco**, or turn a healthcare note into a customer message in the language of Sri Lanka.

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

Anchorandco uses it when a LKR document has to print in the script Colombo actually uses. An invoice prefix `ANCH-0327`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Integration stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Integration** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Anchorandco in Colombo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in LKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sri Lanka and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

