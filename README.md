<div align="center">

# 💼 JobGrids AI-JobPortal
### Your next opportunity starts here.

**An AI-powered job portal connecting talented candidates with the right opportunities and helping employers find the right people.**

<p>
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/AI-Google%20Gemini-8E75B2?style=for-the-badge&logo=googlegemini&logoColor=white" alt="Google Gemini">
  <img src="https://img.shields.io/badge/Frontend-Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
</p>

<p>
  <a href="#-overview">Overview</a> •
  <a href="#-features">Features</a> •
  <a href="#-technology-stack">Tech Stack</a> •
  <a href="#-getting-started">Installation</a> •
  <a href="#-project-structure">Structure</a>
</p>

</div>

---

## 🌟 Overview

**JobGrids AI-JobPortal** is a web-based recruitment platform designed to make the job-search and hiring process more accessible, organized, and intelligent.

It brings three key user roles into one platform:

- **Job Seekers** — discover opportunities, apply for jobs, manage applications, and improve their resumes.
- **Employers** — publish job openings, review applications, manage candidates, and schedule interviews.
- **Administrators** — oversee platform activity, manage users and job listings, and monitor recruitment operations.

The project goes beyond a traditional job board by integrating **Google Gemini AI** for conversational assistance, job recommendations, and resume analysis.

> **Project vision:** Make the journey from discovering an opportunity to getting hired smarter and simpler.

---

## ✨ Features

### 👨‍💻 For Job Seekers
- Create an account and verify registration using OTP.
- Browse and explore available job opportunities.
- View job details and employer information.
- Apply for jobs and track application progress.
- Manage personal profiles and uploaded resumes.
- Discover AI-powered job recommendations.
- Analyze resumes with an AI-assisted resume analyzer.
- Review resume analysis history and monthly usage quota.
- Explore subscription plans for additional AI analysis features.
- View interview schedules and respond to interview invitations.

### 🏢 For Employers
- Register and manage an employer profile.
- Create and publish job listings.
- Manage jobs posted by the organization.
- View and filter job applications.
- Review applicant details.
- Update application statuses.
- Schedule interviews with candidates.
- Manage scheduled interviews.

### 🛡️ For Administrators
- Access an administrative dashboard.
- Manage employee and employer records.
- Review employer registrations.
- Manage job listings and job-related approvals.
- Manage categories, subcategories, districts, and locations.
- View and manage applications and interviews.
- Handle contact queries.
- Manage subscription information.
- Access employee, employer, job, and application reports.
- Export selected records to spreadsheet files.

### 🤖 AI-Powered Capabilities
- **AI Job Recommendations:** Gemini-assisted recommendations based on candidate information and available jobs.
- **AI Resume Analyzer:** Extracts resume text and evaluates it, including ATS-oriented feedback and optional job-targeted analysis.
- **AI Chatbot:** Provides conversational assistance with job-portal context.
- **Fallback Support:** Local fallback logic helps keep selected AI features useful when an AI response is unavailable.

### ⚙️ Platform Capabilities
- Role-based access control.
- OTP-based account verification.
- Interview management.
- Subscription and usage-quota handling.
- Job deadline expiration through a scheduled Laravel command.
- Database-backed application functionality.

---

## 🧰 Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Frontend | Blade templates, JavaScript |
| Styling | Tailwind CSS, Bootstrap-based admin assets |
| JavaScript tooling | Vite, Alpine.js |
| AI integration | Google Gemini API |
| Database | SQLite by default; other Laravel-supported databases can be configured |
| Authentication | Laravel authentication and role middleware |
| Resume parsing | Smalot PDF Parser, PHP ZIP support |
| Data export | Maatwebsite Excel |
| API / session support | Laravel Sanctum and Laravel session services |

---

## 🖼️ Application Preview

The following screenshots are extracted from the project report and show the main
JobGrids AI-JobPortal pages and workflows.

### Public pages and account access

| Home page | Login page |
|---|---|
| ![JobGrids home page](screenshots/home.png) | ![Login page](screenshots/login.png) |

![Employer registration](screenshots/employer-registration.png)

### Admin dashboard and management

![Admin dashboard](screenshots/admin-dashboard.png)

| Job category management | District management |
|---|---|
| ![Job category management](screenshots/job-category-management.png) | ![District management](screenshots/district-management.png) |

![Job postings](screenshots/job-postings.png)

![Job postings report](screenshots/job-postings-report.png)

### Job seeker and AI features

| Live jobs | Live job view |
|---|---|
| ![Live jobs](screenshots/live-jobs.png) | ![Live job detail](screenshots/live-jobs-detail.png) |

![Applicant review and job match](screenshots/applicant-review-job-match.png)

![Applicant review](screenshots/applicant-review.png)

![Job listings](screenshots/job-listing.png)

![AI job recommendations](screenshots/ai-job-recommendations.png)

![Resume analyzer and ATS score](screenshots/resume-analyzer-ats-score.png)

### Contact

![Contact form](screenshots/contact-form.png)

---

## 🚀 Getting Started

Follow these steps to run JobPortal locally.

### 1. Prerequisites

Make sure you have the following installed:

- PHP **8.3 or higher**
- Composer
- Node.js and npm
- SQLite or another supported database
- PHP extensions required by Laravel and the installed dependencies

### 2. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
cd YOUR_REPOSITORY
```

Replace the repository URL with your GitHub repository URL.

### 3. Install backend dependencies

```bash
composer install
```

### 4. Configure environment variables

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and configure your application settings.

The example configuration uses SQLite:

```env
APP_NAME=JobPortal
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite

GEMINI_API_KEY=your_gemini_api_key
```

Create the SQLite database file if it does not already exist:

```bash
touch database/database.sqlite
```

**AI configuration:** Obtain a Gemini API key from [Google AI Studio](https://aistudio.google.com/app/apikey). Keep the key private and store it only in your local environment configuration.

### 5. Run database migrations

```bash
php artisan migrate
```

If your project includes seeders that you want to run:

```bash
php artisan db:seed
```

### 6. Install frontend dependencies

```bash
npm install
```

### 7. Build frontend assets

```bash
npm run build
```

### 8. Start the application

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

For frontend development with hot reloading, use a separate terminal:

```bash
npm run dev
```

For the combined Laravel development workflow configured in Composer:

```bash
composer run dev
```

---

## 🔑 Environment Configuration

| Variable | Purpose |
|---|---|
| `APP_NAME` | Application name |
| `APP_URL` | Local or deployed application URL |
| `DB_CONNECTION` | Database driver |
| `DB_DATABASE` | Database name or SQLite path, depending on driver |
| `GEMINI_API_KEY` | Google Gemini API authentication |
| `GEMINI_MODEL` | Configured Gemini model |
| `GEMINI_REQUEST_TIMEOUT` | AI request timeout |
| `GEMINI_RECOMMENDATION_CACHE_MINUTES` | Recommendation cache duration |

Refer to `.env.example` and the configuration files for the complete set of options.

---

## 🗂️ Project Structure

A simplified view of the main application directories:

```text
JobPortal/
│
├── app/
│   ├── Console/
│   │   └── Commands/          # Scheduled job-related commands
│   ├── Exports/               # Excel export classes
│   ├── Http/
│   │   ├── Controllers/       # Application controllers
│   │   ├── Middleware/        # Role and deadline middleware
│   │   └── Requests/          # Form request validation
│   ├── Mail/                  # Email functionality
│   ├── Models/                # Eloquent models
│   ├── Providers/
│   └── Services/
│       └── AI/                # Gemini AI services
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/                    # Public assets
├── resources/
│   ├── views/
│   │   ├── Admin/
│   │   ├── Basic/
│   │   ├── Employee/
│   │   ├── Employer/
│   │   └── components/
│   ├── css/
│   └── js/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

---

## 🧠 AI Integration

JobPortal uses Google's Gemini API for selected intelligent features.

| AI feature | Purpose |
|---|---|
| Job recommendations | Suggest relevant active opportunities to job seekers |
| Resume analysis | Evaluate resume content and provide structured feedback |
| Job-targeted analysis | Compare a resume against a selected job |
| AI chatbot | Answer user questions with relevant portal context |

The resume analyzer supports text extraction from PDF, DOCX, DOC, TXT, and RTF in its service layer. The upload flow currently validates PDF, DOC, and DOCX files.

AI features require a valid API key and network access. Some features include local fallback behavior if an AI response cannot be obtained.

---

## 🧪 Testing

Run the Laravel test suite with:

```bash
php artisan test
```

Or use the Composer script:

```bash
composer run test
```

---

## 🔐 Security Notes

- Never commit `.env` files, API keys, passwords, or other credentials.
- Keep `APP_DEBUG=false` in production.
- Configure secure database credentials and production mail settings.
- Validate uploaded files and review storage permissions.
- Use HTTPS in production.
- Review role permissions before deployment.
- Configure a reliable scheduler to run Laravel scheduled tasks.
- Review AI data handling and privacy requirements before processing real candidate resumes.

---

## 🛣️ Future Enhancements

Potential areas for further development:

- [ ] Real-time notifications for applications and interviews.
- [ ] Advanced search with location, salary, experience, and skill filters.
- [ ] Employer analytics and recruitment insights.
- [ ] Candidate–job matching dashboards.
- [ ] More detailed resume improvement suggestions.
- [ ] Secure online interview and video-meeting integration.
- [ ] Automated email notifications and reminders.
- [ ] Improved accessibility and responsive UI testing.
- [ ] Automated CI/CD and deployment workflows.

---

## 🤝 Contributing

Contributions, ideas, and feedback are welcome.

1. Fork this repository.
2. Create a feature branch:

   ```bash
   git checkout -b feature/your-feature
   ```

3. Commit your changes:

   ```bash
   git commit -m "Add: your feature description"
   ```

4. Push your branch:

   ```bash
   git push origin feature/your-feature
   ```

5. Open a Pull Request.

---

## 📄 License

Choose and add a license before distributing this project. The Laravel framework and third-party dependencies have their own licenses; this does not automatically determine the license of JobPortal itself.

---

## 💬 Connect

If you find this project interesting, consider giving the repository a ⭐ on GitHub.

**Built to connect people with opportunities — one application at a time.**

<div align="center">

### 💼 JobGrids AI-JobPortal
*Discover. Apply. Connect. Grow.*

</div>
