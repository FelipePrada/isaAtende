<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafezinho Arqclub</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white font-sans flex flex-col min-h-screen"
    x-data="{
          openLoginModal: {{ ($errors->has('email') && old('email')) ? 'true' : 'false' }},
          openCadastroModal: {{ session('openCadastroModal', false) ? 'true' : 'false' }}
      }">

    <x-navbar-site />

    <!-- Modal de Login -->
    <x-modals.login @close-modal="openLoginModal = false">
    </x-modals.login>

    <!-- Modal de Cadastro -->
    <x-modals.cadastro @close-modal="openCadastroModal = false">
    </x-modals.cadastro>

    <main class="flex-grow flex flex-col items-center justify-center text-center p-6 space-y-6">
        <section class="flex items-center text-white">
            <div class="container mx-auto px-6 md:px-12 flex flex-col-reverse md:flex-row items-center justify-between">
                <div class="w-full md:w-[55%] space-y-6 text-center md:text-left">
                    <h1 class="text-4xl md:text-6xl font-bold leading-tight">
                        <b class="text-amber-600">Bem-vinda</b> a sua comunidade de trabalho e aprendizado coletivo em arquitetura!
                    </h1>
                    <button
                        @click="openLoginModal = true"
                        class="mt-8 px-8 py-4 border-2 border-amber-600 text-amber-600 text-lg font-bold rounded-full bg-transparent hover:bg-amber-600 hover:text-white transition">
                        Entrar
                    </button>

                    <!-- Link Cadastro -->
                    <a
                        @click="openCadastroModal = true"
                        class="text-amber-600 font-bold hover:underline cursor-pointer ml-5">
                        Criar uma conta
                    </a>
                </div>
                <div class="w-2/3 md:w-1/3 mb-10 md:mb-0 flex justify-center bg-amber-600 rounded-full">
                    <img src="{{ asset('img/background.png') }}" alt="Hero">
                </div>
            </div>
        </section>
    </main>

    <x-btn-suporte />

    <footer class="text-gray-400 text-sm py-4 text-center">
        @cafezinhoarqclub 2025
    </footer>
</body>

</html>