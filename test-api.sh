#!/bin/bash
# Quick API Test Script for Multi-Tenant SaaS

echo "🚀 Multi-Tenant API Manual Test"
echo "================================"
echo ""

# Check if server is running
if ! curl -s http://127.0.0.1:8000 > /dev/null 2>&1; then
    echo "❌ Server is not running!"
    echo "Run: php artisan serve"
    exit 1
fi

echo "✅ Server is running"
echo ""

# Test 1: Login as Acme Admin
echo "📝 Test 1: Login as Acme Admin"
echo "--------------------------------"
RESPONSE=$(curl -s -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"admin@acme.com","password":"password"}')

echo "$RESPONSE" | python3 -m json.tool 2>/dev/null || echo "$RESPONSE"
echo ""

# Extract token
TOKEN=$(echo "$RESPONSE" | python3 -c "import sys, json; print(json.load(sys.stdin)['data']['token'])" 2>/dev/null)

if [ -z "$TOKEN" ]; then
    echo "❌ Failed to get token!"
    exit 1
fi

echo "✅ Token received: ${TOKEN:0:20}..."
echo ""

# Test 2: Get Projects
echo "📝 Test 2: Get Projects for Acme"
echo "--------------------------------"
curl -s -X GET "http://127.0.0.1:8000/api/projects?tenant=acme" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" | python3 -m json.tool
echo ""

# Test 3: Create Project
echo "📝 Test 3: Create New Project"
echo "--------------------------------"
curl -s -X POST "http://127.0.0.1:8000/api/projects?tenant=acme" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "name": "Manual Test Project",
    "description": "Created via test script",
    "status": "active"
  }' | python3 -m json.tool
echo ""

# Test 4: Get User Info
echo "📝 Test 4: Get Current User Info"
echo "--------------------------------"
curl -s -X GET "http://127.0.0.1:8000/api/me?tenant=acme" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN" | python3 -m json.tool
echo ""

echo "🎉 All tests completed!"
echo ""
echo "💡 Your token for manual testing:"
echo "$TOKEN"
