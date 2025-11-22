# 🌐 Browser vs API Tools - Quick Guide

## ❌ What Doesn't Work in Browser

When you type a URL in your browser's address bar, it only sends **GET** requests.

```
❌ http://127.0.0.1:8000/api/login?tenant=acme
   Error: "Method Not Allowed" - This is CORRECT behavior!
   
   Why? Login requires POST method with credentials in body.
   Browser address bar = GET only = Won't work for login
```

---

## ✅ What DOES Work in Browser

### 1. Root Endpoint (GET)
```
✅ http://127.0.0.1:8000/
   Returns: JSON with app info
```

### 2. API Documentation (if you add a route)
```
✅ http://127.0.0.1:8000/docs
   (Would need to be implemented)
```

---

## 🔧 How to Test the API Properly

### Method 1: cURL (Terminal/Command Line)

**Copy and paste this:**
```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
```

**You'll get:**
```json
{
  "success": true,
  "message": "Login successful.",
  "data": {
    "user": {...},
    "token": "1|abc123..."
  }
}
```

---

### Method 2: Postman (Visual Tool)

1. **Download Postman**: https://www.postman.com/downloads/
2. **Create New Request**:
   - Method: `POST`
   - URL: `http://127.0.0.1:8000/api/login?tenant=acme`
   - Headers: `Content-Type: application/json`
   - Body (raw JSON):
     ```json
     {
       "email": "admin@acme.com",
       "password": "password"
     }
     ```
3. **Click Send**

---

### Method 3: VS Code Extension

1. **Install "Thunder Client"** or **"REST Client"** extension
2. **Create a new request**
3. **Same settings as Postman**

---

## 📊 HTTP Methods Explained

| Method | What It Does | Browser Support | Example |
|--------|--------------|-----------------|---------|
| **GET** | Read/Retrieve data | ✅ Yes | Get list of projects |
| **POST** | Create new data | ❌ No | Login, Create project |
| **PUT** | Update existing data | ❌ No | Update project |
| **DELETE** | Delete data | ❌ No | Delete project |

**Key Point:** Browser address bar = GET only!

---

## 🎯 Quick Comparison

### ❌ Typing in Browser
```
http://127.0.0.1:8000/api/login?tenant=acme
↓
Sends: GET request
↓
Result: ❌ "Method Not Allowed"
↓
Why: Login needs POST, not GET
```

### ✅ Using cURL
```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
↓
Sends: POST request with credentials
↓
Result: ✅ Token received
↓
Why: Correct method with correct data
```

---

## 🚀 Your Next Steps

### Step 1: Choose a Tool
- **Easy**: Postman (visual, beginner-friendly)
- **Fast**: cURL (command line, already installed)
- **Integrated**: VS Code extension (if you use VS Code)

### Step 2: Test Login
Use one of the methods above to login and get a token.

### Step 3: Test Other Endpoints
Once you have a token, test the projects API:

```bash
# Replace YOUR_TOKEN with the token from login
curl -X GET 'http://127.0.0.1:8000/api/projects?tenant=acme' \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 💡 Remember

1. **Browser address bar** = Only for GET requests
2. **API testing** = Use proper tools (cURL, Postman, etc.)
3. **Login endpoint** = Requires POST method
4. **This is normal** = Not an error, just how HTTP works!

---

## 📚 More Help

- **Full API Guide**: See `API_TESTING_GUIDE.md`
- **API Documentation**: See `API_DOCUMENTATION.md`
- **Quick Start**: See `QUICK_START.md`

---

## ✅ Verify It's Working

Run this in your terminal:

```bash
curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}'
```

If you see a token in the response, **everything is working perfectly!** 🎉

The "Method Not Allowed" error you saw in the browser is actually **proof that the API is working correctly** - it's properly rejecting GET requests to the login endpoint! ✅
