# API Documentation

## Base URL
```
http://localhost:8000/api
```

## Authentication

All endpoints (except login) require Bearer token authentication.

```
Authorization: Bearer {token}
```

## Tenant Identification

All requests must include tenant identifier via:
- Query parameter: `?tenant=acme`
- OR Header: `X-Tenant: acme`

---

## Authentication Endpoints

### Login
```http
POST /api/login?tenant=acme
Content-Type: application/json

{
  "email": "admin@acme.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful.",
  "data": {
    "user": {
      "id": 1,
      "name": "Acme Admin",
      "email": "admin@acme.com",
      "roles": [
        {
          "id": 1,
          "name": "Admin",
          "slug": "admin"
        }
      ]
    },
    "token": "1|abc123..."
  }
}
```

### Get Current User
```http
GET /api/me?tenant=acme
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Acme Admin",
    "email": "admin@acme.com",
    "roles": [...]
  }
}
```

### Logout
```http
POST /api/logout?tenant=acme
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "Logout successful."
}
```

---

## Project Endpoints

### List Projects
```http
GET /api/projects?tenant=acme
Authorization: Bearer {token}
```

**Query Parameters:**
- `per_page` (optional): Items per page (default: 15)
- `search` (optional): Search in name/description
- `status` (optional): Filter by status (active|completed|archived)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "tenant_id": 1,
      "name": "Website Redesign",
      "description": "Complete overhaul of company website",
      "status": "active",
      "start_date": "2024-01-01",
      "end_date": "2024-06-30",
      "created_by": 1,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z",
      "tenant": {...},
      "creator": {...}
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 3
  }
}
```

### Get Single Project
```http
GET /api/projects/{id}?tenant=acme
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Website Redesign",
    "description": "Complete overhaul of company website",
    "status": "active",
    ...
  }
}
```

### Create Project
```http
POST /api/projects?tenant=acme
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "New Project",
  "description": "Project description",
  "status": "active",
  "start_date": "2024-01-01",
  "end_date": "2024-12-31"
}
```

**Permissions:**
- Admin: ✅ Allowed
- Manager: ✅ Allowed
- User: ❌ Forbidden

**Response:**
```json
{
  "success": true,
  "message": "Project created successfully.",
  "data": {
    "id": 4,
    "name": "New Project",
    ...
  }
}
```

### Update Project
```http
PUT /api/projects/{id}?tenant=acme
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Project Name",
  "status": "completed"
}
```

**Permissions:**
- Admin: ✅ Allowed
- Manager: ✅ Allowed
- User: ❌ Forbidden

**Response:**
```json
{
  "success": true,
  "message": "Project updated successfully.",
  "data": {
    "id": 1,
    "name": "Updated Project Name",
    ...
  }
}
```

### Delete Project
```http
DELETE /api/projects/{id}?tenant=acme
Authorization: Bearer {token}
```

**Permissions:**
- Admin: ✅ Allowed
- Manager: ❌ Forbidden
- User: ❌ Forbidden

**Response:**
```json
{
  "success": true,
  "message": "Project deleted successfully."
}
```

---

## Error Responses

### 400 Bad Request
```json
{
  "error": "Tenant identifier is required. Please provide ?tenant=code or X-Tenant header."
}
```

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "This action is unauthorized."
}
```

### 404 Not Found
```json
{
  "error": "Tenant not found."
}
```

### 422 Validation Error
```json
{
  "message": "The name field is required.",
  "errors": {
    "name": [
      "The name field is required."
    ]
  }
}
```

### 500 Server Error
```json
{
  "error": "Unable to connect to tenant database.",
  "message": "Database connection failed."
}
```

---

## Testing with cURL

### Login
```bash
curl -X POST http://localhost:8000/api/login?tenant=acme \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
```

### Get Projects
```bash
curl -X GET http://localhost:8000/api/projects?tenant=acme \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Create Project
```bash
curl -X POST http://localhost:8000/api/projects?tenant=acme \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"New Project","description":"Test project"}'
```

### Update Project
```bash
curl -X PUT http://localhost:8000/api/projects/1?tenant=acme \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Updated Name"}'
```

### Delete Project
```bash
curl -X DELETE http://localhost:8000/api/projects/1?tenant=acme \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Rate Limiting

API endpoints are rate-limited to prevent abuse:
- 60 requests per minute per user
- 429 status code returned when limit exceeded

## Pagination

List endpoints support pagination:
- Default: 15 items per page
- Max: 100 items per page
- Use `per_page` query parameter to customize
