# 🧪 API Testing Guide

## Understanding HTTP Methods

The Multi-Tenant SaaS API uses RESTful conventions:

| Method | Purpose | Browser Support |
|--------|---------|-----------------|
| GET | Retrieve data | ✅ Yes (just type URL) |
| POST | Create/Submit data | ❌ No (needs tool) |
| PUT | Update data | ❌ No (needs tool) |
| DELETE | Delete data | ❌ No (needs tool) |

**Important:** Browsers only support GET when you type a URL in the address bar!

---

## 🔧 Testing Tools

### Option 1: cURL (Command Line) - Recommended

**Advantages:**
- ✅ Pre-installed on Mac/Linux
- ✅ Fast and scriptable
- ✅ Works in terminal

**Examples:**

```bash
# Login (POST)
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'

# Get Projects (GET)
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN"

# Create Project (POST)
curl -X POST 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"New Project","description":"Test"}'

# Update Project (PUT)
curl -X PUT 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Updated Name"}'

# Delete Project (DELETE)
curl -X DELETE 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

### Option 2: Postman (GUI Application)

**Download:** https://www.postman.com/downloads/

**Setup:**
1. Install Postman
2. Create a new Collection called "Multi-Tenant SaaS"
3. Add requests as shown below

**Example: Login Request**
```
Method: POST
URL: http://127.0.0.1:8000/api/login?tenant=acme
Headers:
  Content-Type: application/json
Body (raw JSON):
{
  "email": "admin@acme.com",
  "password": "password"
}
```

**Example: Get Projects**
```
Method: GET
URL: http://127.0.0.1:8000/api/projects?tenant=acme
Headers:
  Authorization: Bearer YOUR_TOKEN_HERE
```

**Tip:** Save the token from login response and use Postman variables!

---

### Option 3: Insomnia (GUI Application)

**Download:** https://insomnia.rest/download

Similar to Postman, but lighter weight.

---

### Option 4: HTTPie (Command Line - Prettier than cURL)

**Install:**
```bash
brew install httpie  # Mac
pip install httpie   # Python
```

**Examples:**
```bash
# Login
http POST http://127.0.0.1:8000/api/login?tenant=acme \
  email=admin@acme.com password=password

# Get Projects
http GET http://127.0.0.1:8000/api/projects?tenant=acme \
  Authorization:"Bearer YOUR_TOKEN"
```

---

### Option 5: Browser Extensions

**REST Client Extensions:**
- **Thunder Client** (VS Code extension)
- **REST Client** (VS Code extension)
- **Talend API Tester** (Chrome/Firefox)

---

## 📋 Complete Testing Workflow

### Step 1: Login and Get Token

```bash
# Login as Admin
TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' | \
  jq -r '.data.token')

echo "Token: $TOKEN"
```

### Step 2: Test All Endpoints

```bash
# Get current user
curl -X GET 'http://127.0.0.1:8000/api/me?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"

# List projects
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"

# Get single project
curl -X GET 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"

# Create project
curl -X POST 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Project",
    "description": "Created via API",
    "status": "active"
  }'

# Update project
curl -X PUT 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Project Name"
  }'

# Delete project (Admin only)
curl -X DELETE 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"

# Logout
curl -X POST 'http://127.0.0.1:8000/api/logout?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"
```

---

## 🎯 Testing Different Roles

### Test as Admin (Full Access)
```bash
ADMIN_TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' | \
  jq -r '.data.token')

# Admin can delete
curl -X DELETE 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer $ADMIN_TOKEN"
# Expected: 200 OK
```

### Test as Manager (No Delete)
```bash
MANAGER_TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"manager@acme.com","password":"password"}' | \
  jq -r '.data.token')

# Manager can create
curl -X POST 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $MANAGER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Manager Project","status":"active"}'
# Expected: 201 Created

# Manager cannot delete
curl -X DELETE 'http://127.0.0.1:8000/api/projects/1?tenant=acme' \
  -H "Authorization: Bearer $MANAGER_TOKEN"
# Expected: 403 Forbidden
```

### Test as User (Read Only)
```bash
USER_TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"user@acme.com","password":"password"}' | \
  jq -r '.data.token')

# User can view
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $USER_TOKEN"
# Expected: 200 OK

# User cannot create
curl -X POST 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $USER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"User Project","status":"active"}'
# Expected: 403 Forbidden
```

---

## 🔍 Testing Tenant Isolation

```bash
# Login to Acme
ACME_TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' | \
  jq -r '.data.token')

# Login to Beta
BETA_TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=beta' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@beta.com","password":"password"}' | \
  jq -r '.data.token')

# Get Acme projects
echo "Acme Projects:"
curl -s 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $ACME_TOKEN" | jq '.data[].name'

# Get Beta projects (should be different)
echo "Beta Projects:"
curl -s 'http://127.0.0.1:8000/api/projects?tenant=beta' \
  -H "Authorization: Bearer $BETA_TOKEN" | jq '.data[].name'
```

---

## 🚫 Testing Error Cases

### Test Invalid Tenant
```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=invalid' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
# Expected: 404 Not Found
```

### Test Inactive Tenant
```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=gamma' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@gamma.com","password":"password"}'
# Expected: 403 Forbidden
```

### Test Missing Tenant Parameter
```bash
curl -X POST 'http://127.0.0.1:8000/api/login' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
# Expected: 400 Bad Request
```

### Test Invalid Credentials
```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"wrongpassword"}'
# Expected: 422 Validation Error
```

### Test Unauthorized Access
```bash
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme'
# Expected: 401 Unauthenticated (no token provided)
```

---

## 📊 Response Status Codes

| Code | Meaning | When You'll See It |
|------|---------|-------------------|
| 200 | OK | Successful GET, PUT, DELETE |
| 201 | Created | Successful POST (create) |
| 400 | Bad Request | Missing tenant parameter |
| 401 | Unauthorized | Missing or invalid token |
| 403 | Forbidden | Insufficient permissions or inactive tenant |
| 404 | Not Found | Tenant or resource doesn't exist |
| 422 | Validation Error | Invalid input data |
| 500 | Server Error | Something went wrong on server |

---

## 💡 Pro Tips

### 1. Save Token to Variable
```bash
# Save token for reuse
TOKEN=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' | \
  jq -r '.data.token')

# Use it in subsequent requests
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"
```

### 2. Pretty Print JSON
```bash
# Add | jq for formatted output
curl -s 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $TOKEN" | jq
```

### 3. Show HTTP Status Code
```bash
# Add -w "%{http_code}" to see status
curl -s -w "\nHTTP Status: %{http_code}\n" \
  'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer $TOKEN"
```

### 4. Create Test Script
Save this as `test_api.sh`:
```bash
#!/bin/bash
BASE_URL="http://127.0.0.1:8000/api"
TENANT="acme"

# Login
echo "Logging in..."
TOKEN=$(curl -s -X POST "$BASE_URL/login?tenant=$TENANT" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' | \
  jq -r '.data.token')

echo "Token: ${TOKEN:0:20}..."

# Test endpoints
echo "Getting projects..."
curl -s "$BASE_URL/projects?tenant=$TENANT" \
  -H "Authorization: Bearer $TOKEN" | jq '.data | length'

echo "Done!"
```

---

## 🎓 Learning Resources

- **cURL Documentation**: https://curl.se/docs/
- **HTTP Methods**: https://developer.mozilla.org/en-US/docs/Web/HTTP/Methods
- **REST API Best Practices**: https://restfulapi.net/
- **JSON Format**: https://www.json.org/

---

## ✅ Quick Verification

Run this to verify everything works:

```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}' && \
echo "\n✅ API is working!"
```

---

**Remember:** Browsers can only do GET requests from the address bar. Use proper tools for POST/PUT/DELETE! 🚀
