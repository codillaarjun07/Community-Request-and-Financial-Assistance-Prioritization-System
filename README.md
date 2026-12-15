# Community Request and Financial Assistance Prioritization System

Local Laravel application for managing community assistance requests, beneficiary review, allotments, distributions, analytics, notifications, and beneficiary self-service views.

## Stack

- PHP 8.2+
- Laravel 12
- Composer
- SQLite for local development
- Vite 7 with the Laravel Vite plugin
- Tailwind CSS 4
- PHPUnit 11
- Native PHP Decision Tree and Random Forest (no Python required)

## Official Development Documentation

- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Laravel Installation](https://laravel.com/docs/12.x/installation)
- [Laravel Routing](https://laravel.com/docs/12.x/routing)
- [Laravel Controllers](https://laravel.com/docs/12.x/controllers)
- [Laravel Blade Templates](https://laravel.com/docs/12.x/blade)
- [Laravel Eloquent ORM](https://laravel.com/docs/12.x/eloquent)
- [Laravel Migrations](https://laravel.com/docs/12.x/migrations)
- [Laravel Testing](https://laravel.com/docs/12.x/testing)
- [Laravel Vite Integration](https://laravel.com/docs/12.x/vite)
- [Vite Documentation](https://vite.dev/guide/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Composer Documentation](https://getcomposer.org/doc/)

## Clone, Install, and Run (Windows Git Bash)

These steps are intended for a **fresh clone** of the repository. The PHP machine-learning component does not require a Python environment.

### Prerequisites

Install Git, PHP 8.2 or newer (with the `pdo_sqlite` and `sqlite3` extensions), Composer 2, Node.js 20.19+ or 22.12+, and npm.

Verify the tools are available:

```bash
git --version
php -v
composer --version
node -v
npm -v
```

### Step 1 - Clone the repository

Open Git Bash in your projects folder:

```bash
git clone https://github.com/codillaarjun07/Community-Request-and-Financial-Assistance-Prioritization-System.git
cd Community-Request-and-Financial-Assistance-Prioritization-System
```

The repository's default branch is `main`.

### Step 2 - Install PHP and frontend dependencies

```bash
composer install
npm install
```

### Step 3 - Configure Laravel and SQLite

```bash
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
```

The supplied `.env.example` already selects `DB_CONNECTION=sqlite`. On a fresh clone, leave `DB_DATABASE` and `DB_URL` unset so Laravel uses `database/database.sqlite`.

The `--seed` flag creates **local development-only sample data** and test accounts. Do not seed real beneficiary databases with the sample data.

### Step 4 - Run the application

Open **two Git Bash terminals** in the cloned project directory.

**Terminal 1 - Start Laravel:**

```bash
php artisan serve
```

**Terminal 2 - Start Vite:**

```bash
npm run dev
```

Keep both terminals open. Visit **http://127.0.0.1:8000** (or the address printed by `php artisan serve`) in your browser.

**Optional one-terminal command:**

```bash
composer run dev
```

This starts the Laravel development server, queue listener, log viewer, and Vite together. Run it **instead of** the two-terminal setup, after installing dependencies.

### Step 5 - Sign in with a development account

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.test` | `password` |
| Staff | `staff@example.test` | `password` |
| Beneficiary | `beneficiary@example.test` | `password` |

These credentials are only for local development and must not be used in production.

### Optional - Run the PHP AI research lab

Sign in with the development Admin account and open **Dashboard > AI Models > ML Research Lab**.

1. Acknowledge the generated/synthetic training data notice.
2. Select **Generate 160 cases & train models** to train both PHP classifiers (40 artificial examples in each priority class).
3. Review the Decision Tree and Random Forest holdout metrics.
4. Select and authorize a model **for research use only**.
5. Run an experimental prediction using an invented household profile.

This lab is restricted to local/testing SQLite environments. Generated examples are **not** real human-verified beneficiary assessments, and the models cannot be used to determine assistance for real applicants.

For command-line experimental training instead:

```bash
php artisan db:seed --class=DemoAiTrainingSeeder
php artisan ai:train-priority --demo
```

Models trained this way still require Admin authorization for research use in the AI Models page.

### Windows PowerShell equivalents

If using PowerShell rather than Git Bash, replace the file-creation commands in Step 3 with:

```powershell
Copy-Item .env.example .env
New-Item -ItemType File database/database.sqlite -Force
php artisan key:generate
php artisan migrate --seed
```

### Useful commands

```bash
php artisan migrate             # Apply new database migrations
php artisan test                # Run PHPUnit tests (SQLite in memory)
npm run build                   # Build frontend assets without the Vite dev server
php artisan optimize:clear      # Clear configuration, route, and view caches
php artisan ai:training-status  # Count independently verified real labels
```

**Local test database reset only (destructive):**

```bash
php artisan migrate:fresh --seed
```

**Warning:** `migrate:fresh --seed` deletes all existing database tables and data. Never use it on real beneficiary data.

### Common setup errors

- **Missing encryption key:** Run `php artisan key:generate`.
- **SQLite database file not found:** Run `touch database/database.sqlite`, confirm `DB_CONNECTION=sqlite`, remove any incorrect `DB_DATABASE` / `DB_URL` settings, then run `php artisan config:clear`.
- **`could not find driver`:** Enable PHP's `pdo_sqlite` and `sqlite3` extensions.
- **Missing `vendor/autoload.php`:** Run `composer install`.
- **Missing Vite manifest:** Run `npm install` and `npm run dev` in a second terminal, or `npm run build`.
- **Old UI after updating:** Run `php artisan view:clear` and hard-refresh the browser.

## Rule-Based AI Beneficiary Suggestions

The existing beneficiary approval and allotment scoring remains **rule-based**. It uses transparent, predefined decision rules to calculate a beneficiary priority score. Phase 2 adds a separate, optional local trained-model recommendation; the original rule-based score is not automatically replaced.

The Rule-Based AI logic lives in `app/Services/AiPrioritizationService.php` and returns a priority score from 0 to 100.

The score is calculated from the application data:

| Factor | Score |
| --- | ---: |
| Monthly income up to PHP 5,000 | +30 |
| Monthly income PHP 5,001 to PHP 10,000 | +20 |
| Monthly income PHP 10,001 to PHP 15,000 | +10 |
| Household size 6 or more | +20 |
| Household size 4 to 5 | +15 |
| Household size 2 to 3 | +10 |
| Classification is PWD, Senior Citizen, or Solo Parent | +20 |
| Employment status is Unemployed | +15 |
| Reason for assistance is provided | +5 |

The final Rule-Based AI score is capped at 100.

Where the score is used:

- Application details show the existing rule-based priority score while staff review the submitted request.
- When an application is approved, the score is saved to the Master List as both `socio_economic_score` and `ai_priority_score`.
- Allotment details use the saved score to sort approved Master List records as `AI-Assisted Beneficiary Candidates`.
- When staff add selected candidates to an allotment, the score is copied to the beneficiary record as `priority_score`.

This Rule-Based AI recommendation is advisory only. Authorized LGU personnel still make the final approval and beneficiary selection decisions.

## Git Author

This repository is configured to use this local Git author name:

```powershell
git config user.name "Arjun Codilla"
```

Current local email:

```powershell
git config user.email "codillaarjun07@gmail.com"
```

## Application Areas

- Public landing page and application form
- Admin and staff dashboard
- Analytics workspace with charts and KPIs
- Application review and approval
- Master list management
- Allotment and beneficiary management
- Distribution and release tracking
- User, settings, audit log, and backup tools
- Beneficiary dashboard, application status, assistance history, release status, notifications, and profile

## PHP-native ML with reviewed operational deployment

Phase 2 includes native PHP CART Decision Tree and Random Forest classifiers. Python, scikit-learn, virtual environments, and `.joblib` files are not used by the new training/inference path. Existing Python model artifacts cannot be loaded by the PHP implementation and must be retrained.

**Real-world training data cannot be manufactured by a seeder.** A valid real training label is an explicit, reasoned assessment of a genuine application that has been independently verified by a different authorized Admin. Existing `@example.test` records and all synthetic/demo applications are excluded.

### Collect real training data

1. Receive actual beneficiary applications and supporting evidence through normal authorized channels, following local privacy and retention rules.
2. Log in as Staff/Admin; on Applications > View, record a priority category and a substantive human rationale under Human Priority Review.
3. Another Admin, not the author of that label, must inspect the real evidence and use **Verify Label for Real ML Training** with a separate rationale.
4. The app then marks the priority label Verified. Existing feature snapshots are included only after independent verification.
5. Use `php artisan ai:training-status` to inspect counts and `php artisan ai:export-real-training` to export private, deidentified JSONL.
6. Once at least 100 distinct independently verified applications cover all four priority categories with at least ten examples per category, run `php artisan ai:train-priority` (without `--demo`).
7. Compare holdout macro-F1, per-class recall, and accuracy. Do not enable operational recommendations until LGU policy owners validate rubric consistency, subgroup fairness, representativeness, and external results.

### Model validation and operational deployment

The training and inference commands use PHP and Laravel Eloquent, with JSON model files stored in `storage/app/private/ml/models`. Training creates **candidate** models only. A candidate cannot predict for real applicants until an Admin reviews independent validation and LGU policy authorization, then explicitly activates it from **Dashboard > AI Models**.

Activation and pause actions are audited, and a new training run does not silently replace an approved model.

Set `AI_ML_ENABLED=true` in the server environment **after governance approval**, then clear cached configuration with `php artisan config:clear`. The Applications page includes an advisory AI section. With no reviewed and active real model, the existing rule-based scoring continues as usual. No ML model prediction approves, rejects, ranks allotment recipients, or transfers funds.

### Admin-controlled machine-learning research lab (local SQLite only)

For an isolated local functionality check:

1. Run `php artisan migrate`, `php artisan serve`, and `npm run dev`.
2. Sign in with the development Admin account and open **Dashboard > AI Models > ML Research Lab**.
3. Acknowledge the generated-data notice and click **Generate 160 Cases and Train PHP Models**. The dataset has 40 artificial examples per priority level, and repeat runs update the fixtures and train a new model version.
4. Compare holdout metrics, select a trained candidate, enter an Admin research approval note, and confirm the research-only acknowledgements.
5. Enter an invented household profile under **Run a hypothetical priority prediction** and review the predicted category and uncalibrated class estimates. The Admin can pause the model at any time.

Research authorization applies **only to artificial-data experiments**, not LGU case verification. Generated labels are never presented as independently verified real training data. The research lab is hidden in production environments and does not change actual applicants, approvals, or allocations.

Equivalent local CLI preparation:

```bash
php artisan db:seed --class=DemoAiTrainingSeeder
php artisan ai:train-priority --demo
```

Research approval is still required before using the resulting model in the lab.

See [Real label collection and audit requirements](docs/php-real-training.md).
