# Database Schema Documentation

Complete database schema reference for the Bug Tracking System.

## 📊 Overview

The system uses a relational database design with MySQL. This document details all tables, columns, relationships, and constraints.

## 🗂️ Database Tables

### 1. Users Table (`users`)

Stores user account information.

| Column            | Type         | Constraints                 | Description                  |
| ----------------- | ------------ | --------------------------- | ---------------------------- |
| id                | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | User ID                      |
| name              | VARCHAR(255) | NOT NULL                    | User's full name             |
| email             | VARCHAR(255) | UNIQUE, NOT NULL            | Email address                |
| email_verified_at | TIMESTAMP    | NULLABLE                    | Email verification timestamp |
| password          | VARCHAR(255) | NOT NULL                    | Hashed password              |
| role_id           | BIGINT       | FOREIGN KEY                 | Reference to roles table     |
| remember_token    | VARCHAR(100) | NULLABLE                    | Session token                |
| created_at        | TIMESTAMP    | DEFAULT NOW                 | Creation timestamp           |
| updated_at        | TIMESTAMP    | DEFAULT NOW                 | Last update timestamp        |

**Relationships:**

- One-to-Many: User → Projects (created_by)
- One-to-Many: User → Issues (reported_by, assigned_to)
- One-to-Many: User → Project Members
- One-to-Many: User → Issue Comments
- One-to-Many: User → Issue Attachments
- One-to-Many: User → Notifications
- One-to-One: User → Role

**Indexes:**

- PRIMARY KEY (id)
- UNIQUE (email)
- FOREIGN KEY (role_id)

---

### 2. Roles Table (`roles`)

Stores role definitions and permissions.

| Column      | Type         | Constraints                 | Description                                 |
| ----------- | ------------ | --------------------------- | ------------------------------------------- |
| role_id     | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | Role ID                                     |
| role_name   | VARCHAR(100) | UNIQUE, NOT NULL            | Role name (Admin, Manager, Developer, etc.) |
| description | TEXT         | NULLABLE                    | Role description                            |
| created_at  | TIMESTAMP    | DEFAULT NOW                 | Creation timestamp                          |

**Sample Data:**

```
1 - Admin (Full system access)
2 - Project Manager (Project and team management)
3 - Developer (Issue management and development)
4 - QA (Testing and issue reporting)
5 - User (Basic user access)
```

**Relationships:**

- One-to-Many: Role → Users

---

### 3. Projects Table (`projects`)

Stores project information.

| Column       | Type         | Constraints                 | Description                                 |
| ------------ | ------------ | --------------------------- | ------------------------------------------- |
| project_id   | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | Project ID                                  |
| project_name | VARCHAR(255) | NOT NULL                    | Project name                                |
| project_code | VARCHAR(50)  | UNIQUE, NOT NULL            | Project code (e.g., BUG-001)                |
| description  | TEXT         | NULLABLE                    | Project description                         |
| start_date   | DATE         | NOT NULL                    | Project start date                          |
| end_date     | DATE         | NULLABLE                    | Project end date                            |
| status       | VARCHAR(50)  | DEFAULT 'Active'            | Project status (Active, Completed, On Hold) |
| created_by   | BIGINT       | FOREIGN KEY                 | Reference to users table                    |
| created_at   | TIMESTAMP    | DEFAULT NOW                 | Creation timestamp                          |
| updated_at   | TIMESTAMP    | DEFAULT NOW                 | Last update timestamp                       |

**Relationships:**

- Many-to-One: Project → User (created_by)
- One-to-Many: Project → Issues
- One-to-Many: Project → Project Members

**Indexes:**

- PRIMARY KEY (project_id)
- UNIQUE (project_code)
- FOREIGN KEY (created_by)
- INDEX (status)

---

### 4. Project Members Table (`project_members`)

Stores team members for each project.

| Column     | Type      | Constraints                 | Description                 |
| ---------- | --------- | --------------------------- | --------------------------- |
| member_id  | BIGINT    | PRIMARY KEY, AUTO_INCREMENT | Member ID                   |
| project_id | BIGINT    | FOREIGN KEY                 | Reference to projects table |
| user_id    | BIGINT    | FOREIGN KEY                 | Reference to users table    |
| role_id    | BIGINT    | FOREIGN KEY                 | Reference to roles table    |
| joined_at  | TIMESTAMP | DEFAULT NOW                 | Join date                   |
| updated_at | TIMESTAMP | DEFAULT NOW                 | Last update                 |

**Constraints:**

- Composite unique key: (project_id, user_id)

**Relationships:**

- Many-to-One: Project Member → Project
- Many-to-One: Project Member → User
- Many-to-One: Project Member → Role

**Indexes:**

- PRIMARY KEY (member_id)
- FOREIGN KEY (project_id)
- FOREIGN KEY (user_id)
- FOREIGN KEY (role_id)
- UNIQUE (project_id, user_id)

---

### 5. Issues Table (`issues`)

Main table for tracking bugs and issues.

| Column             | Type         | Constraints                 | Description                       |
| ------------------ | ------------ | --------------------------- | --------------------------------- |
| issue_id           | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | Issue ID                          |
| project_id         | BIGINT       | FOREIGN KEY                 | Reference to projects table       |
| reported_by        | BIGINT       | FOREIGN KEY                 | User who reported (users table)   |
| assigned_to        | BIGINT       | FOREIGN KEY                 | User assigned (users table)       |
| priority_id        | BIGINT       | FOREIGN KEY                 | Reference to priorities table     |
| severity_id        | BIGINT       | FOREIGN KEY                 | Reference to severities table     |
| status_id          | BIGINT       | FOREIGN KEY                 | Reference to issue_statuses table |
| issue_title        | VARCHAR(255) | NOT NULL                    | Issue title/summary               |
| issue_description  | TEXT         | NOT NULL                    | Detailed description              |
| steps_to_reproduce | TEXT         | NULLABLE                    | Steps to reproduce                |
| expected_result    | TEXT         | NULLABLE                    | Expected behavior                 |
| actual_result      | TEXT         | NULLABLE                    | Actual behavior                   |
| due_date           | DATE         | NULLABLE                    | Due date for resolution           |
| resolved_at        | TIMESTAMP    | NULLABLE                    | Resolution timestamp              |
| closed_at          | TIMESTAMP    | NULLABLE                    | Closure timestamp                 |
| created_at         | TIMESTAMP    | DEFAULT NOW                 | Creation timestamp                |
| updated_at         | TIMESTAMP    | DEFAULT NOW                 | Last update timestamp             |

**Relationships:**

- Many-to-One: Issue → Project
- Many-to-One: Issue → User (reported_by, assigned_to)
- Many-to-One: Issue → Priority
- Many-to-One: Issue → Severity
- Many-to-One: Issue → Issue Status
- One-to-Many: Issue → Issue Comments
- One-to-Many: Issue → Issue Attachments
- One-to-Many: Issue → Issue Activity Logs

**Indexes:**

- PRIMARY KEY (issue_id)
- FOREIGN KEY (project_id)
- FOREIGN KEY (reported_by)
- FOREIGN KEY (assigned_to)
- FOREIGN KEY (priority_id)
- FOREIGN KEY (severity_id)
- FOREIGN KEY (status_id)
- INDEX (status_id, assigned_to)
- INDEX (created_at)

---

### 6. Issue Status Table (`issue_statuses`)

Defines issue status values.

| Column      | Type        | Constraints                 | Description        |
| ----------- | ----------- | --------------------------- | ------------------ |
| status_id   | BIGINT      | PRIMARY KEY, AUTO_INCREMENT | Status ID          |
| status_name | VARCHAR(50) | UNIQUE, NOT NULL            | Status name        |
| description | TEXT        | NULLABLE                    | Status description |
| created_at  | TIMESTAMP   | DEFAULT NOW                 | Creation timestamp |

**Sample Data:**

```
1 - Open (Issue reported, awaiting review)
2 - In Progress (Developer working on issue)
3 - Resolved (Issue fixed, awaiting verification)
4 - Closed (Issue verified and permanently resolved)
5 - Reopen (Issue reopened after closure)
6 - Duplicate (Issue is duplicate of another)
```

**Relationships:**

- One-to-Many: Issue Status → Issues

---

### 7. Priority Table (`priorities`)

Defines issue priority levels.

| Column         | Type        | Constraints                 | Description          |
| -------------- | ----------- | --------------------------- | -------------------- |
| priority_id    | BIGINT      | PRIMARY KEY, AUTO_INCREMENT | Priority ID          |
| priority_name  | VARCHAR(50) | UNIQUE, NOT NULL            | Priority name        |
| priority_level | INT         | NOT NULL                    | Priority level (1-5) |
| description    | TEXT        | NULLABLE                    | Priority description |
| created_at     | TIMESTAMP   | DEFAULT NOW                 | Creation timestamp   |

**Sample Data:**

```
1 - Critical (level 1) - Must fix immediately
2 - High (level 2) - Fix soon
3 - Medium (level 3) - Fix in normal schedule
4 - Low (level 4) - Fix when convenient
5 - Trivial (level 5) - Nice to have
```

**Relationships:**

- One-to-Many: Priority → Issues

---

### 8. Severity Table (`severities`)

Defines issue severity levels.

| Column         | Type        | Constraints                 | Description          |
| -------------- | ----------- | --------------------------- | -------------------- |
| severity_id    | BIGINT      | PRIMARY KEY, AUTO_INCREMENT | Severity ID          |
| severity_name  | VARCHAR(50) | UNIQUE, NOT NULL            | Severity name        |
| severity_level | INT         | NOT NULL                    | Severity level (1-5) |
| description    | TEXT        | NULLABLE                    | Severity description |
| created_at     | TIMESTAMP   | DEFAULT NOW                 | Creation timestamp   |

**Sample Data:**

```
1 - Blocker (level 1) - System completely unusable
2 - Critical (level 2) - Major functionality broken
3 - Major (level 3) - Significant functionality affected
4 - Minor (level 4) - Minor functionality issue
5 - Trivial (level 5) - Cosmetic issue
```

**Relationships:**

- One-to-Many: Severity → Issues

---

### 9. Issue Comments Table (`issue_comments`)

Stores comments on issues for team discussion.

| Column       | Type      | Constraints                 | Description               |
| ------------ | --------- | --------------------------- | ------------------------- |
| comment_id   | BIGINT    | PRIMARY KEY, AUTO_INCREMENT | Comment ID                |
| issue_id     | BIGINT    | FOREIGN KEY                 | Reference to issues table |
| user_id      | BIGINT    | FOREIGN KEY                 | Reference to users table  |
| comment_text | TEXT      | NOT NULL                    | Comment content           |
| created_at   | TIMESTAMP | DEFAULT NOW                 | Creation timestamp        |
| updated_at   | TIMESTAMP | DEFAULT NOW                 | Last update timestamp     |

**Relationships:**

- Many-to-One: Comment → Issue
- Many-to-One: Comment → User

**Indexes:**

- PRIMARY KEY (comment_id)
- FOREIGN KEY (issue_id)
- FOREIGN KEY (user_id)
- INDEX (issue_id, created_at)

---

### 10. Issue Attachments Table (`issue_attachments`)

Stores file attachments for issues.

| Column        | Type         | Constraints                 | Description               |
| ------------- | ------------ | --------------------------- | ------------------------- |
| attachment_id | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | Attachment ID             |
| issue_id      | BIGINT       | FOREIGN KEY                 | Reference to issues table |
| file_name     | VARCHAR(255) | NOT NULL                    | Original file name        |
| file_path     | VARCHAR(255) | NOT NULL                    | Storage file path         |
| file_size     | BIGINT       | NOT NULL                    | File size in bytes        |
| file_type     | VARCHAR(100) | NULLABLE                    | MIME type                 |
| uploaded_by   | BIGINT       | FOREIGN KEY                 | Reference to users table  |
| uploaded_at   | TIMESTAMP    | DEFAULT NOW                 | Upload timestamp          |

**Relationships:**

- Many-to-One: Attachment → Issue
- Many-to-One: Attachment → User

**Indexes:**

- PRIMARY KEY (attachment_id)
- FOREIGN KEY (issue_id)
- FOREIGN KEY (uploaded_by)

---

### 11. Issue Activity Logs Table (`issue_activity_logs`)

Tracks all changes to issues for audit trail.

| Column      | Type         | Constraints                 | Description                                    |
| ----------- | ------------ | --------------------------- | ---------------------------------------------- |
| log_id      | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | Log ID                                         |
| issue_id    | BIGINT       | FOREIGN KEY                 | Reference to issues table                      |
| changed_by  | BIGINT       | FOREIGN KEY                 | Reference to users table                       |
| field_name  | VARCHAR(100) | NOT NULL                    | Field that was changed                         |
| old_value   | TEXT         | NULLABLE                    | Previous value                                 |
| new_value   | TEXT         | NULLABLE                    | New value                                      |
| action_type | VARCHAR(50)  | NOT NULL                    | Action type (created, updated, status_changed) |
| created_at  | TIMESTAMP    | DEFAULT NOW                 | Timestamp of change                            |

**Relationships:**

- Many-to-One: Activity Log → Issue
- Many-to-One: Activity Log → User

**Indexes:**

- PRIMARY KEY (log_id)
- FOREIGN KEY (issue_id)
- FOREIGN KEY (changed_by)
- INDEX (issue_id, created_at)

---

### 12. Notifications Table (`notifications`)

Stores system notifications for users.

| Column            | Type        | Constraints                 | Description                                |
| ----------------- | ----------- | --------------------------- | ------------------------------------------ |
| notification_id   | BIGINT      | PRIMARY KEY, AUTO_INCREMENT | Notification ID                            |
| user_id           | BIGINT      | FOREIGN KEY                 | Reference to users table                   |
| issue_id          | BIGINT      | FOREIGN KEY                 | Reference to issues table (nullable)       |
| message           | TEXT        | NOT NULL                    | Notification message                       |
| notification_type | VARCHAR(50) | NOT NULL                    | Type (issue_assigned, comment_added, etc.) |
| is_read           | BOOLEAN     | DEFAULT FALSE               | Read status                                |
| created_at        | TIMESTAMP   | DEFAULT NOW                 | Creation timestamp                         |

**Sample Notification Types:**

```
issue_assigned - Issue assigned to user
issue_commented - Comment added to user's issue
issue_status_changed - Issue status changed
comment_replied - Reply to user's comment
project_created - New project created
member_added - User added to project
```

**Relationships:**

- Many-to-One: Notification → User
- Many-to-One: Notification → Issue (optional)

**Indexes:**

- PRIMARY KEY (notification_id)
- FOREIGN KEY (user_id)
- FOREIGN KEY (issue_id)
- INDEX (user_id, is_read, created_at)

---

### 13. Reports Table (`reports`)

Stores generated reports.

| Column       | Type         | Constraints                 | Description                     |
| ------------ | ------------ | --------------------------- | ------------------------------- |
| report_id    | BIGINT       | PRIMARY KEY, AUTO_INCREMENT | Report ID                       |
| project_id   | BIGINT       | FOREIGN KEY                 | Reference to projects table     |
| report_name  | VARCHAR(255) | NOT NULL                    | Report name                     |
| report_type  | VARCHAR(50)  | NOT NULL                    | Type (summary, detailed, trend) |
| generated_by | BIGINT       | FOREIGN KEY                 | Reference to users table        |
| file_path    | VARCHAR(255) | NULLABLE                    | File storage path               |
| data         | JSON         | NULLABLE                    | Report data in JSON format      |
| start_date   | DATE         | NULLABLE                    | Report period start             |
| end_date     | DATE         | NULLABLE                    | Report period end               |
| generated_at | TIMESTAMP    | DEFAULT NOW                 | Generation timestamp            |
| created_at   | TIMESTAMP    | DEFAULT NOW                 | Creation timestamp              |

**Relationships:**

- Many-to-One: Report → Project
- Many-to-One: Report → User

**Indexes:**

- PRIMARY KEY (report_id)
- FOREIGN KEY (project_id)
- FOREIGN KEY (generated_by)

---

## 📈 Entity Relationship Diagram

```
Users
├── One-to-Many → Projects (created_by)
├── One-to-Many → Issues (reported_by, assigned_to)
├── One-to-Many → Project Members
├── One-to-Many → Issue Comments
├── One-to-Many → Issue Attachments
├── One-to-Many → Notifications
└── One-to-One → Roles

Projects
├── Many-to-One ← Users (created_by)
├── One-to-Many → Issues
├── One-to-Many → Project Members
└── One-to-Many → Reports

Issues
├── Many-to-One ← Projects
├── Many-to-One ← Users (reported_by, assigned_to)
├── Many-to-One ← Priorities
├── Many-to-One ← Severities
├── Many-to-One ← Issue Statuses
├── One-to-Many → Issue Comments
├── One-to-Many → Issue Attachments
├── One-to-Many → Issue Activity Logs
└── One-to-Many → Notifications

Project Members
├── Many-to-One ← Projects
├── Many-to-One ← Users
└── Many-to-One ← Roles

Issue Comments
├── Many-to-One ← Issues
└── Many-to-One ← Users

Issue Attachments
├── Many-to-One ← Issues
└── Many-to-One ← Users

Issue Activity Logs
├── Many-to-One ← Issues
└── Many-to-One ← Users

Notifications
├── Many-to-One ← Users
└── Many-to-One ← Issues (optional)

Reports
├── Many-to-One ← Projects
└── Many-to-One ← Users
```

## 🔑 Constraints and Rules

### Referential Integrity

- All foreign keys have CASCADE or RESTRICT delete actions
- Orphaned records are prevented by constraints

### Business Rules

- Each user must have a valid role
- Each project must have a creator
- Each issue must have a project, reporter, priority, and severity
- Issue status workflow: Open → In Progress → Resolved → Closed
- Users can only be assigned to issues in their project

### Data Validation

- Email must be unique
- Project code must be unique
- Issue title and description required
- Priority and severity must be from predefined lists

## 📊 Sample Queries

### Get all issues assigned to a user

```sql
SELECT i.* FROM issues i
WHERE i.assigned_to = ? AND i.status_id != 4;
```

### Get project statistics

```sql
SELECT
    COUNT(*) as total_issues,
    SUM(CASE WHEN status_id = 1 THEN 1 ELSE 0 END) as open_issues,
    SUM(CASE WHEN status_id = 2 THEN 1 ELSE 0 END) as in_progress,
    SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as resolved
FROM issues
WHERE project_id = ?;
```

### Get recent activity

```sql
SELECT * FROM issue_activity_logs
ORDER BY created_at DESC
LIMIT 10;
```

## 🔍 Database Indexes

### Performance Indexes

- Issues.status_id, assigned_to
- Issues.created_at
- Issue Comments.issue_id, created_at
- Notifications.user_id, is_read, created_at
- Issue Activity Logs.issue_id, created_at

### Unique Indexes

- Users.email
- Projects.project_code
- Project Members.(project_id, user_id)
- Priorities.priority_name
- Severities.severity_name
- Issue Statuses.status_name

## 🛠️ Maintenance

### Regular Maintenance Tasks

1. Optimize tables: `OPTIMIZE TABLE issues;`
2. Analyze tables: `ANALYZE TABLE issues;`
3. Check table integrity: `CHECK TABLE issues;`
4. Archive old issues: Move resolved issues to archive table after 1 year
5. Backup database regularly

### Backup Strategy

- Daily incremental backups
- Weekly full backups
- Monthly archive backups
- Test restore procedures regularly

---

**Last Updated**: June 2026
