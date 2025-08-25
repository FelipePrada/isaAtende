<!DOCTYPE html>
<html lang="pt-BR">
<?php $i = 2 ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isa Atende</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-white font-sans flex flex-col min-h-screen" style="background-color: #42403eff;"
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
                        <!-- <b class="text-amber-600">Bem-vindo</b> à sua comunidade de apoio e aprendizado em desenvolvimento infantil! -->
                        <b class="text-amber-600">Orientações</b>  rápidas e práticas para facilitar o seu dia a dia e do seu pequeno.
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
                <div class="w-2/3 md:w-1/3 flex justify-center">
                    <img src="{{ asset('img/background.png') }}" alt="Hero">
                </div>
            </div>
        </section>
    </main>
   
    <main class="flex-grow flex flex-col items-center justify-center text-center p-12 space-y-6 mt-56 bg-black" style="margin-top: 2em;">
    <section class="flex flex-col md:flex-row items-center text-white md:space-x-12" style="margin-top: 5em;">
        <!-- Nova seção: Apresentação -->
        <div class="w-full md:w-1/2 text-left space-y-6">
            <h2 class="text-2xl font-bold text-amber-600">Quem é a Fono Isa</h2>
            <p>Isadora Fritsche é a fonoaudióloga que vai atuar no app, oferecendo orientações especializadas e práticas para pais, responsáveis e educadores.</p>

            <h2 class="text-2xl font-bold text-amber-600">Propósito do App</h2>
            <p>O Isa Orienta fornece orientações personalizadas sobre desenvolvimento infantil, com vídeos, PDFs e checklists, ajudando pais e educadores a estimular a linguagem, comportamento e interação social das crianças de forma prática e segura.</p>

            <h2 class="text-2xl font-bold text-amber-600">Público-alvo</h2>
            <ul class="list-disc list-inside">
                <li>Pais ou responsáveis de crianças pequenas que enfrentam dificuldades para estimular o desenvolvimento.</li>
                <li>Educadores de creches e pré-escolas que buscam orientações práticas para adaptar atividades e melhorar a comunicação com a família.</li>
            </ul>
        </div>

        <!-- Imagem da Isa mais bonita, centralizada e redonda -->
        <div class="w-full md:w-1/2 flex justify-center mt-8 md:mt-0">
            <img src="{{ asset('img/fotoisa.png') }}" alt="Foto Isa"
                 class="w-64 h-64 md:w-72 md:h-72 object-cover rounded-full border-4 border-amber-600 shadow-lg mx-auto">
        </div>
    </section>
</main>



    <x-btn-suporte />

    <footer class="text-gray-400 text-sm py-4 text-center bg-black">
        @fonoisadorafritsche
    </footer>
</body>

</html>