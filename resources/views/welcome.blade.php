<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delicious Bistro - Restoran Terbaik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-orange-50 to-yellow-50">

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-80" 
             style="background-image: url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80')">
        </div>
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 text-center text-white px-4 max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fade-in">
                Delicious Bistro
            </h1>
            <p class="text-xl md:text-2xl mb-8 font-light leading-relaxed">
                Nikmati pengalaman kuliner terbaik dengan menu lezat dan suasana yang nyaman
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#menu" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-xl">
                    <i class="fas fa-utensils mr-2"></i>Lihat Menu
                </a>
                <a href="#reservation" class="border-2 border-white hover:bg-white hover:text-orange-500 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300">
                    Pesan Meja
                </a>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-24 px-4 md:px-8 lg:px-16 bg-white">
        <div class="max-w-6xl mx-auto">

            <!-- Section Header -->
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Menu Kami
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Pilihan menu terbaik dengan bahan segar dan cita rasa autentik
                </p>
            </div>

            <!-- Tabs Navigation -->
            <div class="flex flex-wrap justify-center gap-4 mb-12 lg:mb-16">
                @forelse ($categories as $category)
                    <button 
                        class="tab-btn px-6 py-3 bg-orange-500 text-white rounded-full font-semibold text-sm lg:text-base shadow-lg hover:shadow-xl transition-all duration-300 {{ $loop->first ? 'active' : '' }}" 
                        data-tab="cat-{{ $category->id }}">
                        <i class="fas fa-drumstick-bite mr-2"></i>{{ $category->nmcategory}}
                    </button>
                @empty
                    <p>Kategori masih kosong</p>
                @endforelse
            </div>

            <!-- Tab Content -->
            <div class="tab-content">

                @foreach ($categories as $category)
                <div class="tab-panel {{ $loop->first ? 'active' : '' }}" id="cat-{{ $category->id }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                        @forelse ($category->menu as $menu)
                        {{-- start menu --}}
                        <div class="menu-card group bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 hover:-translate-y-2">
                            
                            <div class="h-64 bg-gradient-to-br from-orange-400 to-red-500 relative overflow-hidden group-hover:scale-110 transition-transform duration-500">
                                <img src="{{$menu->gambar ? Storage::url($menu->gambar) : asset('storage/gambar_menu/default.png')}}" 
                                     alt="{{$menu->nmmenu}}" class="w-full h-full object-cover">
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-bold text-orange-600">
                                    ⭐ 4.9
                                </div>
                            </div>

                            <div class="p-8">
                                <h3 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-orange-500 transition-colors">
                                    {{$menu->nmmenu}}
                                </h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">{{$menu->desc}}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-3xl font-bold text-orange-500"> {{$menu->harga}}</span>
                                    <button class="add-to-cart bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-3 rounded-2xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                        <i class="fas fa-plus mr-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- end menu --}}
                        @empty
                            <p>Menu masih kosong</p>
                        @endforelse

                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </section>

    <!-- Footer (ASLI KAMU, TIDAK DIUBAH) -->
    <footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-16 px-4 md:px-8">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">
            <div>
                <h3 class="text-3xl font-bold mb-6 flex items-center">
                    <i class="fas fa-utensils text-orange-500 mr-3 text-2xl"></i>
                    Delicious Bistro
                </h3>
                <p class="text-gray-400 mb-6 leading-relaxed">
                    Restoran terbaik dengan cita rasa autentik dan pelayanan yang ramah.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-12 h-12 bg-gray-700 hover:bg-orange-500 rounded-full flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-gray-700 hover:bg-orange-500 rounded-full flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-gray-700 hover:bg-orange-500 rounded-full flex items-center justify-center transition-all duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="text-xl font-bold mb-6">Jam Operasional</h4>
                <div class="space-y-2 text-gray-400">
                    <p><i class="fas fa-clock mr-3"></i>Senin - Minggu: 10:00 - 22:00</p>
                    <p><strong>Buka setiap hari</strong></p>
                </div>
            </div>
            <div>
                <h4 class="text-xl font-bold mb-6">Kontak</h4>
                <div class="space-y-3 text-gray-400">
                    <p><i class="fas fa-phone mr-3"></i>+62 812 3456 7890</p>
                    <p><i class="fas fa-envelope mr-3"></i>info@deliciousbistro.com</p>
                    <p><i class="fas fa-map-marker-alt mr-3"></i>Jl. Sudirman No. 123, Jakarta</p>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
            <p>&copy; 2024 Delicious Bistro. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabPanels = document.querySelectorAll('.tab-panel');

            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetTab = btn.dataset.tab;

                    tabBtns.forEach(b => b.classList.remove('active','bg-orange-500','text-white'));
                    tabPanels.forEach(p => p.classList.remove('active'));

                    btn.classList.add('active','bg-orange-500','text-white');
                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });

        document.querySelectorAll('.tab-panel').forEach(panel => {
            const style = document.createElement('style');
            style.textContent = `
                #${panel.id} {
                    opacity: 0;
                    transform: translateY(20px);
                    transition: all 0.5s ease;
                }
                #${panel.id}.active {
                    opacity: 1;
                    transform: translateY(0);
                }
            `;
            document.head.appendChild(style);
        });
    </script>

    <style>
        .tab-panel {
            display: none;
        }
        .tab-panel.active {
            display: block;
        }

        .animate-fade-in {
            animation: fadeInUp 1s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
    </style>

</body>
</html>