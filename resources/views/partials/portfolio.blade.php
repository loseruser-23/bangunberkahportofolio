<section id="portfolio" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-16 fade-in">
            <p class="text-accent text-sm tracking-[0.2em] uppercase mb-4">Portfolio</p>
            <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Gaya Desain Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Klik kategori untuk melihat detail proyek dan galeri fotonya.</p>
        </div>

        <!-- Container Alpine.js -->
        <div class="grid md:grid-cols-3 gap-8"
             x-data="{
                 showModal: false,
                 view: 'grid', // Bisa 'grid' atau 'lightbox'
                 activeCategory: null,
                 activeProjectId: null,
                 activeIndex: 0,
                 allPortfolios: @js($portfolios->flatten()),

                 // Fungsi untuk membuka lightbox
                 openLightbox(projectId, index) {
                     this.view = 'lightbox';
                     this.activeProjectId = projectId;
                     this.activeIndex = index;
                 },

                 // Fungsi untuk geser foto
                 nextImg() {
                     let imgs = this.getProjectImages();
                     this.activeIndex = (this.activeIndex + 1) % imgs.length;
                 },
                 prevImg() {
                     let imgs = this.getProjectImages();
                     this.activeIndex = (this.activeIndex - 1 + imgs.length) % imgs.length;
                 },

                 // Mengambil foto berdasarkan project_id
                 getProjectImages() {
                     return this.allPortfolios.filter(p => p.project_id === this.activeProjectId);
                 }
             }">

            @foreach($portfolios as $category => $items)

            <!-- CARD KATEGORI -->
            <div class="group cursor-pointer fade-in"
                 @click="showModal = true; activeCategory = '{{ $category }}'; view = 'grid'">

                <div class="relative overflow-hidden rounded-lg shadow-md mb-4">
                    <img src="{{ asset('images/portfolio/' . $items->first()->image) }}"
                         alt="{{ $category }}"
                         class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
                         onerror="this.src='https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80';">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/60 transition-all duration-300 flex items-center justify-center">
                        <div class="text-center text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <svg class="w-10 h-10 mx-auto mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span class="text-sm tracking-widest uppercase opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-100 font-medium">Lihat Detail</span>
                        </div>
                    </div>
                </div>
                <h3 class="text-xl font-serif font-bold text-primary text-center uppercase tracking-wide group-hover:text-accent transition-colors">
                    {{ str_replace('-', ' ', $category) }}
                </h3>
            </div>

            @endforeach

            <!-- ==================== MODAL UTAMA ==================== -->
            <div x-show="showModal" x-cloak @keydown.escape.window="showModal = false"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                <div class="bg-white rounded-xl max-w-5xl w-full max-h-[90vh] overflow-y-auto p-8 relative shadow-2xl"
                     @click.away="showModal = false" x-show="showModal"
                     x-transition:enter="transition ease-out duration-300 delay-100" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">

                    <!-- Tombol Close -->
                    <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-primary z-[10] transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <!-- TAMPILAN 1: GRID KATEGORI -->
                    <div x-show="view === 'grid'" x-transition>
                        <div class="text-center mb-8 border-b pb-4">
                            <p class="text-accent text-sm tracking-widest uppercase mb-1">Kategori</p>
                            <h2 class="text-3xl md:text-4xl font-serif font-bold text-primary" x-text="activeCategory ? activeCategory.replace(/-/g, ' ') : ''"></h2>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <template x-for="(item, index) in allPortfolios.filter(p => p.category === activeCategory)" :key="item.id">
                                <!-- Hanya tampil sebagai cover jika ada project_id, atau tampil semua jika tidak ada project_id -->
                                <div x-show="!item.project_id || item.image === allPortfolios.filter(p => p.project_id === item.project_id)[0]?.image"
                                     class="relative overflow-hidden rounded-lg shadow group/img cursor-pointer"
                                     @click="openLightbox(item.project_id, index)">
                                    <img :src="'/images/portfolio/' + item.image" :alt="item.title" loading="lazy" decoding="async"
                                         class="w-full h-72 object-cover group-hover/img:scale-105 transition-transform duration-500"
                                         onerror="this.src='https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80';">
                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-5 translate-y-full group-hover/img:translate-y-0 transition-transform duration-300">
                                        <h3 class="text-white font-serif font-bold text-lg" x-text="item.title"></h3>
                                        <p class="text-white/80 text-sm mt-1" x-text="item.harga"></p>
                                        <p class="text-accent text-xs mt-2 tracking-wider">KLIK UNTUK LIHAT GALERI</p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- TAMPILAN 2: LIGHTBOX GALERI -->
                    <div x-show="view === 'lightbox'" x-transition>
                        <!-- Header Lightbox -->
                        <div class="flex items-center justify-between mb-6 border-b pb-4">
                            <button @click="view = 'grid'" class="flex items-center text-gray-600 hover:text-primary transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                Kembali ke Kategori
                            </button>
                            <h3 class="text-lg font-serif font-bold text-primary" x-text="getProjectImages()[activeIndex]?.title"></h3>
                        </div>

                        <!-- Area Foto Besar -->
                        <div class="relative bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center mb-4" style="height: 500px;">
                            <img :src="'/images/portfolio/' + getProjectImages()[activeIndex]?.image"
                                 :alt="getProjectImages()[activeIndex]?.title"
                                 class="w-full h-full object-contain">

                            <!-- Tombol Panah Kiri/Kanan -->
                            <button @click="prevImg()" class="absolute left-4 bg-white/80 hover:bg-white p-2 rounded-full shadow-lg transition-colors">
                                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button @click="nextImg()" class="absolute right-4 bg-white/80 hover:bg-white p-2 rounded-full shadow-lg transition-colors">
                                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                        <!-- Thumbnail Kecil di Bawah -->
                        <div class="flex gap-2 overflow-x-auto pb-2 justify-center">
                            <template x-for="(img, idx) in getProjectImages()" :key="img.id">
                                <button @click="activeIndex = idx"
                                        :class="activeIndex === idx ? 'ring-2 ring-accent opacity-100' : 'opacity-60 hover:opacity-100'"
                                        class="w-20 h-20 flex-shrink-0 rounded-md overflow-hidden transition-all">
                                    <img :src="'/images/portfolio/' + img.image" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
