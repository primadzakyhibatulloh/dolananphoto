<footer class="bg-white border-t border-gray-200 dark:bg-neutralDark dark:border-gray-700 transition-colors duration-500 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            
            <!-- Kolom 1: Brand & Deskripsi -->
            <div class="space-y-4">
                <a href="{{ route('landing') }}" class="block">
                    <span class="text-3xl font-heading font-bold text-gray-900 dark:text-primaryGold tracking-widest transition-colors">
                        PhotoSoed
                    </span>
                </a>
                <p class="text-gray-600 dark:text-gray-400 text-sm font-body leading-relaxed">
                    Studio Fotografi Eksklusif. Kami berdedikasi untuk mengabadikan setiap momen berharga Anda dengan sentuhan seni, elegan, dan tak terlupakan.
                </p>
                
                <!-- Social Media Icons -->
                <div class="flex space-x-4 pt-2">
                    <!-- Instagram -->
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-darkBg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-primaryGold hover:text-white dark:hover:bg-primaryGold dark:hover:text-darkBg transition-all duration-300 shadow-sm hover:shadow-goldGlow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M17.5 6.5h.01"></path><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect></svg>
                    </a>
                    <!-- WhatsApp -->
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-darkBg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-green-500 hover:text-white dark:hover:bg-green-500 dark:hover:text-white transition-all duration-300 shadow-sm hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                    <!-- Facebook -->
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-100 dark:bg-darkBg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-blue-600 hover:text-white dark:hover:bg-blue-600 dark:hover:text-white transition-all duration-300 shadow-sm hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Link Cepat -->
            <div>
                <h4 class="text-lg font-heading font-bold text-gray-900 dark:text-white mb-6">Akses Cepat</h4>
                <ul class="space-y-3 text-sm font-body">
                    <li>
                        <a href="{{ route('landing') }}#portofolio" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Portofolio
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('landing') }}#layanan" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Layanan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('landing') }}#tentang" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Login / Daftar
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 3: Layanan Populer -->
            <div>
                <h4 class="text-lg font-heading font-bold text-gray-900 dark:text-white mb-6">Layanan Populer</h4>
                <ul class="space-y-3 text-sm font-body">
                    <li>
                        <a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Pre-Wedding Cinematic
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Wedding Documentation
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Family Portrait Studio
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primaryGold dark:hover:text-primaryGold transition-colors flex items-center group">
                            <span class="w-1.5 h-1.5 rounded-full bg-primaryGold mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                            Professional Makeup
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Kontak Info -->
            <div>
                <h4 class="text-lg font-heading font-bold text-gray-900 dark:text-white mb-6">Hubungi Kami</h4>
                <div class="space-y-4 text-sm font-body">
                    <div class="flex items-start text-gray-600 dark:text-gray-400 group">
                        <svg class="w-5 h-5 text-primaryGold mr-3 mt-0.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Jl. Fotografi No. 10, Jakarta Selatan<br>Indonesia, 12345</span>
                    </div>
                    <div class="flex items-center text-gray-600 dark:text-gray-400 group">
                        <svg class="w-5 h-5 text-primaryGold mr-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <a href="mailto:info@photosoed.com" class="hover:text-primaryGold transition-colors">info@photosoed.com</a>
                    </div>
                    <div class="flex items-center text-gray-600 dark:text-gray-400 group">
                        <svg class="w-5 h-5 text-primaryGold mr-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <a href="tel:+6281234567890" class="hover:text-primaryGold transition-colors">+62 812 3456 7890</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright Footer -->
        <div class="border-t border-gray-200 dark:border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-500 dark:text-gray-500 text-sm text-center md:text-left">
                    &copy; {{ date('Y') }} <span class="text-primaryGold font-bold">PhotoSoed</span>. Hak Cipta Dilindungi.
                </p>
                <div class="flex space-x-6 mt-4 md:mt-0 text-sm text-gray-500 dark:text-gray-500">
                    <a href="#" class="hover:text-primaryGold transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-primaryGold transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>