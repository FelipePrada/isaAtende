<!-- HEADER -->
<header class="w-full flex items-center justify-between px-6">
    <!-- Logo CWA alinhado à esquerda -->
    <x-application-logo class="block h-9 w-auto fill-current text-gray-100" />

    <!-- MENU MOBILE -->
    <div class="flex md:hidden items-center">
        <button id="menu-toggle" class="text-white">
            <i id="menu-icon" class="fas fa-bars text-2xl"></i>
        </button>
    </div>

    <!-- NAVIGATION DESKTOP -->
    <nav class="hidden md:flex space-x-8 items-center">
        <a href="/" class="hover:text-red-500">Início</a>
        <a href="/sobre" class="hover:text-red-500">Sobre</a>
        @auth
        <a href="/fornecedor" class="hover:text-red-500">Sou Fornecedor/Prestador</a>
        @endauth
        @guest
        <a  @click="openLoginModal = true" class="hover:text-red-500">Sou Fornecedor/Prestador</a>
        @endguest
        

        <!-- Botão de login quando o usuário não está autenticado -->
        <button id="login-btn" @click="openLoginModal = true" class="flex items-center space-x-1 hover:text-amber-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A9.005 9.005 0 0112 15c2.122 0 4.078.74 5.616 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Fazer login</span>
        </button>

        <!-- Link para o Instagram -->
        <a href="https://www.instagram.com/fonoisadorafritsche/" target="_blank" class="hover:text-red-500">
            <i class="fab fa-instagram text-2xl"></i>
        </a>
    </nav>

    <!-- MENU MOBILE (oculto por padrão) -->
    <nav id="mobile-menu" class="md:hidden w-full bg-black absolute top-0 left-0 h-full p-6 flex flex-col space-y-6 items-center justify-center hidden">
        <a href="/" class="hover:text-red-500">Início</a>
        <a href="/sobre" class="hover:text-red-500">Sobre</a>
        <a href="/fornecedor" class="hover:text-red-500">Sou Fornecedor/Prestador</a>
        <hr class="w-full border border-gray-400">
        <button id="login-btn-mobile" @click="openLoginModal = true" class="flex items-center space-x-1 hover:text-amber-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A9.005 9.005 0 0112 15c2.122 0 4.078.74 5.616 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Fazer login</span>
        </button>
        <button id="close-menu" class="absolute top-4 right-4 text-white mt-4">
            <i class="fas fa-times text-2xl"></i>
        </button>
    </nav>
</header>

<script>
    // Toggle mobile menu
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeMenu = document.getElementById('close-menu');
    const menuIcon = document.getElementById('menu-icon');

    const closeMenuMobile = () => {
        mobileMenu.classList.add('hidden');
        menuIcon.classList.remove('fa-times');
        menuIcon.classList.add('fa-bars');
    };

    menuToggle.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        menuIcon.classList.toggle('fa-bars');
        menuIcon.classList.toggle('fa-times');
    });

    closeMenu.addEventListener('click', () => {
        closeMenuMobile();
    });
</script>
