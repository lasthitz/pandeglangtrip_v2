# Milestone verification log

Completed in the project root on 6 October 2026. The existing .git repository and main branch were preserved. All database work used pandeglangtrip_v2; only wisatawan and pengelola roles were created.

| Milestone | Local commit | Changes and checks |
| --- | --- | --- |
| T1 | 293af3f | Laravel 12, Breeze backend in Auth module, ten enabled HMVC modules, Bootstrap/icons/Vite, two registration routes, roles/middleware/redirects. module:list, route:list, view:cache, Composer validation, asset build, FoundationTest: 8 assertions. |
| T2 | 9e8273b | Schema, models, polymorphic relationships, seed users/profile/products/schedules, database-name guard. migrate --seed, migrate:status, model:show Booking, DatabaseTest: 18 assertions. |
| T3 | ff85803 | Landing page, navigation, searchable catalogues, details/schedules/reviews, local SVG placeholders and missing-image fallback. PublicPagesTest: 17 assertions, Blade compilation, routes, asset build, browser layout inspection. |
| T4 | ab08047 | Owner dashboard, product and schedule CRUD, uploads, ownership isolation, quota edits preserving sold seats, booking-record deletion protection. ManagementTest: 76 assertions, routes, Blade compilation, asset build, storage:link. |
| T5 | 7125495 | Booking forms and transaction service; validated available schedules and quantities; server-calculated price; PENDING booking and UNPAID payment; unchanged stock. BookingFlowTest: 44 assertions, routes, Blade compilation. |
| T6 | a8a6321 | Payment-method selection and simulation, row locks and atomic booking/payment/quota updates, success view. PaymentFlowTest: 51 assertions including repeat-payment rejection, last-seat competition, and full rollback after a write failure; routes and Blade compilation. |
| T7 | 11bbffb | Traveler dashboard/history/details, pending cancellation, paid-only reviews and unique review updates. HistoryReviewTest: 74 assertions; ownership, roles, paid-booking proof, deletion guards, routes and Blade compilation. |
| T8 | 212f7c9 | Owner transactions/reports, inclusive booking-date/status/type filters, paid revenue, product counts and best sellers. ReportsTest: 32 assertions; scopes, filter validation, revenue and dashboard summaries, routes and Blade compilation. |
| T9 | T9: final polish and verification | Removed unused Breeze/profile/default UI scaffolding; standardized PHP formatting; independent seeded tests; added real two-process MySQL locking test and upload/schedule tests; fixed current-origin upload URLs and destination schedule time labels; documented setup/demo flow. Final checks below. |

## Final checks

- php artisan route:list: passed, 62 routes; no admin routes.
- php artisan migrate:fresh --seed: passed using pandeglangtrip_v2.
- php artisan test: passed, 39 tests and 383 assertions.
- npm run build: passed.
- npm run dev -- --host 127.0.0.1: started successfully; stopped after verification, and its transient public/hot file was removed to restore compiled-asset mode.
- php artisan serve --host=127.0.0.1 --port=8000: started and used for browser testing.
- php artisan view:cache: passed.
- composer validate --no-check-publish: passed.
- Laravel Pint formatting check: passed.
- git diff --check: passed.
- Two separate PHP processes competed for the last two seats: exactly one committed payment, one was rejected, and quota ended at zero.
- Browser: both seeded accounts logged in and redirected to their own dashboards. Wisatawan created a two-person Pantai Carita booking, paid through simulated DANA, and saved a demo review. Pengelola dashboard/report displayed the resulting Rp 50.000 revenue and two participants.
- Desktop (1280 pixels) and mobile (390 pixels) layouts inspected. Mobile landing, dashboard, navigation, and report pages had no page-wide horizontal overflow.
- The browser demo booking/review remain as optional sample data. The first Pantai Carita schedule has 98 remaining seats after the two-person paid booking.

## Issues resolved

Dependency downloads required network approval. PHP ZIP was enabled only for Composer commands. The modules merge plugin was enabled explicitly and the Composer lockfile refreshed. Git writes and Vite's parent-directory dependency scans required sandbox permission.

The first full test run exposed missing seed fixtures after Breeze's database refresh and unused profile scaffold tests. Tests now seed fixtures independently; the unused profile/account-deletion scaffold was removed. A booking-history view accidentally included in scaffold cleanup was restored before rerunning the full suite. All final checks pass.
