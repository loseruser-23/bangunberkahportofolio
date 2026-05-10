<section class="hero-fullscreen relative flex items-center justify-center overflow-hidden">

    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/hero-utama.jpeg') }}"
             alt="Modern Architecture"
             class="w-full h-full object-cover">

        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <p class="text-accent text-sm tracking-[0.3em] uppercase mb-6 fade-in">
            Jasa Renovasi dan Bangun Rumah
        </p>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-serif text-white font-bold leading-tight mb-6 fade-in">
            Mewujudkan Rumah<br>
            <span class="text-accent">Impian Anda</span>
        </h1>
        <p class="text-white/80 text-lg md:text-xl max-w-2xl mx-auto mb-10 fade-in">
            Kami merancang ruang yang tidak hanya indah, tetapi juga fungsional
            dan sesuai dengan karakter unik Anda.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 fade-in">
            <a href="#portfolio"
               class="bg-accent hover:bg-accent/90 text-white px-8 py-4 text-sm tracking-widest uppercase transition-colors">
                Lihat Portfolio
            </a>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>
