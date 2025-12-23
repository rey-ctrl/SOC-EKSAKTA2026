<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <title>About SOC Eksakta</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="<?php echo e(asset('img/logo-2.png')); ?>" rel="shortcut icon"/>

    <link href="https://fonts.googleapis.com/css?family=Roboto:400,400i,500,500i,700,700i,900,900i" rel="stylesheet">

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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style type="text/tailwindcss">
        @layer components {
            .site-btn {
                @apply inline-block text-white text-[14px] font-bold uppercase py-[13px] px-[35px] rounded-full bg-site-gradient shadow-[0_10px_20px_rgba(255,32,95,0.2)] transition-all duration-300 hover:translate-y-[-2px] hover:shadow-[0_15px_30px_rgba(255,32,95,0.3)] cursor-pointer;
            }
            .section-title {
                @apply text-white text-[36px] font-bold uppercase mb-[60px] relative pb-[20px];
            }
            .section-title::after {
                @apply content-[''] absolute bottom-0 left-0 w-[80px] h-[4px] bg-rainy;
            }
            .nav-link {
                @apply text-black font-bold uppercase text-[14px] tracking-wider hover:text-violet transition-all duration-300;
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
<body class="font-roboto leading-relaxed text-gray-700 bg-white relative">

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

    <div class="pt-[80px] md:pt-[100px]"></div>

    <div class="fixed bottom-6 right-6 z-[100]">
        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SOC%20Eksakta" 
           target="_blank" 
           class="social-float bg-[#25D366] shadow-[0_10px_25px_rgba(37,211,102,0.4)]">
            <i class="fa fa-whatsapp text-2xl"></i>
        </a>
    </div>

    <section class="about-hero py-24 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-6 text-center relative">
            <div class="cat text-black font-bold uppercase tracking-[4px] mb-4 text-sm animate__animated animate__fadeInDown">Mengenal Lebih Dekat</div>
            <h1 class="text-
             text-5xl md:text-6xl font-black uppercase mb-6 leading-tight animate__animated animate__fadeInUp">
                <span class="text-rainy">SOC</span> <span class="text-violet">EKSAKTA</span> 2026
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed animate__animated animate__fadeInUp">
                Ajang kompetisi sains tahunan bergengsi yang diselenggarakan oleh SMK-SMAK Bogor untuk mencetak generasi unggul di bidang eksakta.
            </p>
        </div>
    </section>

    <section class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 space-y-8 animate__animated animate__fadeInLeft">
                    <div class="inline-block px-4 py-2 bg-rainy/10 rounded-lg">
                        <span class="text-rainy font-bold uppercase tracking-wider text-sm">Tema Tahun Ini</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black text-secondary leading-tight">
                        Magic Forest: <br><span class="text-transparent bg-clip-text bg-site-gradient">Liora Sylvae</span>
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed italic border-l-4 border-violet pl-6">
                        "SMAKBo Open Championship (SOC) Eksakta 2026 merupakan kegiatan rutin perlombaan Persatuan Pelajar (PP) SMK - SMAK Bogor yang diadakan setiap tahun bagi seluruh siswa/i tingkat SMP/Sederajat secara berkelompok dari seluruh Indonesia."
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Bersaing dalam bidang eksak yang meliputi <strong>Kimia, Matematika, Fisika, dan Biologi</strong>. Pada tahun 2026, kompetisi ini akan diselenggarakan secara <strong>luring (offline)</strong> langsung di Kampus SMK - SMAK Bogor.
                    </p>
                </div>
                <div class="lg:w-1/2 relative animate__animated animate__fadeInRight">
                    <div class="absolute -top-10 -right-10 w-64 h-64 bg-violet/10 rounded-full blur-3xl"></div>
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl transform hover:scale-[1.02] transition-transform duration-500">
                        <img src="<?php echo e(asset('img/magic-forest-theme.jpg')); ?>" alt="Magic Forest: Liora Sylvae" class="w-full h-[400px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-secondary/80 to-transparent flex items-end p-10">
                            <span class="text-white font-bold text-xl uppercase tracking-widest">Offline at SMK-SMAK Bogor</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="section-title mx-auto table !mb-6 text-black">Tujuan Kegiatan</h2>
                <p class="text-gray-500">Misi kami adalah memberikan dampak positif bagi pendidikan sains di Indonesia.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="text-violet mb-6 text-3xl"><i class="fa fa-graduation-cap"></i></div>
                    <h4 class="text-secondary font-bold text-xl mb-3">Persiapan Akademik</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Bagian dari persiapan para siswa/i SMA dan SMK agar terlatih menghadapi jenjang pendidikan selanjutnya.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="text-rainy mb-6 text-3xl"><i class="fa fa-info-circle"></i></div>
                    <h4 class="text-secondary font-bold text-xl mb-3">Media Informasi</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Sebagai media pemberi informasi mendalam mengenai keunggulan, sistem pendidikan dan Event di SMK - SMAK Bogor.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="text-primary mb-6 text-3xl"><i class="fa fa-lightbulb-o"></i></div>
                    <h4 class="text-secondary font-bold text-xl mb-3">Wadah Eksplorasi</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Menjadi tempat untuk memperluas pengetahuan dan mengembangkan wawasan dalam bidang eksak secara komprehensif.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="text-green-500 mb-6 text-3xl"><i class="fa fa-users"></i></div>
                    <h4 class="text-secondary font-bold text-xl mb-3">Persaudaraan</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Meningkatkan rasa persaudaraan dan menjalin tali persahabatan antar pelajar dari seluruh Indonesia.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                    <div class="text-yellow-500 mb-6 text-3xl"><i class="fa fa-search"></i></div>
                    <h4 class="text-secondary font-bold text-xl mb-3">Penjaringan Bakat</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Menjaring calon siswa/i yang berpotensial untuk menghadapi jenjang pendidikan selanjutnya.</p>
                </div>

                <div class="bg-site-gradient p-8 rounded-2xl shadow-lg flex flex-col justify-center items-center text-center">
                    <h4 class="text-white font-bold text-xl mb-4 uppercase tracking-wider">Siap Bergabung?</h4>
                    <p class="text-white/80 text-sm mb-6">Jadilah bagian dari kompetisi sains terbesar tahun ini.</p>
                    <a href="#subjects" class="bg-white text-primary font-bold py-3 px-8 rounded-full text-xs uppercase hover:bg-gray-100 transition-all shadow-xl">Lihat Cabang Lomba</a>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative group">
                    <div class="absolute"></div>
                    <img src="<?php echo e(asset('img/about-image.jpg')); ?>" alt="SOC Event" class="relative rounded-2xl shadow-2xl w-full h-[450px] object-cover">
                </div>
                
                <div class="space-y-10">
                    <div>
                        <h2 class="section-title text-black">Visi Kami</h2>
                        <p class="text-black text-lg leading-relaxed">
                            Menjadi kompetisi sains paling inovatif dan kompetitif bagi siswa SMP sederajat di tingkat nasional, guna memupuk kecintaan terhadap ilmu pengetahuan sejak dini.
                        </p>
                    </div>
                    <div>
                        <h2 class="section-title text-black">Misi Event</h2>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-4">
                                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary"><i class="fa fa-flask"></i></span>
                                <p class="text-gray-600">Mengembangkan minat dan bakat siswa dalam bidang kimia, fisika, biologi, dan matematika.</p>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-violet/10 flex items-center justify-center text-violet"><i class="fa fa-trophy"></i></span>
                                <p class="text-gray-600">Menciptakan budaya kompetisi yang sehat dan berintegritas tinggi.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="subjects" class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="section-title mx-auto table !mb-20 text-black">Cabang Kompetisi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-gray-50 rounded-xl flex items-center justify-center text-2xl text-primary mb-6 group-hover:bg-primary group-hover:text-white transition-all">
                        <i class="fa fa-flask"></i>
                    </div>
                    <h4 class="text-secondary font-bold text-xl mb-4">Kimia</h4>
                    <p class="text-gray-500 text-sm">Uji pemahaman tentang materi, reaksi, dan praktikum laboratorium dasar.</p>
                </div>

                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-gray-50 rounded-xl flex items-center justify-center text-2xl text-violet mb-6 group-hover:bg-violet group-hover:text-white transition-all">
                        <i class="fa fa-calculator"></i>
                    </div>
                    <h4 class="text-secondary font-bold text-xl mb-4">Matematika</h4>
                    <p class="text-gray-500 text-sm">Asah logika numerik dan pemecahan masalah algoritma matematika.</p>
                </div>

                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-gray-50 rounded-xl flex items-center justify-center text-2xl text-rainy mb-6 group-hover:bg-rainy group-hover:text-white transition-all">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <h4 class="text-secondary font-bold text-xl mb-4">Fisika</h4>
                    <p class="text-gray-500 text-sm">Eksplorasi hukum gerak, energi, dan fenomena alam semesta.</p>
                </div>

                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-2 transition-all group">
                    <div class="w-16 h-16 bg-gray-50 rounded-xl flex items-center justify-center text-2xl text-green-500 mb-6 group-hover:bg-green-500 group-hover:text-white transition-all">
                        <i class="fa fa-leaf"></i>
                    </div>
                    <h4 class="text-secondary font-bold text-xl mb-4">Biologi</h4>
                    <p class="text-gray-500 text-sm">Pelajari keanekaragaman hayati, sel, dan ekosistem makhluk hidup.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-secondary relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center text-white">
                <div>
                    <div class="text-5xl font-black mb-2">2+</div>
                    <div class="text-primary font-bold uppercase text-xs tracking-widest">Tahun Berjalan</div>
                </div>
                <div>
                    <div class="text-5xl font-black mb-2">500+</div>
                    <div class="text-primary font-bold uppercase text-xs tracking-widest">Alumni Peserta</div>
                </div>
                <div>
                    <div class="text-5xl font-black mb-2">25+</div>
                    <div class="text-primary font-bold uppercase text-xs tracking-widest">Sekolah Mitra</div>
                </div>
                <div>
                    <div class="text-5xl font-black mb-2">10jt+</div>
                    <div class="text-primary font-bold uppercase text-xs tracking-widest">Total Hadiah</div>
                </div>
            </div>
        </div>
    </section>

    

    <footer class="bg-secondary py-12 border-t border-white/5">
        <div class="container mx-auto px-6 text-center">
            <p class="text-gray-500 text-sm">&copy; 2026 SOC EKSAKTA - SMK-SMAK Bogor. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(window).on('load', function() {
            $('#preloder').fadeOut('slow');
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Adit\Documents\My Life\Project\Self Learning\eksakta\resources\views/pages/soc.blade.php ENDPATH**/ ?>