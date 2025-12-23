<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <title>Under Development - SOC Eksakta 2026</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700,900" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blue: '#5ce1e6',
                        violet: '#5170ff',
                        accent: '#5d16eb',
                    },
                    fontFamily: {
                        roboto: ['Roboto', 'sans-serif'],
                    },
                    backgroundImage: {
                        'site-gradient': 'linear-gradient(to right, #5170ff 0%, #5ce1e6 100%)', // Violet ke Blue
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

</head>
<body class="bg-white font-roboto h-screen flex items-center justify-center overflow-hidden">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-violet/5 rounded-full blur-3xl"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="mb-8 animate__animated animate__bounceIn">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-50 rounded-3xl shadow-sm border border-gray-100 text-accent text-5xl">
                <i class="fa fa-wrench"></i>
            </div>
        </div>

        <div class="animate__animated animate__fadeInUp">
            <h1 class="text-secondary text-4xl md:text-5xl font-black uppercase mb-4 tracking-tight">
                Sedang <span class="text-violet">Dikembangkan</span>
            </h1>
            <p class="text-gray-500 max-w-lg mx-auto mb-10 leading-relaxed">
                Kami sedang meramu formula terbaik untuk halaman ini. Mohon bersabar, SOC Eksakta 2026 akan segera hadir dengan tampilan yang lebih segar!
            </p>

            <div class="max-w-md mx-auto bg-gray-100 h-3 rounded-full mb-12 overflow-hidden">
                <div class="bg-site-gradient h-full w-[75%] rounded-full relative">
                    <div class="absolute right-0 top-0 h-full w-8 bg-white/20 skew-x-12"></div>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="<?php echo e(url('/')); ?>" class="inline-block text-white text-sm font-bold uppercase py-4 px-8 rounded-full bg-site-gradient shadow-lg hover:translate-y-[-2px] transition-all">
                    Kembali ke Beranda
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-block text-secondary text-sm font-bold uppercase py-4 px-8 rounded-full border-2 border-secondary/10 hover:bg-gray-50 transition-all">
                    Hubungi Admin
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-8 left-0 w-full text-center text-gray-400 text-xs uppercase tracking-[2px]">
        &copy; 2026 SOC EKSAKTA - SMK-SMAK Bogor
    </div>

</body>
</html><?php /**PATH C:\Users\Adit\Documents\My Life\Project\Self Learning\eksakta\resources\views/unused/development.blade.php ENDPATH**/ ?>