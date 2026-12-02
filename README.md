# Oaklane

Open Oaklane when the shop in Stockholm needs Purchase Order Retail handled beside payroll, vendors, and the week's cash.

![Dashboard of Oaklane](docs/screenshots/dashboard.svg)

Purchase Order Retail is the retail desk Oaklane runs in Stockholm, Sweden. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SEK. Tax is seeded as Moms at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Oaklane
- Admin at `/admin` with a dashboard that counts every book in SEK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `OAKL-0021`
- Three roles: owner, lead, and floor
- Sample rows that name Oaklane and are not the rows of another app
- Chat on the public site
- Sweden profile: SEK, Moms 25%, timezone Europe/Stockholm, locale sv_SE, address 121 Drottninggatan
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Oaklane uses Purchase Order Retail to keep the day's work in Stockholm: the main record, the people who pay, the money in SEK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Moms, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `OAKL-0021`

This copy is seeded for Sweden (SEK, Moms 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Oaklane only.

## Books

### Purchase Order Retail

Table `b0021_record`.

- **Purchase order number** (`po_number`, string)
- **Vendor** (`vendor_name`, string)
- **Needed by** (`needed_by`, date)
- **Lines** (`line_count`, int)
- **Owner** (`owner_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Purchase Order Retail record 1 · Elena Berg · Oaklane · 439.00
- Purchase Order Retail record 2 · Jonas Rossi · Oaklane · 463.00
- Purchase Order Retail record 3 · Ines Berg · Oaklane · 487.00
- Purchase Order Retail record 4 · Hugo Rossi · Oaklane · 511.00

### Accounts · Purchase Order Retail

Table `b0021_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Purchase Order Retail party 1 · Greta Berg · Oaklane · 450.00
- Purchase Order Retail party 2 · Luca Rossi · Oaklane · 474.00
- Purchase Order Retail party 3 · Freya Berg · Oaklane · 498.00
- Purchase Order Retail party 4 · Mateo Rossi · Oaklane · 522.00

### Money · Oaklane

Table `b0021_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Purchase Order Retail cash 1 · Clara Berg · Oaklane · 461.00
- Purchase Order Retail cash 2 · Soren Rossi · Oaklane · 485.00
- Purchase Order Retail cash 3 · Petra Berg · Oaklane · 509.00
- Purchase Order Retail cash 4 · Nolan Rossi · Oaklane · 533.00

### Crew · Stockholm

Table `b0021_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Purchase Order Retail crew 1 · Elena Berg Oaklane · Oaklane · 472.00
- Purchase Order Retail crew 2 · Jonas Rossi Oaklane · Oaklane · 496.00
- Purchase Order Retail crew 3 · Ines Berg Oaklane · Oaklane · 520.00
- Purchase Order Retail crew 4 · Hugo Rossi Oaklane · Oaklane · 544.00

### Suppliers · Purchase Order Retail

Table `b0021_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Purchase Order Retail supply 1 · Greta Berg Oaklane · Oaklane · 483.00
- Purchase Order Retail supply 2 · Luca Rossi Oaklane · Oaklane · 507.00
- Purchase Order Retail supply 3 · Freya Berg Oaklane · Oaklane · 531.00
- Purchase Order Retail supply 4 · Mateo Rossi Oaklane · Oaklane · 555.00

### Diary · Oaklane

Table `b0021_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Purchase Order Retail diary 1 · Clara Berg Oaklane · Oaklane · 494.00
- Purchase Order Retail diary 2 · Soren Rossi Oaklane · Oaklane · 518.00
- Purchase Order Retail diary 3 · Petra Berg Oaklane · Oaklane · 542.00
- Purchase Order Retail diary 4 · Nolan Rossi Oaklane · Oaklane · 566.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Oaklane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Oaklane | manager@purchase-order-retail.test | password | Money, crew, and suppliers |
| Jonas Rossi Oaklane | staff@purchase-order-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Purchase Order Retail**. The first sample already there is “Purchase Order Retail record 1 · Elena Berg · Oaklane”.
3. The lead checks **Money · Oaklane** and marks what was paid.
4. Crew changes go on **Crew · Stockholm**. Supplier changes go on **Suppliers · Purchase Order Retail**.
5. The day closes with a line on **Diary · Oaklane**.
6. Settings is where the owner changes the logo, the Sweden tax, or the SEK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Oaklane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Oaklane uses it for the desk assistant: draft a reply, summarize **Diary · Oaklane**, or turn a retail note into a customer message in the language of Sweden.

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

Oaklane uses it when a SEK document has to print in the script Stockholm actually uses. An invoice prefix `OAKL-0021`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Purchase Order Retail stay readable in the local script. A post, a knowledge article, or a record title from **Purchase Order Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Oaklane in Stockholm
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in SEK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sweden and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

