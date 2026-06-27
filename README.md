# Bug Tracking System

A comprehensive web-based bug tracking and issue management system built with Laravel 8, designed to help development teams efficiently manage, track, and resolve software issues and bugs.

![Status](https://img.shields.io/badge/Status-Active-brightgreen)
![Version](https://img.shields.io/badge/Version-1.0.0-blue)
![License](https://img.shields.io/badge/License-MIT-green)

## Overview

The Bug Tracking System is an enterprise-grade issue management platform built with Laravel 8 and modern web technologies. It enables teams to:

## Overview

The Bug Tracking System is an enterprise-grade issue management platform built with Laravel 8 and modern web technologies. It enables teams to:

- Create and manage multiple projects
- Report, track, and resolve bugs with full details
- Collaborate through comments and file attachments
- Assign issues and track progress
- Generate comprehensive reports
- Manage team members and permissions
- Receive real-time notifications

## Quick Links

- 📖 **[Installation Guide](INSTALLATION.md)** - Step-by-step setup instructions
- 🎯 **[Features Guide](FEATURES.md)** - Complete feature reference
- 💾 **[Database Schema](DATABASE.md)** - Database design and relationships
- 🔌 **[API Documentation](API.md)** - REST API endpoints

## Key Features

### Project Management

- Create and organize multiple projects
- Add and manage team members with different roles
- Set project timelines and track progress
- Configure project-specific settings

### Issue Tracking

- Comprehensive issue details (title, description, steps to reproduce)
- Priority and severity levels
- Status workflow (Open → In Progress → Resolved → Closed)
- Due date tracking and deadline management
- Issue assignment and reassignment
- Duplicate detection and linking

### Team Collaboration

- Add comments to discuss issues
- Mention team members (@username)
- Upload file attachments (up to 50MB)
- View activity history for all issues
- Threaded discussions
- Real-time notifications

### Reporting

- Issue summary reports
- Team performance analytics
- Project status reports
- Trend analysis
- Export to PDF, Excel, CSV formats

### Advanced Features

- Dashboard with key metrics
- "My Tasks" view for personal assignments
- Notification center
- Bulk operations
- Advanced filtering and search
- Activity audit trail
- Role-based access control

## System Requirements

- **PHP**: 7.3+ or 8.0+
- **Laravel**: 8.75+
- **MySQL**: 5.7+
- **Composer**: Latest version
- **Node.js**: v12+
- **npm**: v6+

## Quick Start
 
### 1. Installation

```bash
cd bugtrackingsystem
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Database Setup

```bash
# Create database
mysql -u root -p -e "CREATE DATABASE bug_tracking_system;"

# Run migrations
php artisan migrate

# Seed sample data (optional)
php artisan db:seed
```

### 3. Frontend Setup

```bash
npm install
npm run dev
```

### 4. Start Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

**Default Credentials** (if seeded):

- Email: `admin@example.com`
- Password: `password`

## Project Structure

```
app/
├── Http/Controllers/        # Application controllers
│   ├── ProjectController.php
│   ├── IssueController.php
│   ├── UserController.php
│   ├── NotificationController.php
│   ├── ReportController.php
│   └── ...
├── Models/                  # Eloquent models
│   ├── Project.php
│   ├── Issue.php
│   ├── User.php
│   ├── IssueComment.php
│   ├── IssueAttachment.php
│   └── ...
└── Providers/              # Service providers

database/
├── migrations/             # Database migrations
├── seeders/               # Database seeders
└── factories/             # Model factories

routes/
├── web.php                # Web routes
├── api.php                # API routes
└── channels.php           # Broadcasting channels

resources/
├── views/                 # Blade templates
├── css/                   # Stylesheets
└── js/                    # JavaScript files
```

## Core Routes

### Authentication

- `GET /login` - Login page
- `POST /login` - Handle login
- `POST /logout` - Handle logout
- `GET /register` - Registration page
- `POST /register` - Handle registration

### Dashboard & Projects

- `GET /dashboard` - Main dashboard
- `GET /projects` - View all projects
- `POST /projects` - Create project
- `GET /projects/{id}` - View project
- `PUT /projects/{id}` - Update project
- `DELETE /projects/{id}` - Delete project

### Issues

- `GET /issues` - View all issues
- `POST /issues` - Create issue
- `GET /issues/{id}` - View issue details
- `PUT /issues/{id}` - Update issue
- `DELETE /issues/{id}` - Delete issue

### Team Management

- `GET /projects/{id}/members` - View team
- `POST /projects/{id}/members` - Add member
- `DELETE /projects/{id}/members/{userId}` - Remove member

### Personal

- `GET /my-tasks` - View assigned tasks
- `GET /notifications` - View notifications
- `POST /notifications/mark-all-read` - Mark notifications

See [API.md](API.md) for complete API documentation.

## Models & Relationships

### Key Models

- **User** - System users with roles
- **Project** - Projects containing issues
- **Issue** - Individual bug reports or tasks
- **IssueComment** - Comments on issues
- **IssueAttachment** - Files attached to issues
- **ProjectMember** - Team members in projects
- **Notification** - System notifications
- **Report** - Generated reports

See [DATABASE.md](DATABASE.md) for complete schema documentation.

## User Roles

| Role            | Permissions                                       |
| --------------- | ------------------------------------------------- |
| Admin           | Full system access, manage all users and projects |
| Project Manager | Create/edit projects, manage team members         |
| Developer       | Create/update issues, add comments                |
| QA              | Report issues, add test results                   |
| User            | Basic access, limited issue creation              |

## Issue Workflow

```
OPEN (Created)
    ↓
IN PROGRESS (Being worked on)
    ↓
RESOLVED (Fixed, awaiting verification)
    ↓
CLOSED (Verified and completed)
    ↕ (Can reopen if needed)
```

## Issue Priority & Severity

**Priority Levels**: Critical, High, Medium, Low, Trivial
**Severity Levels**: Blocker, Critical, Major, Minor, Trivial

## Configuration

Update `.env` file with:

```ini
APP_NAME="Bug Tracking System"
APP_URL=http://localhost:8000

DB_DATABASE=bug_tracking_system
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
# ... other mail settings
```

## Documentation

- **[INSTALLATION.md](INSTALLATION.md)** - Detailed installation guide
- **[FEATURES.md](FEATURES.md)** - Complete features reference
- **[DATABASE.md](DATABASE.md)** - Database schema documentation
- **[API.md](API.md)** - API endpoint documentation

## Troubleshooting

### Common Issues

**Database connection error**

```bash
# Update .env with correct database credentials
php artisan migrate
```

**Asset compilation issues**

```bash
npm cache clean --force
npm install
npm run dev
```

**Permission errors**

```bash
chmod -R 755 storage bootstrap/cache
```

See [INSTALLATION.md](INSTALLATION.md#-troubleshooting) for more solutions.

## Development

### Running Tests

```bash
php artisan test
```

### Viewing Logs

```bash
tail -f storage/logs/laravel.log
```

## Security

Before deployment:

- Set `APP_DEBUG=false` in `.env`
- Set `APP_ENV=production`
- Use strong passwords
- Enable HTTPS/SSL
- Keep dependencies updated
- Regular security audits

## Performance

- Database query optimization
- Page caching
- Asset minification
- Database indexing
- Batch operations support

## Support & Contact

For issues or questions:

1. Check [INSTALLATION.md](INSTALLATION.md) troubleshooting section
2. Review relevant documentation
3. Check issue tracker
4. Contact development team

## License

This project is licensed under the MIT License - see LICENSE file for details.

## Authors

- Development Team: Cambodian Development Group
- Last Updated: June 2026
- Version: 1.0.0

---

**Getting Started?** Start with [INSTALLATION.md](INSTALLATION.md)

**Want to learn the features?** Check [FEATURES.md](FEATURES.md)

**Building an integration?** See [API.md](API.md)
