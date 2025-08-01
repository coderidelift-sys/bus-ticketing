# TODO LIST - MVP SISTEM PEMESANAN TIKET BUS

## STATUS TRACKING
- ✅ = Selesai
- 🔄 = Sedang Dikerjakan  
- ❌ = Belum Dikerjakan
- ⚠️ = Perlu Review

---

## FASE 1: DATABASE & MODELS (PRIORITAS TINGGI)

### Database Migrations
- ✅ Create migration: terminals table
- ✅ Create migration: armadas table  
- ✅ Create migration: routes table
- ✅ Create migration: schedules table
- ✅ Create migration: bookings table
- ✅ Create migration: booked_seats table
- ✅ Create migration: payments table
- ✅ Create migration: tickets table
- ✅ Create migration: cancellations table
- ✅ Create migration: reschedules table
- ✅ Update migration: users table (add role enum)

### Eloquent Models
- ✅ Create model: Terminal
- ✅ Create model: Armada  
- ✅ Create model: Route
- ✅ Create model: Schedule
- ✅ Create model: Booking
- ✅ Create model: BookedSeat
- ✅ Create model: Payment
- ✅ Create model: Ticket
- ✅ Create model: Cancellation
- ✅ Create model: Reschedule
- ✅ Update model: User (add relationships)

### Model Relationships
- ✅ Setup all Eloquent relationships between models

---

## FASE 2: AUTHENTICATION & AUTHORIZATION

- ❌ Configure Laravel Breeze with role-based access
- ❌ Create middleware: CheckRole
- ❌ Setup route groups by role (user, admin, owner)
- ❌ Create custom login redirect logic

### Authorization
- ❌ Define policies for each model
- ❌ Setup Spatie Permission package
- ❌ Create role and permission seeders

---

## FASE 3: CORE CONTROLLERS & ROUTES

### User Controllers
- ❌ ScheduleController (search, show)
- ❌ BookingController (create, store, show, index)
- ❌ PaymentController (store, upload proof)
- ❌ CancellationController (create, store)
- ❌ RescheduleController (create, store)

### Admin Controllers  
- ❌ Admin\TerminalController (CRUD)
- ❌ Admin\ArmadaController (CRUD)
- ❌ Admin\RouteController (CRUD)
- ❌ Admin\ScheduleController (CRUD)
- ❌ Admin\BookingManagementController
- ❌ Admin\PaymentVerificationController
- ❌ Admin\CancellationManagementController
- ❌ Admin\RescheduleManagementController
- ❌ Admin\ReportController

### Owner Controllers
- ❌ Owner\DashboardController
- ❌ Owner\ReportController

### Routes Setup
- ❌ Define web.php routes with proper middleware
- ❌ Group routes by role and middleware

---

## FASE 4: BLADE VIEWS & UI

### Layout & Components
- ❌ Create main layout: app.blade.php
- ❌ Create admin layout: admin.blade.php  
- ❌ Create owner layout: owner.blade.php
- ❌ Create components: navigation, sidebar, alerts

### User Views
- ❌ schedules/search.blade.php (form pencarian)
- ❌ schedules/results.blade.php (hasil pencarian)
- ❌ schedules/show.blade.php (detail jadwal & pilih kursi)
- ❌ bookings/create.blade.php (form pemesanan)
- ❌ bookings/show.blade.php (detail pemesanan)
- ❌ bookings/index.blade.php (riwayat pemesanan)
- ❌ payments/create.blade.php (form pembayaran)
- ❌ tickets/show.blade.php (tampil tiket dengan QR)

### Admin Views
- ❌ admin/dashboard.blade.php
- ❌ admin/terminals/ (index, create, edit)
- ❌ admin/armadas/ (index, create, edit)
- ❌ admin/routes/ (index, create, edit)  
- ❌ admin/schedules/ (index, create, edit)
- ❌ admin/bookings/ (index, show)
- ❌ admin/payments/ (verification views)
- ❌ admin/reports/ (various report views)

### Owner Views
- ❌ owner/dashboard.blade.php
- ❌ owner/reports/ (strategic report views)

---

## FASE 5: BUSINESS LOGIC & FEATURES

### Core Features
- ❌ Schedule search with filters
- ❌ Seat selection logic
- ❌ Booking creation process
- ❌ Payment upload & verification
- ❌ QR Code generation for tickets
- ❌ Cancellation request process
- ❌ Reschedule request process

### File Upload
- ❌ Configure storage for payment proofs
- ❌ Image validation and processing
- ❌ QR Code generation and storage

### Notifications
- ❌ Email notifications for booking status
- ❌ Admin notification system
- ❌ User dashboard notifications

---

## FASE 6: VALIDATION & SECURITY

### Form Validation
- ❌ Create Form Request classes for all forms
- ❌ Client-side validation (basic JS)
- ❌ Server-side validation rules

### Security
- ❌ CSRF protection verification
- ❌ XSS protection
- ❌ File upload security
- ❌ SQL injection prevention

---

## FASE 7: TESTING & OPTIMIZATION

### Testing
- ❌ Feature tests for core workflows
- ❌ Unit tests for models and services
- ❌ Browser tests with Laravel Dusk

### Performance
- ❌ Database query optimization
- ❌ Implement caching where needed
- ❌ Image optimization

---

## FASE 8: DEPLOYMENT PREPARATION

### Configuration
- ❌ Environment configuration
- ❌ Database optimization
- ❌ Error handling and logging

### Documentation
- ❌ API documentation (if needed)
- ❌ User manual
- ❌ Admin manual

---

## CURRENT PROGRESS SUMMARY
**Total Tasks:** 80+
**Completed:** 0
**In Progress:** 0  
**Remaining:** 80+

**Next Priority:** Database Migrations & Models (Fase 1)

---

## NOTES & DECISIONS
- Menggunakan Laravel 10 dengan Blade templating
- Database: MySQL dengan Eloquent ORM
- Auth: Laravel Breeze + Spatie Permission
- UI: Materialize CSS (sudah ada di public)
- File Storage: Local storage untuk development
- QR Code: Library PHP QR Code generator

---

*Last Updated: [Current Date]*
*Assigned Developer: AI Assistant*
