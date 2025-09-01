<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre o Isa Orienta</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white font-sans flex flex-col min-h-screen"
      x-data="{ openLoginModal: false, openCadastroModal: false }">

    <x-navbar-site />

    <!-- Modal de Login -->
    <x-modals.login @close-modal="openLoginModal = false"></x-modals.login>

    <!-- Modal de Cadastro -->
    <x-modals.cadastro @close-modal="openCadastroModal = false"></x-modals.cadastro>

    <section class="bg-black text-white px-6 py-28 flex flex-col justify-center items-center">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-bold text-terracota-600 mb-8">Sobre o Isa Orienta</h2>

            <p class="text-lg leading-relaxed mb-4 text-justify">
                O <b>Isa Orienta</b> é um aplicativo desenvolvido para apoiar pais, responsáveis e educadores na jornada do desenvolvimento infantil.
                Através de orientações rápidas, vídeos, checklists e materiais práticos, oferecemos ferramentas que ajudam no estímulo da linguagem, comportamento e interação social das crianças.
            </p>

            <p class="text-lg leading-relaxed mb-4 text-justify">
                O app foi criado pela fonoaudióloga <b>Isadora Fritsche</b>, especialista em comunicação e desenvolvimento infantil,
                com o propósito de tornar a vida dos pais mais leve e segura ao oferecer informações confiáveis e acessíveis.
            </p>

            <img src="{{ asset('img/fotoisa.png') }}" alt="Fonoaudióloga Isadora"
                 class="rounded-full shadow-lg  w-20 h-20 object-cover mx-auto">

            <p class="text-lg leading-relaxed mb-4 text-justify">
                Mais do que um app, o <b>Isa Orienta</b> é uma comunidade de apoio, que conecta famílias e educadores a orientações práticas,
                sempre de forma acolhedora e descomplicada.
            </p>

            <div class="flex flex-col items-center justify-center mt-6">
                <p class="text-lg font-semibold">Quer fazer parte dessa comunidade?</p>
                <button
                    @click="openCadastroModal = true"
                    class="mt-4 px-8 py-4 border-2 border-terracota-600 text-terracota-600 text-lg font-bold rounded-full bg-transparent hover:bg-terracota-600 hover:text-white transition">
                    Criar minha conta
                </button>
            </div>
        </div>
    </section>

    <!-- SEÇÃO PROPÓSITO -->
    <section class="bg-terracota-600 text-black px-6 py-28 flex flex-col justify-center items-center">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-8">Qual é o propósito?</h2>
            <p class="text-lg leading-relaxed mb-4 text-justify">
                O <b>Isa Orienta</b> nasceu para transformar dúvidas em segurança e inseguranças em práticas simples.
                Nosso propósito é oferecer clareza para famílias e professores sobre o desenvolvimento infantil,
                garantindo que todos possam agir com confiança no dia a dia.
            </p>
            <p class="text-lg leading-relaxed mb-8 text-justify">
                Acreditamos que quando pais e educadores têm acesso a informação de qualidade,
                as crianças se beneficiam com mais estímulos, interações positivas e crescimento saudável.
            </p>
            <img src="{{ asset('img/background.png') }}" alt="Propósito do App"
                 class="rounded-lg shadow-lg mb-6 mx-auto w-20 h-20">
        </div>
    </section>

    <!-- SEÇÃO COMO FUNCIONA -->
    <section class="bg-black text-white px-6 py-28 flex flex-col justify-center items-center">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-semibold mb-8">Como funciona?</h2>
            <p class="text-lg leading-relaxed mb-4 text-justify">✔️ <b>Conteúdos personalizados:</b> receba orientações adaptadas para a idade e necessidade do seu filho ou aluno.</p>
            <p class="text-lg leading-relaxed mb-4 text-justify">✔️ <b>Materiais práticos:</b> vídeos curtos, checklists e PDFs fáceis de aplicar no dia a dia.</p>
            <p class="text-lg leading-relaxed mb-4 text-justify">✔️ <b>Apoio contínuo:</b> novos conteúdos toda semana, para acompanhar cada fase do desenvolvimento.</p>
            <p class="text-lg leading-relaxed mb-4 text-justify">✔️ <b>Comunidade:</b> conexão entre famílias e educadores que enfrentam os mesmos desafios.</p>

            <div class="flex flex-col items-center justify-center mt-6">
                <p class="text-lg font-semibold leading-relaxed">
                    Vem facilitar o dia a dia e garantir o melhor para o seu pequeno! ✨
                </p>
                <a
                    href="https://wa.me/554891122520?text=Quero%20saber%20mais%20sobre%20o%20Isa%20Orienta!"
                    target="_blank"
                    class="mt-4 px-8 py-4 border-2 border-terracota-600 text-terracota-600 text-lg font-bold rounded-full bg-transparent hover:bg-terracota-600 hover:text-white transition">
                    Quero saber mais!
                </a>
            </div>
        </div>
    </section>

    @vite('resources/js/app.js')
</body>
</html>
