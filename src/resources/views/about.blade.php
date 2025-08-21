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

<body class="bg-black text-white font-sans flex flex-col min-h-screen" x-data="{ openLoginModal: false, openCadastroModal: false }">

    <x-navbar-site />

    <!-- Modal de Login -->
    <x-modals.login @close-modal="openLoginModal = false">
    </x-modals.login>

    <!-- Modal de Cadastro -->
    <x-modals.cadastro @close-modal="openCadastroModal = false">
    </x-modals.cadastro>

    <section class="bg-black text-white px-6 text-justify-center
            min-h-screen flex flex-col justify-center items-center
            min-h-0 py-28 block justify-normal items-stretch">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-amber-600 mb-8">Sobre o Cafezinho ArqClub</h2>

            <p class="text-lg leading-relaxed mb-4">
                O <b>Cafezinho ArqClub</b> é uma comunidade que conecta profissionais da área de arquitetura e design.
                Nosso propósito é criar um espaço acolhedor e inspirador, onde as participantes possam aprender, compartilhar conhecimentos e construir parcerias, ao mesmo tempo em que produzem conteúdo relevante para impulsionar sua presença digital.
            </p>

            
            <p class="text-lg leading-relaxed mb-4">
                Nossos encontros presenciais são focados em troca de experiências, desenvolvimento de habilidades práticas e fortalecimento do networking.
            </p>
            
            <img src="{{ asset('img/1.jpeg') }}" alt="Comunidade" class="rounded-lg shadow-lg mb-6">

            <p class="text-lg leading-relaxed mb-4">
                Em nossos eventos, promovemos oficinas criativas, palestras com especialistas e atividades práticas que estimulam a participação ativa e a colaboração entre as arquitetas presentes. O ambiente descontraído, regado a um bom café, favorece conversas sinceras, conexões genuínas e o crescimento profissional.
            </p>

            <p class="text-lg leading-relaxed mb-4">
                O <b>Cafezinho ArqClub</b> é uma comunidade que acredita na força do encontro, na potência das redes e no valor do aprendizado contínuo.
            </p>

            <div class="flex flex-col items-center justify-center mt-4">
                <p class="text-lg leading-relaxed">
                    <b>Vem tomar um cafezinho com a gente!</b>
                </p>
                <button
                    @click="openCadastroModal = true"
                    class="mt-4 px-8 py-4 border-2 border-amber-600 text-amber-600 text-lg font-bold rounded-full bg-transparent hover:bg-amber-600 hover:text-white transition">
                    Quero participar!
                </button>
            </div>
        </div>
    </section>


    <section class="bg-amber-600 text-black px-6 text-justify-center
                min-h-screen flex flex-col justify-center items-center
                min-h-0 py-28 block justify-normal items-stretch">

        <div class="max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold mb-8">Quer promover um Cafezinho ArqClub na sua loja?</h2>
            <p class="text-lg leading-relaxed mb-2">
                O <b>Cafezinho ArqClub</b> é uma iniciativa colaborativa que conecta marcas, lojistas e profissionais da arquitetura e do design em encontros presenciais repletos de troca, aprendizado e inspiração.
            </p>
            <p class="text-lg leading-relaxed mb-8">
                Ao promover um Cafezinho na sua loja, você cria a oportunidade de apresentar seu espaço e produtos de forma acolhedora e estratégica para um público altamente qualificado: arquitetas, designers e criadores de conteúdo que valorizam boas experiências e relações humanas.
            </p>
            <img src="{{ asset('img/3.jpeg') }}" alt="Comunidade" class="rounded-lg shadow-lg mb-6">
        </div>
    </section>

    <section class="bg-black text-white px-6 text-justify-center
                min-h-screen flex flex-col justify-center items-center
                min-h-0 py-28 block justify-normal items-stretch">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-4xl md:text-5xl font-semibold mb-4">Como funciona?</h2>
            <h3 class="text-2xl md:text-3xl font-semibold mb-4">Evento formato tradicional: Cafezinho (para 25/30 profissionais)</h3>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Parceria personalizada:</b> alinhamos juntos o tema do encontro, que pode envolver oficinas práticas, palestras, rodas de conversa ou produção de conteúdo colaborativo.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Duração média:</b> das 14 as 17hs, com um ambiente descontraído, café, networking e muita troca. Formato de evento individual. Gratuito para as empresas.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Ativação da sua marca:</b> sua loja será o palco do evento, com divulgação nas redes sociais do ArqClub e das participantes, ampliando a visibilidade e fortalecendo sua presença no mercado.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Organização:</b> nós cuidamos da curadoria dos conteúdos, da dinâmica do encontro e da mobilização das profissionais convidadas. Você oferece o espaço e o coffebreak, e se quiser, pode também sugerir brindes ou cortesias para tornar o momento ainda mais especial.</p>
            <p class="text-lg leading-relaxed mb-4">O <b>Cafezinho ArqClub</b> também acontece no formato “Talks”, uma proposta intimista e inspiradora que conecta marcas, lojistas e profissionais da arquitetura e design por meio da troca de experiências reais e relevantes.</p>
            <h3 class="text-2xl md:text-3xl font-semibold mb-4">Evento formato Talks: (para 10/12 profissionais) </h3>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Estudos de caso apresentados por arquitetas:</b> profissionais convidadas do ArqClub compartilham experiências práticas, mostrando projetos reais, desafios e soluções, sempre com foco em inspirar e gerar aprendizados para quem está presente.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Formato intimista:</b> encontros exclusivos para grupos de 10 a 12 pessoas, promovendo um ambiente acolhedor, de muita troca e proximidade entre os participantes.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Duração média:</b> de 1h30 a 2 horas, com espaço para apresentação, perguntas e conversas informais, sempre acompanhadas de um café e momentos de networking. Neste formato, os estudos de caso são apresentados em 2 ou 3 dias consecutivos, para abarcar o publico interessado de até 36 pessoas. Empresas pagam uma taxa. Possibilidade de fechar eventos recorrentes.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Ativação da sua marca:</b> sua loja será o cenário desse encontro, destacando seus produtos e espaço de forma orgânica e estratégica. O evento conta ainda com divulgação prévia nas redes sociais do ArqClub e das participantes, ampliando a visibilidade da sua marca para um público altamente qualificado.</p>
            <p class="text-lg leading-relaxed mb-4">✔️ <b>Organização completa:</b> o ArqClub cuida da curadoria das arquitetas, da mediação das conversas e de toda a estrutura do evento. Você entra com o espaço e com o coffeebreak, e se quiser, pode também oferecer brindes ou experiências para tornar o momento ainda mais marcante.</p>

            <p class="text-lg leading-relaxed mb-4">Se sua marca acredita na força do encontro, na troca de ideias e quer receber um evento transformador, vamos conversar!</p>

            <div class="flex flex-col items-center justify-center mt-4">
                <p class="text-lg font-semibold leading-relaxed">Vem tomar um cafezinho e criar conexões significativas com a gente! ☕✨</p>
                <a
                    href="https://wa.me/5548999945233?text=Quero%20promover%20um%20cafezinho!"
                    target="_blank"
                    class="mt-4 px-8 py-4 border-2 border-amber-600 text-amber-600 text-lg font-bold rounded-full bg-transparent hover:bg-amber-600 hover:text-white transition">
                    Quero promover um cafezinho!
                </a>
            </div>
        </div>
    </section>

    @vite('resources/js/app.js')
</body>

</html>