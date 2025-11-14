<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'School Management System') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=open-sans:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CDN fallback so page looks styled even without Vite -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-background text-foreground">
    <!-- Navigation -->
    <nav class="bg-background/95 backdrop-blur-sm border-b border-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-2xl font-black text-primary" style="font-family: 'Montserrat', sans-serif;">
                            EduManage
                        </h1>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#home" class="text-foreground hover:text-primary px-3 py-2 text-sm font-medium transition-colors">Dashboard</a>
                        <a href="#features" class="text-foreground hover:text-primary px-3 py-2 text-sm font-medium transition-colors">Features</a>
                        <a href="#about" class="text-foreground hover:text-primary px-3 py-2 text-sm font-medium transition-colors">About</a>
                        <a href="#contact" class="text-foreground hover:text-primary px-3 py-2 text-sm font-medium transition-colors">Contact</a>
                    </div>
                </div>

                <!-- Auth Links -->
                <div class="flex items-center space-x-4">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-foreground hover:text-primary px-3 py-2 text-sm font-medium transition-colors">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-foreground hover:text-primary px-3 py-2 text-sm font-medium transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-primary text-primary-foreground px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative bg-gradient-to-br from-background to-muted py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="space-y-4">
                        <h1 class="text-4xl lg:text-6xl font-black text-foreground leading-tight" style="font-family: 'Montserrat', sans-serif;">
                            Empowering Education Through
                            <span class="text-primary">Smart Management</span>
                        </h1>
                        <p class="text-xl text-muted-foreground leading-relaxed" style="font-family: 'Open Sans', sans-serif;">
                            Streamline your school's operations with our comprehensive result management system. Track student progress, manage grades, and foster academic excellence.
                        </p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        @guest
                            <a href="{{ route('register') }}" class="bg-primary text-primary-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary/90 transition-colors text-center">
                                Get Started Today
                            </a>
                            <a href="{{ route('login') }}" class="border border-border text-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-muted transition-colors text-center">
                                Sign In
                            </a>
                        @else
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isTeacher() ? route('teacher.dashboard') : route('student.dashboard')) }}" class="bg-primary text-primary-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary/90 transition-colors text-center">
                                Go to Dashboard
                            </a>
                        @endguest
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 pt-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary">{{ $stats['total_students'] }}+</div>
                            <div class="text-sm text-muted-foreground">Students</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary">{{ $stats['total_teachers'] }}+</div>
                            <div class="text-sm text-muted-foreground">Teachers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary">{{ $stats['total_courses'] }}+</div>
                            <div class="text-sm text-muted-foreground">Courses</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-primary">{{ $stats['total_exams'] }}+</div>
                            <div class="text-sm text-muted-foreground">Exams</div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-card rounded-2xl p-8 shadow-xl border border-border">
                        <img src="/placeholder.svg?height=400&width=500" 
                             alt="Modern Digital Classroom" 
                             class="w-full h-auto rounded-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-4 mb-16">
                <h2 class="text-3xl lg:text-5xl font-black text-foreground" style="font-family: 'Montserrat', sans-serif;">
                    Comprehensive School Management
                </h2>
                <p class="text-xl text-muted-foreground max-w-3xl mx-auto" style="font-family: 'Open Sans', sans-serif;">
                    Everything you need to manage your educational institution efficiently and effectively.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-card rounded-xl p-8 border border-border hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-card-foreground mb-4" style="font-family: 'Montserrat', sans-serif;">
                        Grade Management
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Efficiently track and manage student grades with our intuitive grading system. Generate reports and analyze performance trends.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-card rounded-xl p-8 border border-border hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-secondary rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-secondary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-card-foreground mb-4" style="font-family: 'Montserrat', sans-serif;">
                        Student Portal
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Students can access their results, download certificates, and track their academic progress through a dedicated portal.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-card rounded-xl p-8 border border-border hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-chart-3 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-card-foreground mb-4" style="font-family: 'Montserrat', sans-serif;">
                        Teacher Dashboard
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Teachers can manage their classes, input grades, create exams, and generate detailed performance reports.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-card rounded-xl p-8 border border-border hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-chart-4 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-card-foreground mb-4" style="font-family: 'Montserrat', sans-serif;">
                        Admin Control
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Complete administrative control over users, courses, classes, and system settings with comprehensive management tools.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-card rounded-xl p-8 border border-border hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-chart-5 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-card-foreground mb-4" style="font-family: 'Montserrat', sans-serif;">
                        PDF Reports
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Generate and download professional PDF reports for individual students or entire classes with detailed analytics.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-card rounded-xl p-8 border border-border hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-card-foreground mb-4" style="font-family: 'Montserrat', sans-serif;">
                        Secure & Reliable
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Built with security in mind, featuring role-based access control and data protection to keep your information safe.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-muted">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <h2 class="text-3xl lg:text-5xl font-black text-muted-foreground" style="font-family: 'Montserrat', sans-serif;">
                        About EduManage
                    </h2>
                    <p class="text-lg text-muted-foreground leading-relaxed" style="font-family: 'Open Sans', sans-serif;">
                        EduManage is a comprehensive school result management system designed to streamline educational operations and enhance the learning experience for students, teachers, and administrators.
                    </p>
                    <p class="text-lg text-muted-foreground leading-relaxed" style="font-family: 'Open Sans', sans-serif;">
                        Our platform provides powerful tools for grade management, student tracking, and administrative oversight, all while maintaining the highest standards of security and user experience.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-muted-foreground">Easy-to-use interface for all user types</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-muted-foreground">Comprehensive reporting and analytics</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-muted-foreground">Secure data management and privacy protection</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="bg-background rounded-2xl p-8 shadow-xl border border-border">
                        <img src="/placeholder.svg?height=400&width=500" 
                             alt="Educational Collaboration" 
                             class="w-full h-auto rounded-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="py-20 bg-primary">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="space-y-8">
                <h2 class="text-3xl lg:text-5xl font-black text-primary-foreground" style="font-family: 'Montserrat', sans-serif;">
                    Ready to Transform Your School?
                </h2>
                <p class="text-xl text-primary-foreground/90 max-w-2xl mx-auto" style="font-family: 'Open Sans', sans-serif;">
                    Join thousands of educational institutions that trust EduManage for their student result management needs.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @guest
                        <a href="{{ route('register') }}" class="bg-background text-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-background/90 transition-colors">
                            Start Free Trial
                        </a>
                        <a href="{{ route('login') }}" class="border border-primary-foreground text-primary-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-primary-foreground/10 transition-colors">
                            Sign In Now
                        </a>
                    @else
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isTeacher() ? route('teacher.dashboard') : route('student.dashboard')) }}" class="bg-background text-foreground px-8 py-4 rounded-lg text-lg font-semibold hover:bg-background/90 transition-colors">
                            Access Your Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-background border-t border-border py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <h3 class="text-2xl font-black text-primary" style="font-family: 'Montserrat', sans-serif;">
                        EduManage
                    </h3>
                    <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                        Empowering education through smart management solutions.
                    </p>
                </div>
                <div class="space-y-4">
                    <h4 class="font-semibold text-foreground">Quick Links</h4>
                    <div class="space-y-2">
                        <a href="#home" class="block text-muted-foreground hover:text-primary transition-colors">Dashboard</a>
                        <a href="#features" class="block text-muted-foreground hover:text-primary transition-colors">Features</a>
                        <a href="#about" class="block text-muted-foreground hover:text-primary transition-colors">About</a>
                    </div>
                </div>
                <div class="space-y-4">
                    <h4 class="font-semibold text-foreground">Account</h4>
                    <div class="space-y-2">
                        @guest
                            <a href="{{ route('login') }}" class="block text-muted-foreground hover:text-primary transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="block text-muted-foreground hover:text-primary transition-colors">Register</a>
                        @else
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isTeacher() ? route('teacher.dashboard') : route('student.dashboard')) }}" class="block text-muted-foreground hover:text-primary transition-colors">Dashboard</a>
                        @endguest
                    </div>
                </div>
                <div class="space-y-4">
                    <h4 class="font-semibold text-foreground">Contact</h4>
                    <div class="space-y-2">
                        <p class="text-muted-foreground">support@edumanage.com</p>
                        <p class="text-muted-foreground">+1 (555) 123-4567</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-border mt-8 pt-8 text-center">
                <p class="text-muted-foreground" style="font-family: 'Open Sans', sans-serif;">
                    © {{ date('Y') }} EduManage. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
