# Project Plan & Context: Senior Academy System

## 1. Project Identity & Name
* **Project Name:** `senior-academy-backend`
* **Stack:** Laravel 11 + Vite + Tailwind CSS (Custom Dashboard, No Filament) + Next.js API (Swagger/OpenAPI)[cite: 1, 2].

---

## 2. System Modules & Architecture

### A. Authentication & Custom RBAC (Vite + Tailwind CSS)
* Secure login interface specifically for Admin and Staff users[cite: 1, 2].
* Roles & Permissions Management system (Custom UI built manually, without Filament) to give distinct administrative powers to different staff members[cite: 1, 2].

### B. Certificate Module (Based on Gemini_Generated_Image_a5bzzaa5bzzaa5bz.png)
Administrators can create and edit student profile certificates with the following fields extracted from the image:
* `Certificate ID` / `Code`: The unique alphanumeric search key (e.g., `DERT-12294`)[cite: 2].
* `Student Name`: (e.g., Alex Jehaven)[cite: 2].
* `Course Title`: (e.g., Advanced System & Software Engineering)[cite: 2].
* `Academy Name`: (e.g., Senior Academy - Spmeer & Soft Line)[cite: 2].
* `Course Completion Percentage`: Integer value (e.g., 100%)[cite: 2].
* `Module Score / Completion Date`: Date field (e.g., June 12, 2022)[cite: 2].
* `Duration`: In weeks (e.g., 14 Weeks)[cite: 2].
* `Status`: Verified / Pending[cite: 2].
* `Interview Video`: URL field for embedding the student's interview video[cite: 2].
* `Instructor Reviews`: Dynamic section for multiple instructors to add their feedback (Name, Title, Review text)[cite: 2].
* `PDF File`: File upload field to attach the physical certificate for download[cite: 1, 2].

### C. Public Content Management
* **Courses:** Full CRUD interface to manage recommended courses shown at the bottom section of the image (Title, Level, Badges, Enrolled Students, Syllabus)[cite: 1, 2].
* **About Us & Contact Us:** Simple dashboard views to update company static information, contact info, and social links[cite: 1, 2].

---

## 3. Database Schema Design

### `certificates` Table
* `id` (BIGINT, PK)
* `certificate_code` (VARCHAR, Unique, Indexed)
* `student_name` (VARCHAR)
* `course_title` (VARCHAR)
* `academy_name` (VARCHAR)
* `completion_percentage` (INT)
* `completion_date` (DATE)
* `duration_weeks` (INT)
* `status` (ENUM: 'verified', 'pending')
* `video_url` (VARCHAR, Nullable)
* `pdf_path` (VARCHAR)
* `timestamps`

### `instructor_reviews` Table
* `id` (BIGINT, PK)
* `certificate_id` (FK referencing certificates)
* `instructor_name` (VARCHAR)
* `instructor_title` (VARCHAR)
* `review_text` (TEXT)
* `timestamps`

### `courses` Table
* `id` (BIGINT, PK)
* `title` (VARCHAR)
* `level` (VARCHAR)
* `lectures_count` (INT)
* `students_count` (INT)
* `syllabus_path` (VARCHAR, Nullable)
* `cover_image` (VARCHAR, Nullable)
* `timestamps`

### `site_contents` Table (For About & Contact)
* `id` (BIGINT, PK)
* `key` (VARCHAR, Unique)
* `value` (TEXT)
* `timestamps`

---

## 4. API Endpoints for Next.js (Swagger Documented)
* `GET /api/v1/certificates/verify`: General endpoint checking availability or pre-input statuses[cite: 2].
* `GET /api/v1/certificates/{id}`: Public search endpoint using the unique `certificate_code`[cite: 2]. It returns all detailed results: student info, percentage, reviews, interview video URL, and the direct download path to the PDF[cite: 2]. If not found, returns a structured 404 response[cite: 1, 2].
