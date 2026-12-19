# Apply Now Laravel API

This is the Laravel backend for the Apply Now project, migrated from Django.

## Installation

1. Install dependencies:
```bash
composer install
```

2. Copy environment file:
```bash
cp .env.example .env
```

3. Configure database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apply-now-db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. Run migrations:
```bash
php artisan migrate
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Start server:
```bash
php artisan serve --host=0.0.0.0 --port=4000
```

## API Endpoints

### Public API (/api/public)
- GET /site - Site configuration
- GET /services - List services
- GET /destinations - List destinations
- GET /experts - List experts
- GET /testimonials - List testimonials
- GET /video-testimonials - List video testimonials
- GET /study-programs - List study programs
- GET /study-programs/{slug} - Study program detail
- POST /consultations - Create consultation request
- POST /contact - Send contact message

### Admin API (/api/admin)
- POST /login - Admin login
- POST /logout - Admin logout
- GET /me - Current admin info
- /services - CRUD for services
- /destinations - CRUD for destinations
- /experts - CRUD for experts
- /testimonials - CRUD for testimonials
- /video-testimonials - CRUD for video testimonials
- /study-programs - CRUD for study programs
- /consultations - CRUD for consultations
- /messages - CRUD for contact messages

## Models

- Admin - Admin users
- AdminSession - Admin login sessions
- Service - Immigration/study services
- Destination - Country destinations
- Expert - Team experts
- Testimonial - Client testimonials
- VideoTestimonial - Video testimonials
- Consultation - Consultation requests
- ContactMessage - Contact form messages
- StudyProgram - Study programs (DAAD, Konfo, Doctum, etc.)

## Migration from Django

This Laravel API maintains the same API response format as the Django backend to ensure frontend compatibility.
