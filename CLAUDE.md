# CLAUDE.md — laravel-nps

## Package Identity
- **Composer**: `multek/laravel-nps`
- **Namespace**: `Multek\Nps`
- **Config**: `config/nps.php`
- **Publish tags**: `nps-config`, `nps-migrations`

## Architecture
Simple NPS (Net Promoter Score) package. Surveys table for campaign tracking, responses for scores, dismissals for "don't be annoying" logic.

- `NpsManager` (singleton) is the Facade backing — handles `currentSurvey()`, `forUser()`, `respond()`, `score()`, `stats()`
- `HasNpsResponses` trait on User model — `canAnswerNps()`, `answerNps()`, `dismissNps()`
- `NpsCalculator` — static helper for NPS math
- Routes are disabled by default (`routes_enabled => false`), designed for Inertia sharing

## Commands
```bash
composer install
vendor/bin/pest          # Run tests
vendor/bin/pint --test   # Check code style
vendor/bin/pint          # Fix code style
```

## Conventions
- PHP ^8.2, Laravel ^11.0|^12.0
- Pest v3 + Orchestra Testbench for testing
- Laravel Pint for code style
- Models use `$guarded = []`
- Events dispatched on response submit and survey dismissal
