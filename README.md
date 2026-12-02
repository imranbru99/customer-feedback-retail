# Boldlane

For retail in Paris, Boldlane uses Customer Feedback Retail instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Boldlane](docs/screenshots/dashboard.svg)

Customer Feedback Retail is the retail desk Boldlane runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldlane
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0016`
- Three roles: owner, lead, and floor
- Sample rows that name Boldlane and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 116 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldlane uses Customer Feedback Retail to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0016`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldlane only.

## Books

### Customer Feedback Retail

Table `b0016_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Customer Feedback Retail record 1 · Elena Rossi · Boldlane · 344.00
- Customer Feedback Retail record 2 · Jonas Berg · Boldlane · 368.00
- Customer Feedback Retail record 3 · Ines Rossi · Boldlane · 392.00
- Customer Feedback Retail record 4 · Hugo Berg · Boldlane · 416.00

### Accounts · Customer Feedback Retail

Table `b0016_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Priority** (`priority_band`, select)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Customer Feedback Retail party 1 · Greta Rossi · Boldlane · 355.00
- Customer Feedback Retail party 2 · Luca Berg · Boldlane · 379.00
- Customer Feedback Retail party 3 · Freya Rossi · Boldlane · 403.00
- Customer Feedback Retail party 4 · Mateo Berg · Boldlane · 427.00

### Money · Boldlane

Table `b0016_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Customer Feedback Retail cash 1 · Clara Rossi · Boldlane · 366.00
- Customer Feedback Retail cash 2 · Soren Berg · Boldlane · 390.00
- Customer Feedback Retail cash 3 · Petra Rossi · Boldlane · 414.00
- Customer Feedback Retail cash 4 · Nolan Berg · Boldlane · 438.00

### Crew · Paris

Table `b0016_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Customer Feedback Retail crew 1 · Elena Rossi Boldlane · Boldlane · 377.00
- Customer Feedback Retail crew 2 · Jonas Berg Boldlane · Boldlane · 401.00
- Customer Feedback Retail crew 3 · Ines Rossi Boldlane · Boldlane · 425.00
- Customer Feedback Retail crew 4 · Hugo Berg Boldlane · Boldlane · 449.00

### Suppliers · Customer Feedback Retail

Table `b0016_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Customer Feedback Retail supply 1 · Greta Rossi Boldlane · Boldlane · 388.00
- Customer Feedback Retail supply 2 · Luca Berg Boldlane · Boldlane · 412.00
- Customer Feedback Retail supply 3 · Freya Rossi Boldlane · Boldlane · 436.00
- Customer Feedback Retail supply 4 · Mateo Berg Boldlane · Boldlane · 460.00

### Diary · Boldlane

Table `b0016_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Customer Feedback Retail diary 1 · Clara Rossi Boldlane · Boldlane · 399.00
- Customer Feedback Retail diary 2 · Soren Berg Boldlane · Boldlane · 423.00
- Customer Feedback Retail diary 3 · Petra Rossi Boldlane · Boldlane · 447.00
- Customer Feedback Retail diary 4 · Nolan Berg Boldlane · Boldlane · 471.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldlane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Boldlane | manager@customer-feedback-retail.test | password | Money, crew, and suppliers |
| Jonas Berg Boldlane | staff@customer-feedback-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Feedback Retail**. The first sample already there is “Customer Feedback Retail record 1 · Elena Rossi · Boldlane”.
3. The lead checks **Money · Boldlane** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Customer Feedback Retail**.
5. The day closes with a line on **Diary · Boldlane**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldlane uses it for the desk assistant: draft a reply, summarize **Diary · Boldlane**, or turn a retail note into a customer message in the language of France.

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

Boldlane uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `BOLD-0016`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Feedback Retail stay readable in the local script. A post, a knowledge article, or a record title from **Customer Feedback Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldlane in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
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

