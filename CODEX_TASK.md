You are working in a local empty project folder: `pandeglangtrip_v2`.

Build a complete Laravel web application from scratch named **PandeglangTrip**.

Important local environment:
- PHP 8.2.12
- Composer 2.8.11
- Node 22.19.0
- npm 10.9.3
- Database already exists: `pandeglangtrip_v2`
- MySQL/MariaDB via XAMPP
- This project is local only, not connected to GitHub yet
- Git is already initialized locally on branch `main`
- If current directory contains only `.git`, do not create a nested Laravel folder. Create Laravel in a temporary folder if necessary, then move the generated Laravel files into the current root while preserving `.git`.

Main objective:
Create a modern Laravel 12 HMVC Modules application for tourism booking called **PandeglangTrip** with 2 roles only:
1. `wisatawan`
2. `pengelola`

Do not create an admin role. There is no admin approval system.

Tech stack:
- Laravel 12
- Laravel Breeze for authentication backend
- `nwidart/laravel-modules` for HMVC modules
- Blade templates
- Bootstrap 5
- Bootstrap Icons
- Custom CSS for a modern travel-booking UI
- MySQL/MariaDB
- Vite

UI requirements:
- Do not use the default Laravel-looking template as the final UI.
- Build a modern travel-booking look:
  - hero section
  - modern destination/tour cards
  - rounded cards
  - soft shadows
  - clean navigation
  - modern forms
  - responsive layout
  - pengelola dashboard with sidebar, topbar, statistic cards, tables, filters
- Use local placeholder images only. Do not depend on external image URLs.
- Create placeholder files/fallback references under `public/images/placeholders`.
- If uploaded image is missing, show default placeholder image.

Architecture requirements:
Use HMVC modules for controllers/routes/views. Main Eloquent models may stay in `app/Models` to keep relationships simple.

Create these modules:
- `Public`
- `Auth`
- `Wisatawan`
- `Pengelola`
- `Destinations`
- `Tours`
- `Bookings`
- `Payments`
- `Reviews`
- `Reports`

Roles and access:
- Guests can view homepage, destination list/detail, tour list/detail, login, register wisatawan, and register pengelola.
- Guests cannot book, pay, review, access history, or access pengelola dashboard.
- `wisatawan` can:
  - login
  - browse destinations and tours
  - book destination tickets
  - book tour packages
  - pay using simulated payment
  - view booking history
  - view booking detail
  - give/update review only after a paid booking
- `pengelola` can:
  - register as pengelola
  - login
  - access pengelola dashboard
  - CRUD destination tickets they own
  - CRUD destination ticket schedules they own
  - CRUD tour packages they own
  - CRUD tour schedules they own
  - view transactions only for their own products
  - view booking reports only for their own products
- `wisatawan` must not access pengelola dashboard.
- `pengelola` must not access wisatawan-only booking/history pages unless intentionally browsing public pages.
- Scope all pengelola data by `owner_id`.

Authentication:
- Install Laravel Breeze.
- Modify auth flow to support two registration pages:
  - normal wisatawan registration
  - pengelola registration
- Pengelola registration should directly activate the account because there is no admin approval.
- Use role values exactly:
  - `wisatawan`
  - `pengelola`
- After login:
  - wisatawan redirects to `/dashboard`
  - pengelola redirects to `/pengelola/dashboard`
- Make login/register UI modern, not default Breeze-looking.

Database tables:
Create migrations and models for:

1. `users`
Add/ensure:
- `id`
- `name`
- `email`
- `password`
- `role` enum/string: `wisatawan`, `pengelola`
- `phone` nullable
- `address` nullable
- timestamps

2. `pengelola_profiles`
- `id`
- `user_id`
- `business_name`
- `phone`
- `address`
- `description`
- timestamps

3. `destination_tickets`
- `id`
- `owner_id` references users
- `name`
- `description`
- `location`
- `price`
- `image_path` nullable
- `is_active` boolean default true
- timestamps

4. `destination_ticket_schedules`
- `id`
- `destination_ticket_id`
- `visit_date`
- `open_time`
- `close_time`
- `quota`
- `remaining_quota`
- `is_active` boolean default true
- timestamps

5. `tour_packages`
- `id`
- `owner_id` references users
- `name`
- `description`
- `price`
- `duration`
- `guide_name`
- `itinerary` long text
- `image_path` nullable
- `is_active` boolean default true
- timestamps

6. `tour_schedules`
- `id`
- `tour_package_id`
- `start_date`
- `end_date`
- `departure_time`
- `quota`
- `remaining_quota`
- `is_active` boolean default true
- timestamps

7. `bookings`
- `id`
- `booking_code` unique
- `user_id` references users
- `bookable_type`
- `bookable_id`
- `schedule_type`
- `schedule_id`
- `quantity`
- `total_price`
- `status` enum/string: `PENDING`, `PAID`, `CANCELLED`
- timestamps

8. `payments`
- `id`
- `booking_id`
- `payment_method` enum/string: `QRIS`, `DANA`, `OVO`, `GOPAY`, `TRANSFER_BANK`
- `amount`
- `status` enum/string: `UNPAID`, `PAID`, `FAILED`
- `paid_at` nullable
- timestamps

9. `reviews`
- `id`
- `user_id`
- `reviewable_type`
- `reviewable_id`
- `rating` integer 1-5
- `comment` text nullable
- timestamps
- unique constraint so one user can only review one item once

Relationships:
- User has many destination tickets as owner.
- User has many tour packages as owner.
- User has one pengelola profile.
- User has many bookings.
- DestinationTicket belongs to owner User.
- DestinationTicket has many DestinationTicketSchedule.
- TourPackage belongs to owner User.
- TourPackage has many TourSchedule.
- Booking belongs to User.
- Booking morphs to either DestinationTicket or TourPackage through `bookable`.
- Booking references either DestinationTicketSchedule or TourSchedule through schedule fields.
- Booking has one Payment.
- Review morphs to either DestinationTicket or TourPackage.

Stock and booking rules:
- Stock must be based on schedules, not on product master data.
- `remaining_quota` must decrease only after payment succeeds.
- User cannot book if requested quantity is greater than `remaining_quota`.
- User cannot pay if booking is already PAID or CANCELLED.
- Payment confirmation must use a database transaction:
  - set payment status to PAID
  - set booking status to PAID
  - decrease schedule `remaining_quota`
- If any step fails, rollback everything.
- Use row locking or safe update logic where appropriate to prevent quota issues.

Payment:
Implement simulated payment, but it must work properly:
- Booking is created as `PENDING`.
- Payment is created as `UNPAID`.
- User sees payment page.
- User chooses payment method.
- User clicks “Konfirmasi Pembayaran”.
- Then booking becomes `PAID`, payment becomes `PAID`, `paid_at` is set, and schedule stock decreases.
- After payment success, show success page/detail.

Public pages:
- `/`
  - modern landing page
  - hero section
  - featured destinations
  - featured tour packages
  - CTA for wisatawan and pengelola
- `/destinations`
  - list active destination tickets with available schedules/stock summary
- `/destinations/{id}`
  - detail destination
  - schedules list
  - booking form for logged-in wisatawan
- `/tours`
  - list active tour packages with schedule/stock summary
- `/tours/{id}`
  - detail tour
  - itinerary
  - guide
  - schedules list
  - booking form for logged-in wisatawan

Wisatawan pages:
- `/dashboard`
  - wisatawan dashboard summary
- `/bookings`
  - booking history
- `/bookings/{booking}`
  - booking detail
  - payment status
  - review form if booking is PAID
- Booking flow:
  - POST booking destination
  - POST booking tour
  - redirect to payment page

Pengelola pages:
- `/pengelola/dashboard`
  - total destination tickets
  - total tour packages
  - total bookings
  - total revenue from PAID bookings
  - recent transactions
- `/pengelola/destinations`
  - CRUD destination tickets
- `/pengelola/destinations/{id}/schedules`
  - CRUD schedules for a destination ticket
- `/pengelola/tours`
  - CRUD tour packages
- `/pengelola/tours/{id}/schedules`
  - CRUD schedules for a tour package
- `/pengelola/transactions`
  - list all bookings/payments related only to this pengelola’s products
  - filter by date/status/type
- `/pengelola/reports`
  - report page with start date/end date filter
  - total bookings
  - total revenue
  - ticket bookings count
  - tour bookings count
  - best-selling products
  - transaction table

Review rules:
- Only wisatawan with PAID booking for an item can review it.
- One user can only have one review per item.
- If review exists, update it.
- Display reviews on public detail pages.

Seeder:
Create seeders for:
- one wisatawan:
  - email: `wisatawan@example.com`
  - password: `password`
  - role: `wisatawan`
- one pengelola:
  - email: `pengelola@example.com`
  - password: `password`
  - role: `pengelola`
  - pengelola profile filled
- 2 destination tickets owned by pengelola
- schedules for each destination ticket
- 2 tour packages owned by pengelola
- schedules for each tour package
- optional sample paid booking and review if helpful

Validation:
- Add form validation for all create/update actions.
- Price, quota, quantity must be numeric and positive.
- Dates must be valid.
- `remaining_quota` should initialize from `quota` when creating schedules.
- On update schedule, do not accidentally make remaining quota invalid.

Security:
- Use middleware for roles.
- Prevent pengelola from editing/deleting products they do not own.
- Prevent wisatawan from viewing other users’ booking details.
- Use CSRF protection.
- Do not store plain-text passwords.

Routes:
Use module route files where appropriate.
Keep route names clean and consistent.
Avoid route conflicts.
Use resource routes where it makes sense.

Implementation milestones:
Work through these milestones in order. After each milestone, run the relevant checks and commit locally.

Milestone 1:
- Install Laravel 12 in current folder
- Configure `.env` for database `pandeglangtrip_v2`
- Install Laravel Breeze
- Install and configure `nwidart/laravel-modules`
- Create base modules
- Setup Bootstrap 5, Bootstrap Icons, custom CSS
- Setup auth role field and role middleware
- Setup redirect by role
- Commit: `T1: setup Laravel modules auth and roles`

Milestone 2:
- Create all migrations, models, relationships, and seeders
- Run migrations and seeders
- Verify seed users can exist
- Commit: `T2: database models relationships and seeders`

Milestone 3:
- Build modern public layout, navigation, landing page, destination list/detail, tour list/detail
- Add placeholder images/fallbacks
- Commit: `T3: public travel pages and modern UI`

Milestone 4:
- Build pengelola dashboard
- Build CRUD destination tickets
- Build CRUD destination schedules
- Build CRUD tour packages
- Build CRUD tour schedules
- Scope all by owner_id
- Commit: `T4: pengelola product and schedule management`

Milestone 5:
- Build wisatawan booking flow for destination and tour
- Validate stock before booking
- Create PENDING booking and UNPAID payment
- Commit: `T5: wisatawan booking flow`

Milestone 6:
- Build simulated payment flow
- Payment confirmation must update booking/payment/remaining_quota in a transaction
- Add payment success/detail page
- Commit: `T6: simulated payment and quota update`

Milestone 7:
- Build booking history, booking detail, reviews
- Enforce review only after PAID booking
- Commit: `T7: booking history and reviews`

Milestone 8:
- Build pengelola transactions and reports
- Add filters and revenue summaries
- Commit: `T8: pengelola transactions and reports`

Milestone 9:
- Final UI polish
- Fix bugs
- Run:
  - `php artisan route:list`
  - `php artisan migrate:fresh --seed`
  - `php artisan test` if tests exist
  - `npm run build`
- Commit: `T9: final polish and verification`

Important workflow:
- Do not stop after only generating partial files. Complete the full application across all milestones.
- Ask for approval only when the environment requires it for shell commands or file writes.
- Do not delete existing `.git`.
- Do not touch any database except `pandeglangtrip_v2`.
- Do not use admin role.
- Do not use external images.
- Do not create nested Laravel project folder.
- After each milestone, summarize what changed, commands run, and any issues.
- If a command fails, fix the issue and rerun it.
- Keep the code clean, consistent, and easy to demo.

Additional execution rules:

Before writing code, first inspect the current folder and confirm whether it is empty except for `.git` and `CODEX_TASK.md`.

Do not rush implementation. For each milestone:
1. Briefly plan the files that will be created or modified.
2. Implement the milestone.
3. Run the related commands/checks.
4. Fix errors before moving to the next milestone.
5. Commit the milestone locally.

Acceptance criteria:
- The app must run with `php artisan serve`.
- Frontend assets must run with `npm run dev` and build with `npm run build`.
- `php artisan migrate:fresh --seed` must complete successfully.
- Login must work for:
  - `wisatawan@example.com` / `password`
  - `pengelola@example.com` / `password`
- Wisatawan must be able to create a booking and complete simulated payment.
- After payment succeeds:
  - booking status becomes `PAID`
  - payment status becomes `PAID`
  - `paid_at` is filled
  - schedule `remaining_quota` decreases
- Pengelola must only see their own tickets, tours, schedules, transactions, and reports.
- Guest users must not be able to book, pay, review, or access dashboards.
- No admin role or admin routes should be created.
- Do not use external image URLs. Use local placeholders only.
- Keep the UI modern and responsive, not default Laravel Breeze style.

If there is a conflict between speed and correctness, prioritize correctness.