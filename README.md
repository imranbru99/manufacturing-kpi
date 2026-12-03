# Quarryhouse

Manufacturing KPI is the operating desk Quarryhouse uses in Sao Paulo for manufacturing work: customers, stock, money, and the people on the plant.

![Dashboard of Quarryhouse](docs/screenshots/dashboard.svg)

Manufacturing KPI is the manufacturing desk Quarryhouse runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarryhouse
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0193`
- Three roles: owner, lead, and floor
- Sample rows that name Quarryhouse and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 293 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarryhouse uses Manufacturing KPI to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0193`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarryhouse only.

## Books

### Manufacturing KPI

Table `b0193_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Manufacturing KPI record 1 · Mateo Ibarra Quarryhouse · Quarryhouse · 3707.00
- Manufacturing KPI record 2 · Sofia Fernandes Quarryhouse · Quarryhouse · 3731.00
- Manufacturing KPI record 3 · Camila Ibarra Quarryhouse · Quarryhouse · 3755.00
- Manufacturing KPI record 4 · Andre Fernandes Quarryhouse · Quarryhouse · 3779.00

### Accounts · Manufacturing KPI

Table `b0193_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Manufacturing KPI party 1 · Lucia Ibarra Quarryhouse · Quarryhouse · 3718.00
- Manufacturing KPI party 2 · Diego Fernandes Quarryhouse · Quarryhouse · 3742.00
- Manufacturing KPI party 3 · Valentina Ibarra Quarryhouse · Quarryhouse · 3766.00
- Manufacturing KPI party 4 · Noah Fernandes Quarryhouse · Quarryhouse · 3790.00

### Money · Quarryhouse

Table `b0193_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Manufacturing KPI cash 1 · Isabella Ibarra Quarryhouse · Quarryhouse · 3729.00
- Manufacturing KPI cash 2 · Leo Fernandes Quarryhouse · Quarryhouse · 3753.00
- Manufacturing KPI cash 3 · Maya Ibarra Quarryhouse · Quarryhouse · 3777.00
- Manufacturing KPI cash 4 · Owen Fernandes Quarryhouse · Quarryhouse · 3801.00

### Crew · Sao Paulo

Table `b0193_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Manufacturing KPI crew 1 · Mateo Ibarra Quarryhouse · Quarryhouse · 3740.00
- Manufacturing KPI crew 2 · Sofia Fernandes Quarryhouse · Quarryhouse · 3764.00
- Manufacturing KPI crew 3 · Camila Ibarra Quarryhouse · Quarryhouse · 3788.00
- Manufacturing KPI crew 4 · Andre Fernandes Quarryhouse · Quarryhouse · 3812.00

### Suppliers · Manufacturing KPI

Table `b0193_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Manufacturing KPI supply 1 · Lucia Ibarra Quarryhouse · Quarryhouse · 3751.00
- Manufacturing KPI supply 2 · Diego Fernandes Quarryhouse · Quarryhouse · 3775.00
- Manufacturing KPI supply 3 · Valentina Ibarra Quarryhouse · Quarryhouse · 3799.00
- Manufacturing KPI supply 4 · Noah Fernandes Quarryhouse · Quarryhouse · 3823.00

### Diary · Quarryhouse

Table `b0193_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing KPI diary 1 · Isabella Ibarra Quarryhouse · Quarryhouse · 3762.00
- Manufacturing KPI diary 2 · Leo Fernandes Quarryhouse · Quarryhouse · 3786.00
- Manufacturing KPI diary 3 · Maya Ibarra Quarryhouse · Quarryhouse · 3810.00
- Manufacturing KPI diary 4 · Owen Fernandes Quarryhouse · Quarryhouse · 3834.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarryhouse Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Ibarra Quarryhouse | manager@manufacturing-kpi.test | password | Money, crew, and suppliers |
| Sofia Fernandes Quarryhouse | staff@manufacturing-kpi.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing KPI**. The first sample already there is “Manufacturing KPI record 1 · Mateo Ibarra Quarryhouse · Quarryhouse”.
3. The lead checks **Money · Quarryhouse** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Manufacturing KPI**.
5. The day closes with a line on **Diary · Quarryhouse**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarryhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarryhouse uses it for the desk assistant: draft a reply, summarize **Diary · Quarryhouse**, or turn a manufacturing note into a customer message in the language of Brazil.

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

Quarryhouse uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `QUAR-0193`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing KPI stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing KPI** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarryhouse in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

