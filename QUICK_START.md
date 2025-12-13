# 🚀 Quick Start Guide

## Server is Running!
**URL**: http://127.0.0.1:8000

## Test It Now!

### 1. Login (Copy & Paste)
```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
```

**Copy the token from the response!**

### 2. Get Projects (Replace YOUR_TOKEN)
```bash
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 3. Create Project
```bash
curl -X POST 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My New Project",
    "description": "Testing the API",
    "status": "active"
  }'
```

## Available Tenants

| Tenant | Code | Status | Credentials |
|--------|------|--------|-------------|
| Acme Corporation | `acme` | ✅ Active | admin@acme.com / password |
| Beta Industries | `beta` | ✅ Active | admin@beta.com / password |
| Gamma Solutions | `gamma` | ❌ Inactive | (Blocked) |

## User Roles

| Role | Email Pattern | Permissions |
|------|---------------|-------------|
| Admin | admin@{tenant}.com | Full CRUD access |
| Manager | manager@{tenant}.com | View, Create, Update (no delete) |
| User | user@{tenant}.com | Read-only |

## API Endpoints

```
POST   /api/login?tenant={code}           - Login
POST   /api/logout?tenant={code}          - Logout
GET    /api/me?tenant={code}              - Get current user
GET    /api/projects?tenant={code}        - List projects
POST   /api/projects?tenant={code}        - Create project
GET    /api/projects/{id}?tenant={code}   - Get project
PUT    /api/projects/{id}?tenant={code}   - Update project
DELETE /api/projects/{id}?tenant={code}   - Delete project
```

## Test Scenarios

### Test Tenant Isolation
```bash
# Login to Acme
TOKEN_ACME=$(curl -s 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' | \
  jq -r '.data.token')

# Login to Beta
TOKEN_BETA=$(curl -s 'http://127.0.0.1:8000/api/login?tenant=beta' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@beta.com","password":"password"}' | \
  jq -r '.data.token')

# Compare projects (should be different)
curl -s "http://127.0.0.1:8000/api/projects?tenant=acme" \
  -H "Authorization: Bearer $TOKEN_ACME" | jq '.data[].name'

curl -s "http://127.0.0.1:8000/api/projects?tenant=beta" \
  -H "Authorization: Bearer $TOKEN_BETA" | jq '.data[].name'
```

### Test RBAC
```bash
# Login as Manager
TOKEN_MGR=$(curl -s 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"manager@acme.com","password":"password"}' | \
  jq -r '.data.token')

# Try to delete (should fail with 403)
curl -X DELETE "http://127.0.0.1:8000/api/projects/1?tenant=acme" \
  -H "Authorization: Bearer $TOKEN_MGR"
```

### Test Inactive Tenant
```bash
# Should return 403 Forbidden
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=gamma' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@gamma.com","password":"password"}'
```

## Documentation

- **API_DOCUMENTATION.md** - Complete API reference
- **ARCHITECTURE.md** - System design
- **USAGE_GUIDE.md** - Detailed usage examples
- **LIVE_TEST_RESULTS.md** - Test results
- **DEPLOYMENT.md** - Production deployment

## Need Help?

Check the comprehensive documentation files or review the test results in **LIVE_TEST_RESULTS.md**.

---

**Status**: ✅ All systems operational! 