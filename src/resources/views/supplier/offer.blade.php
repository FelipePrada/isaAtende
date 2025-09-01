<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isa Orienta — Para Fornecedores</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white font-sans flex flex-col min-h-screen" x-data="{ openLoginModal: false }">

    <x-navbar-site />

    <!-- Modal de Login -->
    <x-modals.login @close-modal="openLoginModal = false">
    </x-modals.login>

    <!-- HERO -->
    <section class="bg-terracota-600 text-black px-6 flex flex-col justify-center items-center min-h-screen md:min-h-[50vh] py-16">
        <h1 class="text-5xl font-bold mb-4">Torne-se Parceiro do Isa Orienta</h1>
        <p class="text-lg max-w-2xl mb-8">Conecte sua marca a uma comunidade vibrante de arquitetas, designers e criadores de conteúdo. Potencialize sua presença e gere novos negócios!</p>
        <a href="https://wa.me/5548999945233?text=Quero%20ser%20parceiro%20do%20Cafezinho!"
            target="_blank"
            class="px-10 py-4 bg-black text-terracota-600 text-lg font-bold rounded-full hover:bg-terracota-700 hover:text-black transition">
            <i class="fab fa-whatsapp mr-3"></i>Quero ser parceiro!
        </a>
    </section>

    <!-- FORMATOS DISPONÍVEIS -->
    <section class="bg-black text-white px-6 flex flex-col justify-center items-center min-h-screen md:min-h-[50vh] py-16">
        <div class="max-w-8xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold text-terracota-600 mb-12">Formatos disponíveis</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 border border-terracota-600 rounded-lg hover:bg-terracota-600 hover:text-black transition">
                    <h3 class="text-2xl font-semibold mb-4">Cafezinho Tradicional</h3>
                    <ul class="text-left space-y-2">
                        <li>✔️ Evento para 30 pessoas;</li>
                        <li>✔️ Duração das 14 as 17h;</li>
                        <li>✔️ Loja patrocina com espaço e coffeebreak;</li>
                        <li>✔️ 1 hora de tour pela loja;</li>
                        <li>✔️ Palestra e oficina feita pela curadoria do cafezinho;</li>
                        <li>✔️ Participação do podcast experience.</li>
                    </ul>
                </div>

                <div class="p-6 border border-terracota-600 rounded-lg hover:bg-terracota-600 hover:text-black transition">
                    <h3 class="text-2xl font-semibold mb-4">Cafezinho Talks</h3>
                    <ul class="text-left space-y-2">
                        <li>✔️ Evento para 10 pessoas durante 3 dias seguidos;</li>
                        <li>✔️ Duração de 2 horas;</li>
                        <li>✔️ Loja patrocina com espaço, coffebreak e taxa de cobertura (serão feitos videos e gravação do conteúdo);</li>
                        <li>✔️ Estudos de caso de arquitetas do grupo com conteúdos relevantes;</li>
                        <li>✔️ Ideal para lançamentos e ativações.</li>
                    </ul>
                </div>

                <div class="p-6 border border-terracota-600 rounded-lg hover:bg-terracota-600 hover:text-black transition">
                    <h3 class="text-2xl font-semibold mb-4">Cafezinho Site</h3>
                    <ul class="text-left space-y-2">
                        <li>✔️ Perfil para divulgação direcionada da loja;</li>
                        <li>✔️ Suporte para divulgação de eventos próprios;</li>
                        <li>✔️ Cadastro de 3 vendedores com contato direto;</li>
                        <li>✔️ Email e redes sociais;</li>
                        <li>✔️ Postagens em rede social com público qualificado;</li>
                        <li>✔️ Cota de pagamento anual.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- BENEFÍCIOS -->
    <section class="bg-gray-900 text-white px-6 flex flex-col justify-center items-center min-h-screen md:min-h-[50vh] py-16">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold text-terracota-600 mb-12">Por que ter um perfil no Cafezinho?</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 border border-terracota-600 rounded-lg hover:bg-terracota-600 hover:text-black transition">
                    <i class="fas fa-bullhorn text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Mais Visibilidade</h3>
                    <p>Exponha sua marca para um público altamente qualificado e engajado.</p>
                </div>

                <div class="p-6 border border-terracota-600 rounded-lg hover:bg-terracota-600 hover:text-black transition">
                    <i class="fas fa-handshake text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Networking Valioso</h3>
                    <p>Crie conexões estratégicas com profissionais e influenciadores do setor.</p>
                </div>

                <div class="p-6 border border-terracota-600 rounded-lg hover:bg-terracota-600 hover:text-black transition">
                    <i class="fas fa-chart-line text-3xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Impulsione Suas Vendas</h3>
                    <p>Amplie sua presença no mercado e gere novas oportunidades de negócios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA FINAL -->
    <section class="bg-terracota-600 text-black px-6 flex flex-col justify-center items-center min-h-screen md:min-h-[50vh] py-16">
        <h2 class="text-4xl font-bold mb-4">Pronto para fazer parte?</h2>
        <p class="text-lg max-w-xl mx-auto mb-8">Vamos juntos criar encontros inspiradores e impulsionar sua marca no universo da arquitetura e do design.</p>
        <a href="https://wa.me/5548999945233?text=Quero%20ser%20parceiro%20do%20Cafezinho!"
            target="_blank"
            class="px-10 py-4 bg-black text-terracota-600 text-lg font-bold rounded-full hover:bg-terracota-700 hover:text-black transition">
            <i class="fab fa-whatsapp mr-3"></i>Quero ser parceiro!
        </a>
    </section>

    @vite('resources/js/app.js')
</body>

</html>
