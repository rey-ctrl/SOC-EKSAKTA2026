<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <title>Soc Eksakta</title>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   

    <!-- Favicon -->

    <link href="{{ asset('img/favicon.ico') }}" rel="shortcut icon"/>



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

                        accent: '#b01ba5',

                        dark: '#0a1829',

                        darker: '#05101c',

                    },

                    fontFamily: {

                        roboto: ['Roboto', 'sans-serif'],

                    },

                    backgroundImage: {

                        'site-gradient': 'linear-gradient(to right, #ff205f 0%, #b01ba5 100%)',

                    }

                }

            }

        }

    </script>



    <!-- Plugins Stylesheets -->

    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}"/>

    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}"/>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <link rel="stylesheet" href="{{ asset('css/slicknav.min.css') }}"/>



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

                @apply text-white font-bold uppercase text-[14px] tracking-wider hover:text-blue transition-all duration-300;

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

<body class="bg-dark font-roboto leading-relaxed text-gray-300 relative">

    <!-- Page Preloder -->

    <div id="preloder" class="fixed inset-0 z-[999999] bg-darker flex items-center justify-center transition-opacity duration-500">

        <div class="loader w-12 h-12 border-[3px] border-blue border-t-transparent rounded-full animate-spin"></div>

    </div>



    <!-- Panggil Komponen Navbar Blade -->

    <x-navbar />



    <!-- Floating Social Media -->

    <div class="fixed bottom-6 right-6 z-[100] flex flex-col items-end">

        <a href="https://facebook.com/yourpage" target="_blank" class="social-float bg-[#3b5998]">

            <i class="fa fa-facebook"></i>

        </a>

    </div>



    <!-- Static Hero Section -->

    <section class="hero-section h-screen flex items-center relative bg-cover bg-center" style="background-image: url('{{ asset('img/background.jpeg') }}');">

        <div class="absolute inset-0 bg-black/60"></div>

        <div class="container mx-auto px-6 relative z-10 text-center md:text-left">

            <div class="max-w-[850px] animate__animated animate__fadeInUp">

                <div class="cat text-blue font-bold uppercase tracking-[4px] mb-5 text-[14px]">ACARA</div>

                <h2 class="text-white text-[45px] md:text-[80px] font-black uppercase mb-8 leading-[1.1]">SOC <span class="text-blue">EKSAKTA</span> 2026</h2>

                <p class="text-gray-200 text-[18px] mb-10 leading-relaxed">SMAKBo Open Championship (SOC) Eksakta 2026 merupakan kegiatan rutin perlombaan Persatuan Pelajar (PP) SMK - SMAK Bogor yang diadakan setiap tahun bagi seluruh siswa/i tingkat SMP/Sederajat secara berkelompok dari seluruh Indonesia, untuk bersaing dalam bidang eksak yang meliputi Kimia, Matematika, Fisika, dan Biologi.</p>

                <div class="flex flex-wrap gap-4 justify-center md:justify-start">

                    <a href="https://forms.gle/CONTOH_LINK_FORM_ANDA" target="_blank" rel="noopener noreferrer" class="site-btn">Daftar Sekarang</a>

                    <a href="#features" class="inline-block text-white text-[14px] font-bold uppercase py-[13px] px-[35px] rounded-full border-2 border-white/20 hover:bg-white/10 transition-all">Pelajari Lebih Lanjut</a>

                </div>

            </div>

        </div>

    </section>



    <!-- Feature section -->

    <section id="features" class="feature-section bg-dark py-[100px]">

        <div class="container mx-auto px-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div class="feature-item flex items-center group">

                    <div class="fi-icon w-[70px] h-[70px] rounded-full border-2 border-blue flex items-center justify-center text-primary text-[30px] mr-6 group-hover:bg-blue group-hover:text-white transition-all duration-300">

                        <i class="fa fa-flask"></i>

                    </div>

                    <div class="fi-content">

                        <h5 class="text-white font-bold uppercase mb-2 tracking-wide">Eksperimen Seru</h5>

                        <p class="text-gray-400 text-[14px]">Uji kemampuan analisis kimia dan sains di laboratorium modern.</p>

                    </div>

                </div>

                <div class="feature-item flex items-center group md:border-x border-white/10 px-0 md:px-10">

                    <div class="fi-icon w-[70px] h-[70px] rounded-full border-2 border-blue flex items-center justify-center text-primary text-[30px] mr-6 group-hover:bg-blue group-hover:text-white transition-all duration-300">

                        <i class="fa fa-trophy"></i>

                    </div>

                    <div class="fi-content">

                        <h5 class="text-white font-bold uppercase mb-2 tracking-wide">Kompetisi Nasional</h5>

                        <p class="text-gray-400 text-[14px]">Bersaing dengan talenta-talenta terbaik dari seluruh Indonesia.</p>

                    </div>

                </div>

                <div class="feature-item flex items-center group">

                    <div class="fi-icon w-[70px] h-[70px] rounded-full border-2 border-blue flex items-center justify-center text-primary text-[30px] mr-6 group-hover:bg-blue group-hover:text-white transition-all duration-300">

                        <i class="fa fa-graduation-cap"></i>

                    </div>

                    <div class="fi-content">

                        <h5 class="text-white font-bold uppercase mb-2 tracking-wide">Pengalaman Berharga</h5>

                        <p class="text-gray-400 text-[14px]">Dapatkan sertifikat nasional dan relasi antar pelajar sains.</p>

                    </div>

                </div>

            </div>

        </div>

    </section>  



    <!-- Countdown Section -->

    <section class="countdown-section bg-secondary py-32 relative overflow-hidden">

        <!-- Background Decorations -->

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full opacity-5 pointer-events-none">

            <div class="flex justify-center items-center h-full text-[20vw] font-black text-white uppercase select-none">EKSAKTA</div>

        </div>

       

        <div class="container mx-auto px-6 text-center relative z-10">

            <h2 class="section-title mx-auto table mb-20">Menuju Hari Pertandingan</h2>

           

            <div class="flex flex-wrap justify-center items-center gap-4 md:gap-10">

                <div class="countdown-item">

                    <span id="days" class="countdown-value">00</span>

                    <span class="countdown-label">Hari</span>

                </div>

                <div class="countdown-item">

                    <span id="hours" class="countdown-value">00</span>

                    <span class="countdown-label">Jam</span>

                </div>

                <div class="countdown-item">

                    <span id="minutes" class="countdown-value">00</span>

                    <span class="countdown-label">Menit</span>

                </div>

                <div class="countdown-item">

                    <span id="seconds" class="countdown-value">00</span>

                    <span class="countdown-label">Detik</span>

                </div>

            </div>

        </div>

    </section>



    <!-- Recent section  -->

    <section class="recent-game-section py-[100px] bg-dark">

        <div class="container mx-auto px-6">

            <h2 class="section-title">Kesan Pesan Pemenang</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- card 1 -->

                <div class="recent-game-item group ">

                    <div class="rgi-thumb h-[240px] overflow-hidden relative">

                        <img src="img/recent-game/1.jpg" alt="" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                    </div>

                    <div class="rgi-content bg-secondary p-[30px]">

                        <h5 class="text-white font-bold uppercase mb-4 text-[18px] hover:text-violet transition-colors leading-snug"><a href="#">Suspendisse ut justo tem por</a></h5>

                        <p class="text-gray-400 text-[14px] mb-6">Lorem ipsum dolor sit amet, consectet ur adipiscing elit. Proin maximus varius libero.</p>

                    </div>

                </div>

                <!-- card 2 -->

                <div class="recent-game-item group ">

                    <div class="rgi-thumb h-[240px] overflow-hidden relative">

                        <img src="img/recent-game/1.jpg" alt="" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                    </div>

                    <div class="rgi-content bg-secondary p-[30px]">

                        <h5 class="text-white font-bold uppercase mb-4 text-[18px] hover:text-violet transition-colors leading-snug"><a href="#">Suspendisse ut justo tem por</a></h5>

                        <p class="text-gray-400 text-[14px] mb-6">Lorem ipsum dolor sit amet, consectet ur adipiscing elit. Proin maximus varius libero.</p>

                    </div>

                </div>

                <!-- card 3 -->

                <div class="recent-game-item group ">

                    <div class="rgi-thumb h-[240px] overflow-hidden relative">

                        <img src="img/recent-game/1.jpg" alt="" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                    </div>

                    <div class="rgi-content bg-secondary p-[30px]">

                        <h5 class="text-white font-bold uppercase mb-4 text-[18px] hover:text-violet transition-colors leading-snug"><a href="#">Suspendisse ut justo tem por</a></h5>

                        <p class="text-gray-400 text-[14px] mb-6">Lorem ipsum dolor sit amet, consectet ur adipiscing elit. Proin maximus varius libero.</p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- Footer section -->

    <footer class="footer-section bg-secondary pt-[100px] pb-[50px] relative overflow-hidden border-t border-white/5">

        <div class="container mx-auto px-6 relative z-10 text-center md:text-left">

            <div class="flex flex-wrap -mx-4">

                <div class="w-full lg:w-1/2 px-4 mb-[60px]">

                    <div class="footer-widget">

                        <img src="{{ asset('img/logo.png') }}" alt="" class="mb-[35px] max-w-[150px] mx-auto md:mx-0">

                        <h4 class="text-white font-bold uppercase mb-4 tracking-widest text-xl">SOC EKSAKTA</h4>

                        <p class="text-gray-400 text-[14px] leading-[2.1] mb-[40px] max-w-md">SMAKBo Open Championship (SOC) Eksakta 2026 - Ajang kompetisi sains tingkat SMP sederajat se-Indonesia.</p>

                    </div>

                </div>

                <div class="w-full lg:w-1/2 px-4 mb-[60px]">

                    <div class="footer-widget">

                        <h4 class="text-white font-bold uppercase mb-[45px] text-[18px] tracking-[2px]">Social Media</h4>

                        <p class="text-gray-400 text-[14px] mb-8">Ikuti media sosial kami untuk maklumat terkini seputar kompetisi.</p>

                        <div class="footer-social flex justify-center md:justify-start space-x-4">

                            <a href="#" class="w-[50px] h-[50px] bg-[#102131] rounded-full flex items-center justify-center text-white hover:bg-primary transition-all duration-300 shadow-lg"><i class="fa fa-facebook"></i></a>

                            <a href="#" class="w-[50px] h-[50px] bg-[#102131] rounded-full flex items-center justify-center text-white hover:bg-primary transition-all duration-300 shadow-lg"><i class="fa fa-instagram"></i></a>

                            <a href="#" class="w-[50px] h-[50px] bg-[#102131] rounded-full flex items-center justify-center text-white hover:bg-primary transition-all duration-300 shadow-lg"><i class="fa fa-twitter"></i></a>

                        </div>

                    </div>

                </div>

            </div>

            <div class="copyright pt-10 mt-10 border-t border-white/5 text-center text-gray-600 text-[14px]">

                &copy; {{ date('Y') }} SOC EKSAKTA - SMK-SMAK Bogor. Hak Cipta Terpelihara.

            </div>

        </div>

    </footer>



    <!-- JS Scripts -->

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>

    <script src="{{ asset('js/jquery.slicknav.min.js') }}"></script>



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

                    document.querySelector(".countdown-section").innerHTML = "<h2 class='text-white text-3xl font-bold uppercase'>Acara Telah Bermula!</h2>";

                }

            }, 1000);

        });

    </script>

</body>

</html>