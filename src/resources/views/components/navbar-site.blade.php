<header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-sm bg-white/70 shadow-sm">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-2">
                <i class="fas fa-comments text-2xl text-yellow-600"></i>
                <span class="text-xl font-bold text-gray-900">Isa Atende</span>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="#sobre" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Sobre</a>
                <a href="#materiais" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Materiais</a>
                <a href="#depoimentos" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Depoimentos</a>
                <a href="#contato" class="bg-yellow-600 text-white px-6 py-2 rounded-full hover:bg-yellow-700 transition-all duration-300 hover:-translate-y-0.5">Contato</a>
            </div>

            <button class="md:hidden text-yellow-600 text-xl" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t border-gray-100">
                <a href="#sobre" class="block px-3 py-2 text-gray-700 hover:text-yellow-600 font-medium">Sobre</a>
                <a href="#materiais" class="block px-3 py-2 text-gray-700 hover:text-yellow-600 font-medium">Materiais</a>
                <a href="#depoimentos" class="block px-3 py-2 text-gray-700 hover:text-yellow-600 font-medium">Depoimentos</a>
                <a href="#contato" class="block px-3 py-2 text-gray-700 hover:text-yellow-600 font-medium">Contato</a>
            </div>
        </div>
    </nav>
</header>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const btn = document.getElementById("mobile-menu-btn");
        const menu = document.getElementById("mobile-menu");
        const icon = btn.querySelector("i");

        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
            icon.classList.toggle("fa-bars");
            icon.classList.toggle("fa-times");
        });
    });
</script>