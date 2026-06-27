# API Documentation

Complete REST API endpoint reference for the Bug Tracking System.

## 🔌 Base URL

```
http://localhost:8000/api
```

## 🔐 Authentication

All endpoints (except login/register) require authentication.

### Login

```http
POST /login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**

```json
{
    "success": true,
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role_id": 3
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### Register

```http
POST /register
Content-Type: application/json

{
    "name": "Jane Doe",
    "email": "jane@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

### Using Auth Token

Include token in Authorization header:

```http
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

## 📊 API Endpoints

### Dashboard

#### Get Dashboard Data

```http
GET /dashboard
```

**Parameters:** None

**Response:**

```json
{
    "success": true,
    "data": {
        "total_projects": 5,
        "total_issues": 42,
        "open_issues": 8,
        "in_progress": 5,
        "recent_issues": [...],
        "team_activity": [...]
    }
}
```

---

### Projects

#### List All Projects

```http
GET /projects
```

**Parameters:**

- `page` (optional) - Page number for pagination
- `per_page` (optional) - Items per page (default: 15)
- `sort_by` (optional) - Sort field (created_at, project_name)
- `order` (optional) - asc or desc

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "project_id": 1,
            "project_name": "Project Alpha",
            "project_code": "PA-001",
            "description": "Main project",
            "start_date": "2026-01-01",
            "end_date": "2026-06-30",
            "status": "Active",
            "created_by": 1,
            "created_at": "2026-01-15T10:30:00Z"
        }
    ],
    "pagination": {
        "total": 5,
        "current_page": 1,
        "per_page": 15,
        "last_page": 1
    }
}
```

#### Get Project Details

```http
GET /projects/{projectId}
```

**Response:**

```json
{
    "success": true,
    "data": {
        "project_id": 1,
        "project_name": "Project Alpha",
        "project_code": "PA-001",
        "description": "Main project",
        "start_date": "2026-01-01",
        "end_date": "2026-06-30",
        "status": "Active",
        "created_by": 1,
        "members_count": 5,
        "issues_count": 12,
        "open_issues": 3,
        "team_members": [...]
    }
}
```

#### Create Project

```http
POST /projects
Content-Type: application/json

{
    "project_name": "New Project",
    "project_code": "NP-001",
    "description": "Project description",
    "start_date": "2026-01-01",
    "end_date": "2026-12-31"
}
```

**Response:** (201 Created)

```json
{
    "success": true,
    "message": "Project created successfully",
    "data": {
        "project_id": 10,
        "project_name": "New Project",
        ...
    }
}
```

#### Update Project

```http
PUT /projects/{projectId}
Content-Type: application/json

{
    "project_name": "Updated Project",
    "description": "Updated description",
    "status": "On Hold"
}
```

#### Delete Project

```http
DELETE /projects/{projectId}
```

---

### Issues

#### List Issues

```http
GET /issues
```

**Parameters:**

- `project_id` (optional) - Filter by project
- `status_id` (optional) - Filter by status
- `assigned_to` (optional) - Filter by assignee
- `priority_id` (optional) - Filter by priority
- `page` (optional) - Page number
- `per_page` (optional) - Items per page

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "issue_id": 1,
            "project_id": 1,
            "issue_title": "Login button not working",
            "issue_description": "The login button...",
            "reported_by": 2,
            "assigned_to": 3,
            "priority_id": 1,
            "severity_id": 2,
            "status_id": 2,
            "due_date": "2026-06-25",
            "created_at": "2026-06-15T10:30:00Z"
        }
    ],
    "pagination": {...}
}
```

#### Get Issue Details

```http
GET /issues/{issueId}
```

**Response:**

```json
{
    "success": true,
    "data": {
        "issue_id": 1,
        "project_id": 1,
        "issue_title": "Login button not working",
        "issue_description": "The login button...",
        "steps_to_reproduce": "1. Open page\n2. Click button\n3. Button doesn't work",
        "expected_result": "Button should work",
        "actual_result": "Button is unresponsive",
        "reported_by": 2,
        "assigned_to": 3,
        "priority": {
            "priority_id": 1,
            "priority_name": "Critical"
        },
        "severity": {
            "severity_id": 2,
            "severity_name": "Critical"
        },
        "status": {
            "status_id": 2,
            "status_name": "In Progress"
        },
        "due_date": "2026-06-25",
        "comments": [...],
        "attachments": [...]
    }
}
```

#### Create Issue

```http
POST /issues
Content-Type: application/json

{
    "project_id": 1,
    "issue_title": "Bug in login",
    "issue_description": "Description...",
    "steps_to_reproduce": "Steps...",
    "expected_result": "Expected...",
    "actual_result": "Actual...",
    "priority_id": 2,
    "severity_id": 3,
    "assigned_to": 3,
    "due_date": "2026-06-25"
}
```

**Response:** (201 Created)

```json
{
    "success": true,
    "message": "Issue created successfully",
    "data": {
        "issue_id": 25,
        ...
    }
}
```

#### Update Issue

```http
PUT /issues/{issueId}
Content-Type: application/json

{
    "issue_title": "Updated title",
    "assigned_to": 4,
    "status_id": 3
}
```

#### Delete Issue

```http
DELETE /issues/{issueId}
```

---

### Comments

#### Add Comment to Issue

```http
POST /issues/{issueId}/comments
Content-Type: application/json

{
    "comment_text": "I've started working on this issue."
}
```

**Response:** (201 Created)

```json
{
    "success": true,
    "message": "Comment added successfully",
    "data": {
        "comment_id": 15,
        "issue_id": 1,
        "user_id": 2,
        "comment_text": "I've started working on this issue.",
        "created_at": "2026-06-20T14:30:00Z"
    }
}
```

#### Edit Comment

```http
PUT /issues/{issueId}/comments/{commentId}
Content-Type: application/json

{
    "comment_text": "Updated comment text"
}
```

#### Delete Comment

```http
DELETE /issues/{issueId}/comments/{commentId}
```

---

### Attachments

#### Upload Attachment

```http
POST /issues/{issueId}/attachments
Content-Type: multipart/form-data

file: <binary file data>
```

**Response:** (201 Created)

```json
{
    "success": true,
    "message": "File uploaded successfully",
    "data": {
        "attachment_id": 8,
        "issue_id": 1,
        "file_name": "screenshot.png",
        "file_path": "/storage/attachments/...",
        "file_size": 245632,
        "uploaded_by": 2,
        "uploaded_at": "2026-06-20T14:35:00Z"
    }
}
```

#### Download Attachment

```http
GET /issues/{issueId}/attachments/{attachmentId}/download
```

**Response:** File download

#### Delete Attachment

```http
DELETE /issues/{issueId}/attachments/{attachmentId}
```

---

### Project Members

#### List Project Members

```http
GET /projects/{projectId}/members
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "member_id": 1,
            "project_id": 1,
            "user_id": 2,
            "user_name": "John Doe",
            "user_email": "john@example.com",
            "role_id": 2,
            "role_name": "Developer",
            "joined_at": "2026-01-15T10:00:00Z"
        }
    ]
}
```

#### Add Member to Project

```http
POST /projects/{projectId}/members
Content-Type: application/json

{
    "user_id": 5,
    "role_id": 3
}
```

#### Update Member Role

```http
PUT /projects/{projectId}/members/{memberId}
Content-Type: application/json

{
    "role_id": 2
}
```

#### Remove Member from Project

```http
DELETE /projects/{projectId}/members/{memberId}
```

---

### My Tasks

#### Get My Tasks

```http
GET /my-tasks
```

**Parameters:**

- `status_id` (optional) - Filter by status
- `page` (optional) - Page number

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "issue_id": 1,
            "issue_title": "Login button not working",
            "project_id": 1,
            "project_name": "Project Alpha",
            "status_id": 2,
            "status_name": "In Progress",
            "priority_id": 1,
            "priority_name": "Critical",
            "due_date": "2026-06-25",
            "assigned_to": 2,
            "created_at": "2026-06-15T10:30:00Z"
        }
    ]
}
```

#### Get Task Details

```http
GET /my-tasks/{issueId}
```

#### Update Task Status

```http
PUT /my-tasks/{issueId}/status
Content-Type: application/json

{
    "status_id": 3
}
```

---

### Notifications

#### Get My Notifications

```http
GET /notifications
```

**Parameters:**

- `unread_only` (optional) - true/false
- `page` (optional) - Page number

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "notification_id": 1,
            "message": "You have been assigned to issue #42",
            "notification_type": "issue_assigned",
            "issue_id": 42,
            "is_read": false,
            "created_at": "2026-06-20T14:30:00Z"
        }
    ]
}
```

#### Mark Notification as Read

```http
PUT /notifications/{notificationId}/read
```

#### Mark All as Read

```http
POST /notifications/mark-all-read
```

#### Delete Notification

```http
DELETE /notifications/{notificationId}
```

---

### Reports

#### List Reports

```http
GET /reports
```

**Parameters:**

- `project_id` (optional) - Filter by project
- `page` (optional) - Page number

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "report_id": 1,
            "project_id": 1,
            "report_name": "Monthly Summary",
            "report_type": "summary",
            "generated_by": 1,
            "generated_at": "2026-06-20T15:00:00Z"
        }
    ]
}
```

#### Create Report

```http
POST /reports
Content-Type: application/json

{
    "project_id": 1,
    "report_name": "June Report",
    "report_type": "summary",
    "start_date": "2026-06-01",
    "end_date": "2026-06-30"
}
```

#### Download Report

```http
GET /reports/{reportId}/download
```

**Response:** PDF/Excel file download

---

### Users (Admin Only)

#### List Users

```http
GET /users
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Admin User",
            "email": "admin@example.com",
            "role_id": 1,
            "role_name": "Admin",
            "created_at": "2026-01-01T00:00:00Z"
        }
    ]
}
```

#### Get User Details

```http
GET /users/{userId}
```

#### Update User

```http
PUT /users/{userId}
Content-Type: application/json

{
    "name": "Updated Name",
    "role_id": 3
}
```

#### Delete User

```http
DELETE /users/{userId}
```

---

## 📋 Common Response Format

### Success Response

```json
{
    "success": true,
    "message": "Operation successful",
    "data": { ... }
}
```

### Error Response

```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field_name": ["Error message"]
    }
}
```

### Pagination Response

```json
{
    "success": true,
    "data": [...],
    "pagination": {
        "total": 100,
        "current_page": 1,
        "per_page": 15,
        "last_page": 7,
        "from": 1,
        "to": 15
    }
}
```

---

## 🔍 Error Codes

| Code | Meaning                                 |
| ---- | --------------------------------------- |
| 200  | OK - Request successful                 |
| 201  | Created - Resource created successfully |
| 400  | Bad Request - Invalid parameters        |
| 401  | Unauthorized - Authentication required  |
| 403  | Forbidden - No permission               |
| 404  | Not Found - Resource not found          |
| 422  | Validation Error - Invalid input data   |
| 500  | Server Error - Internal server error    |

---

## 🔑 Status and Priority Values

### Issue Status IDs

- `1` - Open
- `2` - In Progress
- `3` - Resolved
- `4` - Closed

### Priority IDs

- `1` - Critical
- `2` - High
- `3` - Medium
- `4` - Low
- `5` - Trivial

### Severity IDs

- `1` - Blocker
- `2` - Critical
- `3` - Major
- `4` - Minor
- `5` - Trivial

---

## 💡 Example Usage

### Complete Workflow Example

```bash
# 1. Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password"
  }'

# Response: { "token": "eyJ0eXAi..." }

# 2. Get Projects
curl -X GET http://localhost:8000/api/projects \
  -H "Authorization: Bearer eyJ0eXAi..."

# 3. Create Issue
curl -X POST http://localhost:8000/api/issues \
  -H "Authorization: Bearer eyJ0eXAi..." \
  -H "Content-Type: application/json" \
  -d '{
    "project_id": 1,
    "issue_title": "New Bug",
    "priority_id": 2
  }'

# 4. Add Comment
curl -X POST http://localhost:8000/api/issues/25/comments \
  -H "Authorization: Bearer eyJ0eXAi..." \
  -H "Content-Type: application/json" \
  -d '{
    "comment_text": "Working on this"
  }'
```

---

**Last Updated**: June 2026
**API Version**: 1.0
