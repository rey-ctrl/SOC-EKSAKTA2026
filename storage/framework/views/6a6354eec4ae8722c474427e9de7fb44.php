<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'logo' => 'img/logo.png',
    'logo2' => 'img/logo-2.png',
    'logo3' => 'img/logo-3.png',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'logo' => 'img/logo.png',
    'logo2' => 'img/logo-2.png',
    'logo3' => 'img/logo-3.png',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<header class="header-section absolute top-0 left-0 w-full z-[110] py-[15px] md:py-[25px] transition-all duration-300">
    <div class="container mx-auto px-6">
        <div class="flex items-center justify-between">
            <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-4">
                
                <img src="<?php echo e(asset($logo)); ?>" alt="Logo" class="max-h-[50px] md:max-h-[65px] w-auto object-contain">
                
                
                <div class="w-[1px] h-[30px] bg-secondary/20 hidden md:block"></div>
                
                
                <img src="<?php echo e(asset($logo2)); ?>" alt="Logo2" class="max-h-[50px] md:max-h-[65px] w-auto object-contain">

                
                <div class="w-[1px] h-[30px] bg-secondary/20 hidden md:block"></div>
                
                
                <img src="<?php echo e(asset($logo3)); ?>" alt="Logo3" class="max-h-[50px] md:max-h-[65px] w-auto object-contain">
            </a>
            
            <!-- Desktop Nav -->
                <nav class="hidden lg:block">
                    <ul class="flex space-x-10">
                        <li><a href="<?php echo e(url('/')); ?>" class="nav-link <?php echo e(request()->is('/') ? 'text-violet' : ''); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('development')); ?>" class="nav-link <?php echo e(request()->routeIs('development') ? 'text-violet' : ''); ?>">Perlombaan</a></li>
                        <li><a href="<?php echo e(route('development')); ?>" class="nav-link <?php echo e(request()->is('contact*') ? 'text-violet' : ''); ?>">Contact</a></li>
                       <li><a href="<?php echo e(route('about.soc')); ?>" class="nav-link <?php echo e(request()->routeIs('about.soc') ? 'text-violet' : ''); ?>">About Soc</a></li>
                        
                    </ul>
                </nav>

                <!-- Hamburger Button (Hanya muncul di Mobile/Tablet) -->
                <div class="lg:hidden">
                    <button id="mobile-menu-button" class="text-white text-3xl focus:outline-none hover:text-blue transition-colors p-2">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>  

        <!-- Mobile Menu Overlay Container -->
        <div id="mobile-menu" class="fixed inset-0 bg-darker/95 backdrop-blur-xl flex flex-col items-center justify-center translate-x-full transition-transform duration-500 z-[120] lg:hidden">
            <!-- Close Button -->
            <button id="close-menu" class="absolute top-8 right-8 text-white text-4xl hover:text-blue transition-colors p-2">
                <i class="fa fa-times"></i>
            </button>

            <!-- Mobile Navigation Links -->
            <ul class="text-center space-y-10">
                <li><a href="<?php echo e(url('/')); ?>" class="text-2xl font-black uppercase text-white hover:text-blue transition-all">Home</a></li>
                <li><a href="<?php echo e(url('/games')); ?>" class="text-2xl font-black uppercase text-white hover:text-blue transition-all">Games</a></li>
                <li><a href="<?php echo e(url('/reviews')); ?>" class="text-2xl font-black uppercase text-white hover:text-blue transition-all">Reviews</a></li>
                <li><a href="<?php echo e(url('/blog')); ?>" class="text-2xl font-black uppercase text-white hover:text-blue transition-all">News</a></li>
                <li><a href="<?php echo e(url('/contact')); ?>" class="text-2xl font-black uppercase text-white hover:text-blue transition-all">Contact</a></li>
            </ul>
        </div>
    </header>

    <script>
        /**
         * Logic untuk interaksi menu mobile
         */
        document.addEventListener('DOMContentLoaded', function() {
            const openBtn = document.getElementById('mobile-menu-button');
            const closeBtn = document.getElementById('close-menu');
            const mobileMenu = document.getElementById('mobile-menu');
            const body = document.body;

            // Buka Menu
            openBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('translate-x-full');
                // Mencegah scroll pada body saat menu terbuka
                body.style.overflow = 'hidden';
            });

            // Tutup Menu
            const closeMenuLogic = () => {
                mobileMenu.classList.add('translate-x-full');
                body.style.overflow = 'auto';
            };

            closeBtn.addEventListener('click', closeMenuLogic);

            // Tutup menu jika link diklik
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', closeMenuLogic);
            });
        });
    </script><?php /**PATH C:\Users\Adit\Documents\My Life\Project\Self Learning\eksakta\resources\views/components/navbar.blade.php ENDPATH**/ ?>