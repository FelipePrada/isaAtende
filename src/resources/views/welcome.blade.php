<!DOCTYPE html>
<html lang="pt-BR">
<?php $i = 2 ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isa Orienta</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-black font-sans flex flex-col min-h-screen bg-gradient-to-t from-white to-terracota-100"
    x-data="{
          openLoginModal: {{ ($errors->has('email') && old('email')) ? 'true' : 'false' }},
          openCadastroModal: {{ session('openCadastroModal', false) ? 'true' : 'false' }},
          cadastroProfile: ''
      }">

    <x-navbar-site />

    <!-- Modal de Login -->
    <x-modals.login @close-modal="openLoginModal = false">
    </x-modals.login>

    <!-- Modal de Cadastro -->
    <x-modals.cadastro @close-modal="openCadastroModal = false">
    </x-modals.cadastro>

    <section class="pt-16 min-h-screen bg-gradient-to-b from-white to-terracota-100 flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-on-scroll">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        Ajude seu filho a <span class="text-terracota-500 relative">falar melhor<span class="absolute bottom-0 left-0 w-full h-1 bg-terracota-500 rounded"></span></span> com materiais práticos
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Orientações rápidas e práticas para facilitar o seu dia a dia e do seu pequeno.
                    </p>

                    <div class="grid grid-cols-3 gap-8 mb-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-terracota-500">500+</div>
                            <div class="text-sm text-gray-600">Famílias ajudadas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-terracota-500">15+</div>
                            <div class="text-sm text-gray-600">Anos de experiência</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-terracota-500">98%</div>
                            <div class="text-sm text-gray-600">Satisfação dos pais</div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#proposito" class="bg-terracota-500 text-white px-8 py-4 rounded-full font-semibold hover:bg-terracota-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg text-center">
                            Nosso Propósito
                        </a>
                        <a href="#sobre" class="border-2 border-terracota-500 text-terracota-500 px-8 py-4 rounded-full font-semibold hover:bg-terracota-500 hover:text-white transition-all duration-300 hover:-translate-y-1 text-center">
                            Conhecer a Dra. Isa
                        </a>
                    </div>
                </div>

                <div class="animate-on-scroll relative">
                    <img src="https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?auto=compress&cs=tinysrgb&w=800"
                        alt="Fonoaudióloga trabalhando com criança"
                        class="w-full h-96 lg:h-[500px] object-cover rounded-3xl shadow-2xl">
                    <div class="absolute bottom-6 left-6 bg-white p-4 rounded-2xl shadow-lg animate-float">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-play-circle text-2xl text-terracota-500"></i>
                            <span class="font-semibold text-gray-900">Vídeos práticos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="sobre" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-on-scroll relative">
                    <img src="{{ asset('img/fotoisa.png') }}"
                        alt="Isa Orienta"
                        class="w-full h-96 object-cover rounded-3xl shadow-xl">
                </div>

                <div class="animate-on-scroll">
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">
                        Quem é a <span class="text-terracota-500">Fono Isa</span>?
                    </h2>

                    <p class="text-xl text-gray-600 mb-8">
                        Isadora Fritsche é a fonoaudióloga que vai atuar no app, oferecendo orientações especializadas e práticas para pais, responsáveis e educadores.
                    </p>

                    <div class="grid sm:grid-cols-2 gap-6 mb-8">
                        <div class="flex items-start space-x-4">
                            <i class="fas fa-graduation-cap text-2xl text-terracota-500 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Formação</h4>
                                <p class="text-gray-600 text-sm">Bacharelado em Fonoaudiologia - Universidade do Vale do Itajaí;<br>Pós - Graduanda em Avaliação e Terapia em Linguagem Infantil.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <i class="fas fa-certificate text-2xl text-terracota-500 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Certificações</h4>
                                <p class="text-gray-600 text-sm">CRFa 3-12769;<br>Curso de Aplicadores ABA - CBI of Miami.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="proposito" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    Qual o <span class="text-terracota-500">Propósito</span> do App?
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    O Isa Orienta fornece orientações personalizadas sobre desenvolvimento infantil, com vídeos, PDFs e checklists, ajudando pais e educadores a estimular a linguagem, comportamento e interação social das crianças de forma prática e segura.
                </p>
                <h2 class="text-4xl font-bold text-gray-900 mb-4 mt-12">
                    Quem é o <span class="text-terracota-500">Público-alvo</span>?
                </h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-8 mb-16">
                <div class="animate-on-scroll bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-baby text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Pais e Responsáveis</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Pais ou responsáveis de crianças pequenas que enfrentam dificuldades para estimular o desenvolvimento.
                    </p>

                    <div class="space-y-3 mb-8">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file-pdf text-green-600"></i>
                            <span class="text-gray-700">E-book de 80 páginas</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-video text-green-600"></i>
                            <span class="text-gray-700">13 vídeos demonstrativos</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-child text-green-600"></i>
                            <span class="text-gray-700">Vídeo exclusivo para a faixa etária do seu filho</span>
                        </div>
                    </div>

                    <button @click="openCadastroModal = true; cadastroProfile = 2;" class="w-full border-2 border-green-600 text-green-600 py-4 rounded-2xl font-semibold hover:bg-green-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                        Quero me cadastrar
                    </button>
                </div>

                <div class="animate-on-scroll bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-school text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Escolas e Educadores</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Educadores de creches e pré-escolas que buscam orientações práticas para adaptar atividades e melhorar a comunicação com a família.
                    </p>

                    <div class="space-y-3 mb-8">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-gray-700">Materiais para imprimir</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-video text-purple-600"></i>
                            <span class="text-gray-700">13 vídeos demonstrativos</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-smile text-purple-600"></i>
                            <span class="text-gray-700">Atividades para todas as faixas etárias</span>
                        </div>
                    </div>

                    <button @click="openCadastroModal = true; cadastroProfile = 3;" class="w-full border-2 border-purple-600 text-purple-600 py-4 rounded-2xl font-semibold hover:bg-purple-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                        Quero me cadastrar
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section id="contato" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12">
                <div class="animate-on-scroll">
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Vamos conversar?</h2>
                    <p class="text-xl text-gray-600 mb-8">
                        Tem dúvidas sobre qual material é ideal para seu filho? Entre em contato comigo!
                    </p>

                    <div class="space-y-6">
                        <div onclick="window.open('https://wa.me/5547988579151', '_blank')"
                            class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors cursor-pointer">
                            <i class="fab fa-whatsapp text-3xl text-green-500"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">WhatsApp</h4>
                                <p class="text-gray-600">(47) 99112-2520</p>
                            </div>
                        </div>

                        <div onclick="window.open('mailto:isadora.f2001@gmail.com', '_blank')"
                            class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors cursor-pointer">
                            <i class="fas fa-envelope text-3xl text-terracota-500"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Email</h4>
                                <p class="text-gray-600">isadora.f2001@gmail.com</p>
                            </div>
                        </div>

                        <div onclick="window.open('https://www.instagram.com/fonoisadorafritsche/', '_blank')"
                            class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors cursor-pointer">
                            <i class="fab fa-instagram text-3xl text-pink-500"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Instagram</h4>
                                <p class="text-gray-600">@fonoisadorafritsche</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="animate-on-scroll">
                    <form id="contactForm" class="bg-gray-50 p-8 rounded-3xl">
                        <div class="mb-6">
                            <input type="text" id="contact_name" name="contact_name" placeholder="Seu nome" required
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-terracota-500 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <input type="email" id="contact_email" name="contact_email" placeholder="Seu email" required
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-terracota-500 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <input type="text" id="contact_phone" name="contact_phone" placeholder="Seu whatsapp" required 
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-terracota-500 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <input type="text" id="child-age" name="child-age" placeholder="Idade do seu filho"
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-terracota-500 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <textarea id="message" name="message" placeholder="Sua mensagem ou dúvida" rows="4"
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-terracota-500 focus:border-transparent transition-all resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-terracota-500 text-white py-4 rounded-2xl font-semibold hover:bg-terracota-700 transition-all duration-300 hover:-translate-y-1">
                            Enviar Mensagem
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <x-btn-suporte />

    <footer class="text-gray-400 text-sm py-4 text-center">
        @fonoisadorafritsche
    </footer>
</body>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        const phoneInput = document.getElementById('contact_phone');
        const phoneMask = new Inputmask('(99) 99999-9999');
        phoneMask.mask(phoneInput);
    });
</script>

</html>