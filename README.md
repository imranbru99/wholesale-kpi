# Vividbarn

Paris is where Vividbarn put Wholesale KPI. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Vividbarn](docs/screenshots/dashboard.svg)

Wholesale KPI is the wholesale desk Vividbarn runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividbarn
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0798`
- Three roles: owner, lead, and floor
- Sample rows that name Vividbarn and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 898 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividbarn uses Wholesale KPI to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0798`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividbarn only.

## Books

### Wholesale KPI

Table `b0798_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale KPI record 1 · Elena Lind Vividbarn · Vividbarn · 802.00
- Wholesale KPI record 2 · Jonas Keller Vividbarn · Vividbarn · 826.00
- Wholesale KPI record 3 · Ines Lind Vividbarn · Vividbarn · 850.00
- Wholesale KPI record 4 · Hugo Keller Vividbarn · Vividbarn · 874.00

### Accounts · Wholesale KPI

Table `b0798_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Wholesale KPI party 1 · Greta Lind Vividbarn · Vividbarn · 813.00
- Wholesale KPI party 2 · Luca Keller Vividbarn · Vividbarn · 837.00
- Wholesale KPI party 3 · Freya Lind Vividbarn · Vividbarn · 861.00
- Wholesale KPI party 4 · Mateo Keller Vividbarn · Vividbarn · 885.00

### Money · Vividbarn

Table `b0798_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)

Sample rows already loaded:

- Wholesale KPI cash 1 · Clara Lind Vividbarn · Vividbarn · 824.00
- Wholesale KPI cash 2 · Soren Keller Vividbarn · Vividbarn · 848.00
- Wholesale KPI cash 3 · Petra Lind Vividbarn · Vividbarn · 872.00
- Wholesale KPI cash 4 · Nolan Keller Vividbarn · Vividbarn · 896.00

### Crew · Paris

Table `b0798_crew`.

- **Station** (`station_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Wholesale KPI crew 1 · Elena Lind Vividbarn · Vividbarn · 835.00
- Wholesale KPI crew 2 · Jonas Keller Vividbarn · Vividbarn · 859.00
- Wholesale KPI crew 3 · Ines Lind Vividbarn · Vividbarn · 883.00
- Wholesale KPI crew 4 · Hugo Keller Vividbarn · Vividbarn · 907.00

### Suppliers · Wholesale KPI

Table `b0798_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Wholesale KPI supply 1 · Greta Lind Vividbarn · Vividbarn · 846.00
- Wholesale KPI supply 2 · Luca Keller Vividbarn · Vividbarn · 870.00
- Wholesale KPI supply 3 · Freya Lind Vividbarn · Vividbarn · 894.00
- Wholesale KPI supply 4 · Mateo Keller Vividbarn · Vividbarn · 918.00

### Diary · Vividbarn

Table `b0798_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Wholesale KPI diary 1 · Clara Lind Vividbarn · Vividbarn · 857.00
- Wholesale KPI diary 2 · Soren Keller Vividbarn · Vividbarn · 881.00
- Wholesale KPI diary 3 · Petra Lind Vividbarn · Vividbarn · 905.00
- Wholesale KPI diary 4 · Nolan Keller Vividbarn · Vividbarn · 929.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividbarn Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Vividbarn | manager@wholesale-kpi.test | password | Money, crew, and suppliers |
| Jonas Keller Vividbarn | staff@wholesale-kpi.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale KPI**. The first sample already there is “Wholesale KPI record 1 · Elena Lind Vividbarn · Vividbarn”.
3. The lead checks **Money · Vividbarn** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Wholesale KPI**.
5. The day closes with a line on **Diary · Vividbarn**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividbarn uses it for the desk assistant: draft a reply, summarize **Diary · Vividbarn**, or turn a wholesale note into a customer message in the language of France.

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

Vividbarn uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `VIVI-0798`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale KPI stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale KPI** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividbarn in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

