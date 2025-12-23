<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <title>Soc Eksakta</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Favicon -->
    <link href="<?php echo e(asset('img/logo-2.png')); ?>" rel="shortcut icon"/>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,400i,500,500i,700,700i,900,900i" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#ff205f',
                        secondary: '#081624',
                        blue: '#5ce1e6',
                        violet: '#5170ff',
                        rainy: '#5d16eb',
                        accent: '#b01ba5',
                        dark: '#0a1829',
                    },
                    fontFamily: {
                        roboto: ['Roboto', 'sans-serif'],
                    },
                    backgroundImage: {
                        'site-gradient': 'linear-gradient(to right, #5170ff 0%, #5ce1e6 100%)',
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer components {
            .site-btn {
                @apply inline-block text-white text-[14px] font-bold uppercase py-[13px] px-[35px] rounded-full bg-site-gradient shadow-[0_10px_20px_rgba(255,32,95,0.2)] transition-all duration-300 hover:translate-y-[-2px] hover:shadow-[0_15px_30px_rgba(255,32,95,0.3)] cursor-pointer;
            }
            .section-title {
                @apply text-white text-[36px] font-bold uppercase mb-[60px] relative pb-[20px];
            }
            .section-title::after {
                @apply content-[''] absolute bottom-0 left-0 w-[80px] h-[4px] bg-blue;
            }
            .nav-link {
                @apply text-white font-bold uppercase text-[14px] tracking-wider hover:text-violet transition-all duration-300;
            }
            .social-float {
                @apply w-12 h-12 flex items-center justify-center rounded-full text-white mb-3 shadow-lg transition-all duration-300 hover:scale-110 hover:-translate-x-1;
            }
            .countdown-item {
                @apply bg-dark/50 backdrop-blur-md border-b-8 border-violet p-6 md:p-12 rounded-2xl shadow-2xl flex flex-col items-center min-w-[100px] md:min-w-[200px] transition-transform hover:scale-105;
            }
            .countdown-value {
                @apply text-violet text-5xl md:text-9xl font-black mb-2 tracking-tighter;
            }
            .countdown-label {
                @apply text-gray-400 text-xs md:text-lg uppercase font-black tracking-[5px];
            }
        }
    </style>
</head>
<body class="font-roboto leading-relaxed text-gray-300 relative">
    <!-- Page Preloder -->
    <div id="preloder" class="fixed inset-0 z-[999999] bg-white flex items-center justify-center transition-opacity duration-500">
        <div class="loader w-12 h-12 border-[3px] border-violet border-t-transparent rounded-full animate-spin"></div>
    </div>

    <!-- Panggil Komponen Navbar Blade -->
    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

    <!-- Floating Social Media -->
    <div class="fixed bottom-6 right-6 z-[100] flex flex-col items-end">
    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SOC%20Eksakta" 
       target="_blank"
       class="social-float bg-[#25D366] shadow-[0_10px_25px_rgba(37,211,102,0.4)]">
        <i class="fa fa-whatsapp text-2xl text-white"></i>
    </a>
</div>

    <!-- Static Hero Section -->
    <section class="hero-section h-screen flex items-center relative bg-cover bg-center" style="background-image: url('<?php echo e(asset('img/background.jpeg')); ?>');">
        <div class="absolute inset-0 bg-black/60"></div>
        <div class="container mx-auto px-6 relative z-10 text-center md:text-left">
            <div class="max-w-[850px] animate__animated animate__fadeInUp">
                <div class="cat text-blue font-bold uppercase tracking-[4px] mb-5 text-[14px]">ACARA</div>
                <h2 class="text-white text-[45px] md:text-[80px] font-black uppercase mb-8 leading-[1.1]">SOC <span class="text-blue">EKSAKTA</span> 2026</h2>
                <p class="text-gray-200 text-[18px] mb-10 leading-relaxed">SMAKBo Open Championship (SOC) Eksakta 2026 merupakan kegiatan rutin perlombaan Persatuan Pelajar (PP) SMK - SMAK Bogor yang diadakan setiap tahun bagi seluruh siswa/i tingkat SMP/Sederajat secara berkelompok dari seluruh Indonesia, untuk bersaing dalam bidang eksak yang meliputi Kimia, Matematika, Fisika, dan Biologi.</p>
                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <a href="https://forms.gle/CONTOH_LINK_FORM_ANDA" target="_blank" rel="noopener noreferrer" class="site-btn text-white">Daftar Sekarang</a>
                    <a href="#features" class="inline-block text-white text-[14px] font-bold uppercase py-[13px] px-[35px] rounded-full border-2 border-white/20 hover:bg-white/10 transition-all">Pelajari Lebih Lanjut</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Preview Section -->
    <section id="video-preview" class="video-section bg-gray-150 py-[100px]">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                
                <div class="w-full lg:w-1/3">
                    <div class="cat text-blue font-bold uppercase tracking-[4px] mb-3 text-[14px]">Video Kilas Balik</div>
                    <h2 class="section-title !text-secondary !mb-6 !pb-5">Intip Keseruan <span class="text-violet">SOC EKSAKTA 2025-2026</span></h2>
                    <p class="text-gray-600 mb-2 leading-relaxed">
                        Saksikan bagaimana para talenta muda dari seluruh Indonesia berkompetisi dalam bidang eksakta. Video ini merangkum semangat, kolaborasi, dan ketegangan di laboratorium kami.
                    </p>
                    <a href="https://www.youtube.com/watch?v=x1GFgEGXlGI" target="_blank" class="inline-flex items-center text-primary font-bold uppercase text-[14px] hover:translate-x-2 transition-transform">
                        Kunjungi YouTube Kami <i class="fa fa-arrow-right ml-2"></i>
                    </a>
                </div>

                <div class="w-full lg:w-2/3">
                    <div class="relative w-full rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.1)] group">
                        <div class="aspect-video">
                            <iframe 
                                class="w-full h-full"
                                src="https://www.youtube.com/embed/VIDEO_ID_ANDA" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="absolute inset-0 pointer-events-none border-[12px] border-white/10 rounded-2xl"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>  

    <!-- Countdown Section -->
    <section class="countdown-section bg-gray-200 py-32 relative overflow-hidden">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full opacity-[0.03] pointer-events-none">
            <div class="flex justify-center items-center h-full text-[20vw] font-black text-black uppercase select-none">EKSAKTA</div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <h2 class="section-title mx-auto table mb-20 !text-secondary">Menuju Hari Pertandingan</h2>
            
            <div class="flex flex-wrap justify-center items-center gap-4 md:gap-10">
                <div class="countdown-item !bg-white !shadow-[0_10px_30px_rgba(0,0,0,0.1)] !border-violet">
                    <span id="days" class="countdown-value !text-violet">00</span>
                    <span class="countdown-label !text-gray-500">Hari</span>
                </div>

                <div class="countdown-item !bg-white !shadow-[0_10px_30px_rgba(0,0,0,0.1)] !border-violet">
                    <span id="hours" class="countdown-value !text-violet">00</span>
                    <span class="countdown-label !text-gray-500">Jam</span>
                </div>

                <div class="countdown-item !bg-white !shadow-[0_10px_30px_rgba(0,0,0,0.1)] !border-violet">
                    <span id="minutes" class="countdown-value !text-violet">00</span>
                    <span class="countdown-label !text-gray-500">Menit</span>
                </div>

                <div class="countdown-item !bg-white !shadow-[0_10px_30px_rgba(0,0,0,0.1)] !border-violet">
                    <span id="seconds" class="countdown-value !text-violet">00</span>
                    <span class="countdown-label !text-gray-500">Detik</span>
                </div>
            </div>
        </div>
    </section>

    <section class="latest-news-section py-[100px] bg-white">
    <div class="container mx-auto px-6">
        <div class="flex flex-wrap -mx-4">
            
            <div class="w-full lg:w-2/3 px-4">
                <div class="flex items-center justify-between mb-10">
                    <h2 class="section-title !mb-0 !pb-0 !after:hidden text-black">See More</h2>
                </div>

                <div class="flex flex-col md:flex-row gap-8 mb-12 group">
                    <div class="w-full md:w-[350px] h-[240px] overflow-hidden rounded-lg">
                        <img src="img/news/1.jpg" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="flex-1 py-2">
                        <div class="text-[13px] font-bold text-gray-400 mb-2 uppercase">More About Soc Eksakta</div>
                        <h4 class="text-[24px] font-black text-secondary uppercase mb-4 leading-tight group-hover:text-violet transition-colors">
                            Kenal Lebih Lanjut Tentang SOC Eksakta 2026 Sebelum Dimulai!
                        </h4>
                        <p class="text-gray-500 text-[14px] mb-5 leading-relaxed">SMAKBo Open Championship (SOC) Eksakta pada tahun 2026 akan diselenggarakan secara luring (offline) di Kampus SMK - SMAK Bogor, bagi seluruh siswa/i tingkat SMP/Sederajat secara berkelompok dari seluruh Indonesia, untuk bersaing dalam bidang eksak yang meliputi Kimia, Matematika, Fisika, dan Biologi.</p>
                        <a href="#" class="text-secondary font-black uppercase text-[12px] tracking-widest border-b-2 border-blue pb-1 hover:text-violet transition-all">Lihat Lebih Lanjut<i class="fa fa-angle-right ml-1"></i></a>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-8 mb-12 group">
                    <div class="w-full md:w-[350px] h-[240px] overflow-hidden rounded-lg">
                        <img src="img/background.jpeg" alt="" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="flex-1 py-2">
                        <div class="text-[13px] font-bold text-gray-400 mb-2 uppercase">More About SMAkbo</div>
                        <h4 class="text-[24px] font-black text-secondary uppercase mb-4 leading-tight group-hover:text-violet transition-colors">
                            Mengenal SMAkbo Lebih Dekat: Sekolah dengan Prestasi Gemilang
                        </h4>
                        <p class="text-gray-500 text-[14px] mb-5 leading-relaxed">SMK - SMAK Bogor yang lebih dikenal dengan SMAKBO merupakan Sekolah Menengah Kejuruan negeri 4 tahun di bawah binaan Badan Pengembangan Sumber Daya Manusia Industri (BPSDMI) Kementerian Perindustrian Republik Indonesia yang berfokus pada pembelajaran Kimia Anaisis.</p>
                        <a href="https://www.smakbo.sch.id  " class="text-secondary font-black uppercase text-[12px] tracking-widest border-b-2 border-blue pb-1 hover:text-violet transition-all">Lihat Lebih Lanjut<i class="fa fa-angle-right ml-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/3 px-4">
                
                <div class="mb-12">
                    <h4 class="text-secondary font-black uppercase text-[18px] mb-8 tracking-widest">Thanks to Our Sponsors</h4>
                    <div class="space-y-6">
                        <div class="flex gap-4 items-center">
                            <div class="w-20 h-20 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                <img src="img/background.jpeg" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <div class="text-[11px] text-violet font-bold uppercase mb-1">SMAK BOGOR</div>
                                <h5 class="text-secondary font-bold text-[14px] leading-tight hover:text-violet cursor-pointer">Our school that facilitate this programs</h5>
                            </div>
                        </div>
                        <div class="flex gap-4 items-center">
                            <div class="w-20 h-20 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                <img src="img/cbt.png" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <div class="text-[11px] text-violet font-bold uppercase mb-1">My Exams Browser</div>
                                <h5 class="text-secondary font-bold text-[14px] leading-tight hover:text-violet cursor-pointer" href="https://play.google.com/store/apps/details?id=com.neszha.myexamsbrowser">Link Download CBT Android</h5>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

    <section class="recent-game-section py-[100px] bg-gray-50">
    <div class="container mx-auto px-6">
        <h2 class="section-title !text-secondary">Kesan Pesan Pemenang</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="recent-game-item group shadow-[0_10px_30px_rgba(0,0,0,0.05)] rounded-xl overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)]">
                <div class="rgi-thumb h-[240px] overflow-hidden relative">
                    <img src="img/recent-game/1.jpg" alt="" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"> 
                </div>
                <div class="rgi-content bg-white p-[30px]">
                    <h5 class="text-secondary font-bold uppercase mb-4 text-[18px] hover:text-violet transition-colors leading-snug">
                        <a href="#">Pemenang Juara 1</a>
                    </h5>
                    <p class="text-gray-500 text-[14px] mb-6">Lorem ipsum dolor sit amet, consectet ur adipiscing elit. Proin maximus varius libero.</p>
                </div>
            </div>

            <div class="recent-game-item group shadow-[0_10px_30px_rgba(0,0,0,0.05)] rounded-xl overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)]">
                <div class="rgi-thumb h-[240px] overflow-hidden relative">
                    <img src="img/recent-game/1.jpg" alt="" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"> 
                </div>
                <div class="rgi-content bg-white p-[30px]">
                    <h5 class="text-secondary font-bold uppercase mb-4 text-[18px] hover:text-violet transition-colors leading-snug">
                        <a href="#">Pemenang Juara 2</a>
                    </h5>
                    <p class="text-gray-500 text-[14px] mb-6">Lorem ipsum dolor sit amet, consectet ur adipiscing elit. Proin maximus varius libero.</p>
                </div>
            </div>

            <div class="recent-game-item group shadow-[0_10px_30px_rgba(0,0,0,0.05)] rounded-xl overflow-hidden border border-gray-100 transition-all duration-300 hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)]">
                <div class="rgi-thumb h-[240px] overflow-hidden relative">
                    <img src="img/recent-game/1.jpg" alt="" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"> 
                </div>
                <div class="rgi-content bg-white p-[30px]">
                    <h5 class="text-secondary font-bold uppercase mb-4 text-[18px] hover:text-violet transition-colors leading-snug">
                        <a href="#">Pemenang Juara 3</a>
                    </h5>
                    <p class="text-gray-500 text-[14px] mb-6">Lorem ipsum dolor sit amet, consectet ur adipiscing elit. Proin maximus varius libero.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <footer class="footer-section bg-[#0a1118] pt-[100px] pb-[40px] relative overflow-hidden border-t border-white/5">
    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[400px] h-[400px] bg-primary/5 rounded-full blur-[120px]"></div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-wrap -mx-4 justify-between">
            
            <div class="w-full lg:w-5/12 px-4 mb-12 lg:mb-0">
                <div class="footer-widget text-center md:text-left">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-5 mb-8">
                        <img src="<?php echo e(asset('img/logo.png')); ?>" alt="Logo SMAKBo" class="h-16 w-auto drop-shadow-lg">
                        <img src="<?php echo e(asset('img/logo-2.png')); ?>" alt="Logo Eksakta" class="h-16 w-auto drop-shadow-lg">
                        <img src="<?php echo e(asset('img/logo-3.png')); ?>" alt="Logo Persatuan" class="h-16 w-auto drop-shadow-lg">
                    </div>
                    
                    <h4 class="text-violet font-black uppercase mb-4 tracking-[3px] text-2xl">
                        SOC <span class="text-blue text-[#00d1ff]">EKSAKTA</span>
                    </h4>
                    
                    <p class="text-gray-400 text-[15px] leading-relaxed max-w-md">
                        SMAKBo Open Championship (SOC) Eksakta 2026 merupakan ajang kompetisi sains bergengsi tingkat SMP/Sederajat berskala nasional yang diselenggarakan oleh SMK-SMAK Bogor.
                    </p>
                </div>
            </div>

            <div class="w-full md:w-1/2 lg:w-2/12 px-4 mb-12 md:mb-0 text-center md:text-left">
                <h4 class="text-white font-bold uppercase mb-8 text-[16px] tracking-widest">Tautan</h4>
                <ul class="space-y-4 text-gray-400 text-[14px]">
                    <li><a href="#" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Pendaftaran</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>

            <div class="w-full md:w-1/2 lg:w-4/12 px-4 text-center md:text-left">
                <div class="footer-widget">
                    <h4 class="text-white font-bold uppercase mb-8 text-[16px] tracking-widest">Hubungi Kami</h4>
                    <p class="text-gray-400 text-[14px] mb-6">
                        Punya pertanyaan? Ikuti media sosial kami untuk informasi terbaru.
                    </p>
                    
                    <div class="flex justify-center md:justify-start gap-4">
                        <a href="#" class="group w-12 h-12 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center text-white hover:bg-[#00d1ff] hover:border-[#00d1ff] hover:-translate-y-1 transition-all duration-300">
                            <i class="fa fa-facebook group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="#" class="group w-12 h-12 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center text-white hover:bg-[#E1306C] hover:border-[#E1306C] hover:-translate-y-1 transition-all duration-300">
                            <i class="fa fa-instagram group-hover:scale-110 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-500 text-[13px] text-center md:text-left">
                &copy; <?php echo e(date('Y')); ?> <span class="text-gray-400 font-medium">SOC EKSAKTA</span> - SMK-SMAK Bogor. Hak Cipta Dilindungi.
            </p>
        </div>
    </div>
</footer>

    <!-- JS Scripts -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

    <script>
        $(document).ready(function() {
            // Hapus Preloder
            setTimeout(function() {
                $('#preloder').fadeOut('slow');
            }, 500);

            // Logika Countdown ke 7 Januari 2026
            const countdownDate = new Date("Jan 7, 2026 00:00:00").getTime();

            const x = setInterval(function() {
                const now = new Date().getTime();
                const distance = countdownDate - now;

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById("days").innerHTML = days < 10 ? "0" + days : days;
                document.getElementById("hours").innerHTML = hours < 10 ? "0" + hours : hours;
                document.getElementById("minutes").innerHTML = minutes < 10 ? "0" + minutes : minutes;
                document.getElementById("seconds").innerHTML = seconds < 10 ? "0" + seconds : seconds;

                if (distance < 0) {
                    clearInterval(x);
                    document.querySelector(".countdown-section").innerHTML = "<h2 class='text-black text-3xl font-bold uppercase'>Acara Telah Bermula!</h2>";
                }
            }, 1000);
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Adit\Documents\My Life\Project\Self Learning\eksakta\resources\views/index.blade.php ENDPATH**/ ?>