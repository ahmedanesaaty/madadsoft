<div class="w-full max-w-md mx-auto">
    <!-- Large Admin Logo Container -->
    <div class="relative mb-8 group">
        <!-- Glow Effect -->
        <div class="absolute -inset-4 bg-gradient-to-r from-indigo-700 to-purple-800 rounded-3xl opacity-20 blur-xl group-hover:opacity-30 transition-all duration-500"></div>
        
        <!-- Main Logo Card -->
        <div class="relative bg-gradient-to-br from-indigo-700 to-purple-800 rounded-2xl p-8 shadow-2xl transform transition-all duration-500 group-hover:scale-[1.02] overflow-hidden border border-white/10">
            <!-- Decorative Elements -->
            <div class="absolute -right-8 -top-8 w-36 h-36 bg-white/5 rounded-full"></div>
            <div class="absolute -left-8 -bottom-8 w-28 h-28 bg-white/5 rounded-full"></div>
            
            <div class="relative z-10">
                <!-- Large MS Icon with Shield -->
                <div class="flex justify-center mb-6">
                    <div class="relative">
                        <!-- Shield Background -->
                        <div class="absolute inset-0 bg-white/10 backdrop-blur-sm rounded-2xl transform rotate-6 scale-105"></div>
                        <!-- MS Icon -->
                        <div class="relative bg-white/5 p-6 rounded-2xl backdrop-blur-sm border border-white/20 shadow-lg">
                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" class="drop-shadow-lg">
                                <rect width="80" height="80" rx="16" fill="url(#adminGradient)"/>
                                <path d="M20 25V55H36V25H20ZM32 50H24V30H32V50Z" fill="white"/>
                                <path d="M44 25V55H60V25H44ZM56 50H48V30H56V50Z" fill="white"/>
                                <defs>
                                    <linearGradient id="adminGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#4F46E5" />
                                        <stop offset="100%" stop-color="#8B5CF6" />
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Brand Name -->
                <div class="text-center">
                    <h1 class="text-3xl font-black text-white tracking-tight mb-1 drop-shadow-md">
                        لوحة تحكم مدى سوفت
                    </h1>
                    <div class="flex items-center justify-center space-x-2 mt-2">
                        <span class="text-base font-medium text-indigo-100">MadaSoft Admin Panel</span>
                        <span class="px-2 py-0.5 bg-yellow-400 text-indigo-900 text-xs font-bold rounded-full">MS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
            تسجيل دخول المسؤول
        </h2>
        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
            الرجاء إدخال بيانات الاعتماد الخاصة بك للوصول إلى لوحة التحكم
        </p>
    </div>
</div>

<style>
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.02); }
    }
    
    .animate-pulse-slow {
        animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    .bg-gradient-to-br {
        background-size: 200% 200%;
        animation: gradient 8s ease infinite;
    }
    
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
</style>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\filament\custom\admin-login-header.blade.php ENDPATH**/ ?>