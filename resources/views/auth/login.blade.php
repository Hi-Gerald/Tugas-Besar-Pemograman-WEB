<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Monitoring Listrik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Card Container -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Illustration Section -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 px-6 py-8 flex flex-col items-center">
                    <!-- Icon SVG -->
                    <svg class="w-16 h-16 mb-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    
                    <!-- Illustration Placeholder -->
                    <div class="w-full mb-4">
                        <svg class="w-full h-40" viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                            <!-- Background -->
                            <rect width="300" height="200" fill="#e0f2fe"/>
                            
                            <!-- Grid tower -->
                            <line x1="150" y1="40" x2="150" y2="140" stroke="#0284c7" stroke-width="3"/>
                            <line x1="120" y1="80" x2="180" y2="80" stroke="#0284c7" stroke-width="2"/>
                            <line x1="110" y1="100" x2="190" y2="100" stroke="#0284c7" stroke-width="2"/>
                            <line x1="100" y1="120" x2="200" y2="120" stroke="#0284c7" stroke-width="2"/>
                            
                            <!-- Power lines -->
                            <path d="M 80 100 Q 150 50 220 100" stroke="#06b6d4" stroke-width="2" fill="none"/>
                            
                            <!-- Sun -->
                            <circle cx="250" cy="40" r="15" fill="#fbbf24"/>
                            
                            <!-- Panel left -->
                            <rect x="20" y="140" width="40" height="30" fill="#22c55e"/>
                            <rect x="25" y="145" width="8" height="8" fill="#16a34a"/>
                            <rect x="37" y="145" width="8" height="8" fill="#16a34a"/>
                            <rect x="25" y="157" width="8" height="8" fill="#16a34a"/>
                            <rect x="37" y="157" width="8" height="8" fill="#16a34a"/>
                            
                            <!-- Building left -->
                            <rect x="10" y="80" width="35" height="60" fill="#9ca3af"/>
                            <rect x="17" y="90" width="8" height="8" fill="#f0f9ff"/>
                            <rect x="30" y="90" width="8" height="8" fill="#f0f9ff"/>
                            <rect x="17" y="105" width="8" height="8" fill="#f0f9ff"/>
                            <rect x="30" y="105" width="8" height="8" fill="#f0f9ff"/>
                            <rect x="17" y="120" width="8" height="8" fill="#f0f9ff"/>
                            <rect x="30" y="120" width="8" height="8" fill="#f0f9ff"/>
                            
                            <!-- Building right -->
                            <rect x="255" y="70" width="30" height="70" fill="#9ca3af"/>
                            <rect x="261" y="80" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="272" y="80" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="261" y="95" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="272" y="95" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="261" y="110" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="272" y="110" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="261" y="125" width="7" height="7" fill="#f0f9ff"/>
                            <rect x="272" y="125" width="7" height="7" fill="#f0f9ff"/>
                        </svg>
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl font-bold text-center">
                        <span class="text-blue-600">⚡</span>
                        <span class="text-gray-800">Monitoring Listrik</span>
                    </h1>
                </div>

                <!-- Form Section -->
                <div class="px-6 py-8">
                    <!-- Session Status -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-red-600 text-sm font-medium">These credentials do not match our records.</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    Email
                                </span>
                            </label>
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus 
                                autocomplete="username"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                placeholder="Enter your email"
                            />
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    Password
                                </span>
                            </label>
                            <input 
                                id="password" 
                                type="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                placeholder="Enter your password"
                            />
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input 
                                id="remember_me" 
                                type="checkbox" 
                                name="remember"
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500"
                            >
                            <label for="remember_me" class="ms-2 text-sm text-gray-600">
                                Remember me
                            </label>
                        </div>

                        <!-- Login Button -->
                        <button 
                            type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 ease-in-out transform hover:scale-105"
                        >
                            Login
                        </button>
                    </form>

                    <!-- Footer Links -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            {{ __('Need help?') }}<br>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                                    {{ __('Forgot your password?') }}
                                </a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
