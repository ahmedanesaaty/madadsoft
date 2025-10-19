<div class="w-full max-w-md mx-auto">
    <!-- Large Logo Container -->
    <div class="relative mb-8 group">
        <!-- Glow Effect -->
        <div class="absolute -inset-4 bg-gradient-to-r from-orange-500 to-amber-600 rounded-3xl opacity-20 blur-xl group-hover:opacity-30 transition-all duration-500"></div>
        
        <!-- Main Logo Card -->
        <div class="relative bg-gradient-to-br from-orange-600 to-amber-700 rounded-2xl p-6 shadow-2xl transform transition-all duration-500 group-hover:scale-[1.02] overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/5 rounded-full"></div>
            <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-white/5 rounded-full"></div>
            
            <div class="relative z-10">
                <!-- Large MS Icon -->
                <div class="flex justify-center mb-6">
                    <div class="bg-white/10 p-5 rounded-2xl backdrop-blur-sm border border-white/20 shadow-lg">
                        <svg width="80" height="80" viewBox="0 0 80 80" fill="none" class="drop-shadow-lg">
                            <rect width="80" height="80" rx="16" fill="url(#largeLogoGradient)"/>
                            <path d="M20 25V55H36V25H20ZM32 50H24V30H32V50Z" fill="white"/>
                            <path d="M44 25V55H60V25H44ZM56 50H48V30H56V50Z" fill="white"/>
                            <defs>
                                <linearGradient id="largeLogoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#f97316" />
                                    <stop offset="100%" stop-color="#fb923c" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                </div>

                <!-- Brand Name -->
                <div class="text-center">
                    <h1 class="text-4xl font-black text-white tracking-tight mb-1 drop-shadow-md">
                        مدى سوفت
                    </h1>
                    <div class="flex items-center justify-center space-x-2">
                        <span class="text-lg font-medium text-orange-100">MadaSoft</span>
                        <span class="px-2 py-0.5 bg-yellow-400 text-orange-900 text-sm font-bold rounded-full">MS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Message -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
            مرحباً بك في نظام مدى سوفت
        </h2>
        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
            نظام إدارة متكامل مصمم خصيصاً لتلبية جميع احتياجاتك
        </p>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
    }
</style>
<?php /**PATH C:\xampp\htdocs\madadsoft\resources\views\filament\custom\login-header.blade.php ENDPATH**/ ?>