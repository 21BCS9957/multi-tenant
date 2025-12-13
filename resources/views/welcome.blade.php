<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi-Tenant SaaS Application</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Simple Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600">🏢 Multi-Tenant SaaS</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section (No Video) -->
    <div class="container mx-auto px-4 py-16">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">
                Welcome to Multi-Tenant SaaS Platform
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Secure, scalable, and isolated multi-tenant platform for managing your business projects and data
            </p>
        </div>

        <!-- Tenant Selection -->
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-semibold mb-6 text-center">Select Your Company to Login</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Acme Corporation -->
                <div class="border-2 border-blue-200 rounded-lg p-6 hover:border-blue-500 hover:shadow-lg transition-all">
                    <div class="text-center mb-4">
                        <div class="text-4xl mb-2">🏢</div>
                        <h3 class="text-xl font-bold text-gray-900">Acme Corporation</h3>
                        <p class="text-sm text-gray-600">Technology • Enterprise</p>
                    </div>
                    <div class="space-y-2 mb-4 text-sm text-gray-600">
                        <p><strong>Tenant Code:</strong> acme</p>
                        <p><strong>Status:</strong> <span class="text-green-600">✓ Active</span></p>
                    </div>
                    <a href="/login?tenant=acme" class="block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 transition-colors">
                        Login to Acme
                    </a>
                </div>

                <!-- Beta Industries -->
                <div class="border-2 border-green-200 rounded-lg p-6 hover:border-green-500 hover:shadow-lg transition-all">
                    <div class="text-center mb-4">
                        <div class="text-4xl mb-2">🏭</div>
                        <h3 class="text-xl font-bold text-gray-900">Beta Industries</h3>
                        <p class="text-sm text-gray-600">Manufacturing • Medium</p>
                    </div>
                    <div class="space-y-2 mb-4 text-sm text-gray-600">
                        <p><strong>Tenant Code:</strong> beta</p>
                        <p><strong>Status:</strong> <span class="text-green-600">✓ Active</span></p>
                    </div>
                    <a href="/login?tenant=beta" class="block w-full bg-green-600 text-white text-center py-2 rounded hover:bg-green-700 transition-colors">
                        Login to Beta
                    </a>
                </div>

                <!-- Gamma Solutions -->
                <div class="border-2 border-purple-200 rounded-lg p-6 hover:border-purple-500 hover:shadow-lg transition-all">
                    <div class="text-center mb-4">
                        <div class="text-4xl mb-2">🏪</div>
                        <h3 class="text-xl font-bold text-gray-900">Gamma Solutions</h3>
                        <p class="text-sm text-gray-600">Consulting • Small</p>
                    </div>
                    <div class="space-y-2 mb-4 text-sm text-gray-600">
                        <p><strong>Tenant Code:</strong> gamma</p>
                        <p><strong>Status:</strong> <span class="text-green-600">✓ Active</span></p>
                    </div>
                    <a href="/login?tenant=gamma" class="block w-full bg-purple-600 text-white text-center py-2 rounded hover:bg-purple-700 transition-colors">
                        Login to Gamma
                    </a>
                </div>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-2">Demo Credentials:</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="font-medium text-gray-700">Admin</p>
                        <p class="text-gray-600">admin@{tenant}.com</p>
                        <p class="text-gray-600">password</p>
                    </div>
                    <div>
                        <p class="font-medium text-gray-700">Manager</p>
                        <p class="text-gray-600">manager@{tenant}.com</p>
                        <p class="text-gray-600">password</p>
                    </div>
                    <div>
                        <p class="font-medium text-gray-700">User</p>
                        <p class="text-gray-600">user@{tenant}.com</p>
                        <p class="text-gray-600">password</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-semibold mb-6 text-center">Platform Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-start">
                    <div class="text-2xl mr-3">🔒</div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Complete Data Isolation</h3>
                        <p class="text-sm text-gray-600">Each tenant's data is completely isolated and secure</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="text-2xl mr-3">👥</div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Role-Based Access Control</h3>
                        <p class="text-sm text-gray-600">Admin, Manager, and User roles with specific permissions</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="text-2xl mr-3">📊</div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Project Management</h3>
                        <p class="text-sm text-gray-600">Create, manage, and track projects within your tenant</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="text-2xl mr-3">🚀</div>
                    <div>
                        <h3 class="font-semibold text-gray-900">RESTful API</h3>
                        <p class="text-sm text-gray-600">Full API access for integrations and automation</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- API Access Section -->
        <div class="max-w-4xl mx-auto bg-gray-900 text-white rounded-lg shadow-xl p-8">
            <h2 class="text-2xl font-semibold mb-4">API Access</h2>
            <p class="text-gray-300 mb-4">Access the API programmatically:</p>
            <div class="bg-gray-800 rounded p-4 font-mono text-sm overflow-x-auto">
                <div class="text-green-400"># Login via API</div>
                <div class="text-gray-300">curl -X POST 'http://127.0.0.1:8000/api/login?tenant=acme' \</div>
                <div class="text-gray-300 ml-4">-H "Content-Type: application/json" \</div>
                <div class="text-gray-300 ml-4">-d '{"email":"admin@acme.com","password":"password"}'</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-gray-600">
            <p class="text-sm">Multi-Tenant SaaS Application &copy; 2025</p>
            <p class="text-xs mt-2">Built with Laravel • Secure • Scalable • Production Ready</p>
        </div>
    </div>
</body>
</html>
