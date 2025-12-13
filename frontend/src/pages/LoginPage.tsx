import { useState } from 'react'
import { WaitlistHero } from '@/components/ui/waitlist-hero'
import { Lock, Mail, Building2, Loader2, CheckCircle2 } from 'lucide-react'

export default function LoginPage() {
    const [tenant, setTenant] = useState('')
    const [email, setEmail] = useState('')
    const [password, setPassword] = useState('')
    const [error, setError] = useState('')
    const [loading, setLoading] = useState(false)
    const [showWaitlist, setShowWaitlist] = useState(true)

    const handleLogin = async (e: React.FormEvent) => {
        e.preventDefault()
        setError('')
        setLoading(true)

        try {
            // Get CSRF token
            await fetch('/sanctum/csrf-cookie', {
                credentials: 'include',
            })

            // Attempt login
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                credentials: 'include',
                body: JSON.stringify({
                    tenant,
                    email,
                    password,
                }),
            })

            const data = await response.json()

            if (response.ok) {
                // Redirect to dashboard
                window.location.href = '/dashboard.html'
            } else {
                setError(data.message || 'Login failed. Please check your credentials.')
            }
        } catch (err) {
            setError('An error occurred. Please try again.')
            console.error('Login error:', err)
        } finally {
            setLoading(false)
        }
    }

    if (showWaitlist) {
        return (
            <div className="relative">
                <WaitlistHero />
                {/* Floating button to switch to login */}
                <button
                    onClick={() => setShowWaitlist(false)}
                    className="fixed top-8 right-8 z-50 px-6 py-3 bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 rounded-full text-white font-medium transition-all hover:scale-105"
                >
                    Sign In Instead
                </button>
            </div>
        )
    }

    return (
        <div className="min-h-screen bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950 flex items-center justify-center p-4">
            {/* Animated background */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,rgba(120,119,198,0.1),transparent_50%)]" />
                <div className="absolute top-0 -left-4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-blob" />
                <div className="absolute top-0 -right-4 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-blob animation-delay-2000" />
                <div className="absolute -bottom-8 left-20 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-blob animation-delay-4000" />
            </div>

            {/* Login Card */}
            <div className="relative w-full max-w-md">
                {/* Floating button to switch back to waitlist */}
                <button
                    onClick={() => setShowWaitlist(true)}
                    className="absolute -top-16 left-0 px-4 py-2 text-sm text-zinc-400 hover:text-white transition-colors"
                >
                    ← Back to Waitlist
                </button>

                <div className="bg-zinc-900/50 backdrop-blur-xl border border-zinc-800 rounded-2xl shadow-2xl p-8">
                    {/* Logo and Title */}
                    <div className="text-center mb-8">
                        <div className="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-blue-500 rounded-2xl mb-4 shadow-lg shadow-purple-500/20">
                            <Lock className="w-8 h-8 text-white" />
                        </div>
                        <h1 className="text-3xl font-bold text-white mb-2">Welcome Back</h1>
                        <p className="text-zinc-400">Sign in to your multi-tenant account</p>
                    </div>

                    {/* Login Form */}
                    <form onSubmit={handleLogin} className="space-y-5">
                        {/* Tenant Selection */}
                        <div className="space-y-2">
                            <label htmlFor="tenant" className="block text-sm font-medium text-zinc-300">
                                <Building2 className="inline w-4 h-4 mr-2" />
                                Organization
                            </label>
                            <select
                                id="tenant"
                                value={tenant}
                                onChange={(e) => setTenant(e.target.value)}
                                required
                                className="w-full px-4 py-3 bg-zinc-800/50 border border-zinc-700 rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                            >
                                <option value="">Select your organization</option>
                                <option value="acme">Acme Corporation</option>
                                <option value="beta">Beta Industries</option>
                            </select>
                        </div>

                        {/* Email Input */}
                        <div className="space-y-2">
                            <label htmlFor="email" className="block text-sm font-medium text-zinc-300">
                                <Mail className="inline w-4 h-4 mr-2" />
                                Email Address
                            </label>
                            <input
                                type="email"
                                id="email"
                                value={email}
                                onChange={(e) => setEmail(e.target.value)}
                                required
                                placeholder="you@example.com"
                                className="w-full px-4 py-3 bg-zinc-800/50 border border-zinc-700 rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                            />
                        </div>

                        {/* Password Input */}
                        <div className="space-y-2">
                            <label htmlFor="password" className="block text-sm font-medium text-zinc-300">
                                <Lock className="inline w-4 h-4 mr-2" />
                                Password
                            </label>
                            <input
                                type="password"
                                id="password"
                                value={password}
                                onChange={(e) => setPassword(e.target.value)}
                                required
                                placeholder="Enter your password"
                                className="w-full px-4 py-3 bg-zinc-800/50 border border-zinc-700 rounded-xl text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                            />
                        </div>

                        {/* Error Message */}
                        {error && (
                            <div className="p-4 bg-red-500/10 border border-red-500/20 rounded-xl text-red-400 text-sm">
                                {error}
                            </div>
                        )}

                        {/* Submit Button */}
                        <button
                            type="submit"
                            disabled={loading}
                            className="w-full py-3 px-4 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-lg shadow-purple-500/20 flex items-center justify-center gap-2"
                        >
                            {loading ? (
                                <>
                                    <Loader2 className="w-5 h-5 animate-spin" />
                                    Signing in...
                                </>
                            ) : (
                                <>
                                    <CheckCircle2 className="w-5 h-5" />
                                    Sign In
                                </>
                            )}
                        </button>
                    </form>

                    {/* Demo Credentials */}
                    <div className="mt-8 p-5 bg-zinc-800/30 border border-zinc-700/50 rounded-xl">
                        <p className="text-xs font-semibold text-zinc-400 mb-4 uppercase tracking-wider">
                            Demo Credentials
                        </p>
                        <div className="space-y-3.5 text-sm">
                            <div className="text-zinc-300">
                                <div className="font-semibold text-purple-400 mb-1.5">Admin</div>
                                <div className="flex flex-col gap-1.5 pl-2">
                                    <div className="flex items-center gap-2">
                                        <span className="text-zinc-500 text-xs w-16">Email:</span>
                                        <code className="text-xs bg-zinc-800 px-2.5 py-1 rounded">admin@acme.com</code>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <span className="text-zinc-500 text-xs w-16">Pass:</span>
                                        <code className="text-xs bg-zinc-800 px-2.5 py-1 rounded">password</code>
                                    </div>
                                </div>
                            </div>
                            <div className="text-zinc-300">
                                <div className="font-semibold text-blue-400 mb-1.5">Manager</div>
                                <div className="flex flex-col gap-1.5 pl-2">
                                    <div className="flex items-center gap-2">
                                        <span className="text-zinc-500 text-xs w-16">Email:</span>
                                        <code className="text-xs bg-zinc-800 px-2.5 py-1 rounded">manager@acme.com</code>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <span className="text-zinc-500 text-xs w-16">Pass:</span>
                                        <code className="text-xs bg-zinc-800 px-2.5 py-1 rounded">password</code>
                                    </div>
                                </div>
                            </div>
                            <div className="text-zinc-300">
                                <div className="font-semibold text-green-400 mb-1.5">User</div>
                                <div className="flex flex-col gap-1.5 pl-2">
                                    <div className="flex items-center gap-2">
                                        <span className="text-zinc-500 text-xs w-16">Email:</span>
                                        <code className="text-xs bg-zinc-800 px-2.5 py-1 rounded">user@acme.com</code>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <span className="text-zinc-500 text-xs w-16">Pass:</span>
                                        <code className="text-xs bg-zinc-800 px-2.5 py-1 rounded">password</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <style>{`
        @keyframes blob {
          0%, 100% { transform: translate(0, 0) scale(1); }
          25% { transform: translate(20px, -50px) scale(1.1); }
          50% { transform: translate(-20px, 20px) scale(0.9); }
          75% { transform: translate(50px, 50px) scale(1.05); }
        }
        .animate-blob {
          animation: blob 20s infinite;
        }
        .animation-delay-2000 {
          animation-delay: 2s;
        }
        .animation-delay-4000 {
          animation-delay: 4s;
        }
      `}</style>
        </div>
    )
}
