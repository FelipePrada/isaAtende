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

<body class="text-black font-sans flex flex-col min-h-screen bg-gradient-to-t from-white to-amber-100"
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

    <!-- Hero Section -->
    <section class="pt-16 min-h-screen bg-gradient-to-b from-white to-yellow-0 flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-on-scroll">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6" style="margin-top: 6rem;">
                        Ajude seu filho a <span class="text-yellow-600 relative">falar melhor<span class="absolute bottom-0 left-0 w-full h-1 bg-yellow-600 rounded"></span></span> com materiais práticos
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Materiais exclusivos criados por fonoaudióloga especializada para pais que querem estimular o desenvolvimento da fala e linguagem dos seus filhos em casa.
                    </p>

                    <div class="grid grid-cols-3 gap-8 mb-8">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-600">500+</div>
                            <div class="text-sm text-gray-600">Famílias ajudadas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-600">15+</div>
                            <div class="text-sm text-gray-600">Anos de experiência</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-600">98%</div>
                            <div class="text-sm text-gray-600">Satisfação dos pais</div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#materiais" class="bg-yellow-600 text-white px-8 py-4 rounded-full font-semibold hover:bg-yellow-700 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg text-center">
                            Ver Planos
                        </a>
                        <a href="#sobre" class="border-2 border-yellow-600 text-yellow-600 px-8 py-4 rounded-full font-semibold hover:bg-yellow-600 hover:text-white transition-all duration-300 hover:-translate-y-1 text-center">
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
                            <i class="fas fa-play-circle text-2xl text-yellow-600"></i>
                            <span class="font-semibold text-gray-900">Vídeos práticos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="sobre" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-on-scroll relative">
                    <img src="{{ asset('img/fotoisa.png') }}"
                        alt="Isa Atende"
                        class="w-full h-96 object-cover rounded-3xl shadow-xl">
                </div>

                <div class="animate-on-scroll">
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">
                        Quem é a <span class="text-yellow-600">Fono Isa</span>
                    </h2>
                    
                    <p class="text-xl text-gray-600 mb-8">
                    Isadora Fritsche é a fonoaudióloga que vai atuar no app, oferecendo orientações especializadas e práticas para pais, responsáveis e educadores.
                    </p>

                    <div class="grid sm:grid-cols-2 gap-6 mb-8">
                        <div class="flex items-start space-x-4">
                            <i class="fas fa-graduation-cap text-2xl text-yellow-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Formação</h4>
                                <p class="text-gray-600 text-sm">Bacharelado em Fonoaudiologia - Universidade do Vale do Itajaí;<br>Pós - Graduanda em Avaliação e Terapia em Linguagem Infantil.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <i class="fas fa-certificate text-2xl text-yellow-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Certificações</h4>
                                <p class="text-gray-600 text-sm">CRFa 3-12769;<br>Curso de Aplicadores ABA - CBI of Miami.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2 grid sm:grid-cols-2 gap-6 mb-8 text-gray-600">
                    <div class="flex items-start space-x-4">
                        <i class="fas fa-hand-holding-heart text-2xl text-yellow-600 mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Propósito do App</h4>
                            <p>O Isa Orienta fornece orientações personalizadas sobre desenvolvimento infantil, com vídeos, PDFs e checklists, ajudando pais e educadores a estimular a linguagem, comportamento e interação social das crianças de forma prática e segura.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <i class="fas fa-users text-2xl text-yellow-600 mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-1">Público-alvo</h4>
                            <p>Pais ou responsáveis de crianças pequenas que enfrentam dificuldades para estimular o desenvolvimento.</p>
                            <p>Educadores de creches e pré-escolas que buscam orientações práticas para adaptar atividades e melhorar a comunicação com a família.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Materials Section -->
    <section id="materiais" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    Materiais Exclusivos para <span class="text-yellow-600">Desenvolvimento Infantil</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Conteúdos práticos e baseados em evidências científicas para você aplicar em casa
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <!-- Kit Completo -->
                <div class="animate-on-scroll bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative border-4 border-yellow-600 transform scale-105">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-yellow-600 text-white px-4 py-2 rounded-full text-sm font-semibold">
                        Mais Popular
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-600 to-yellow-700 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-video text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Kit Completo: Primeiras Palavras</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Conjunto completo com vídeos práticos e PDFs para estimular as primeiras palavras do seu bebê (6-24 meses).
                    </p>

                    <div class="space-y-3 mb-8">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-play text-yellow-600"></i>
                            <span class="text-gray-700">12 vídeos práticos</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file-pdf text-yellow-600"></i>
                            <span class="text-gray-700">Guia completo em PDF</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-calendar text-yellow-600"></i>
                            <span class="text-gray-700">Cronograma de atividades</span>
                        </div>
                    </div>

                    <div class="text-center mb-6">
                        <span class="text-gray-400 line-through text-lg">R$ 197</span>
                        <span class="text-4xl font-bold text-yellow-600 ml-2">R$ 97</span>
                    </div>

                    <button class="w-full bg-yellow-600 text-white py-4 rounded-2xl font-semibold hover:bg-yellow-700 transition-all duration-300 hover:-translate-y-1">
                        Quero Este Kit
                    </button>
                </div>

                <!-- Guia de Estimulação -->
                <div class="animate-on-scroll bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-book text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Guia: Estimulação em Casa</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Manual prático com 50+ atividades para estimular a fala e linguagem no dia a dia.
                    </p>

                    <div class="space-y-3 mb-8">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file-pdf text-green-600"></i>
                            <span class="text-gray-700">E-book de 80 páginas</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-list text-green-600"></i>
                            <span class="text-gray-700">50+ atividades práticas</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-child text-green-600"></i>
                            <span class="text-gray-700">Para idades 0-6 anos</span>
                        </div>
                    </div>

                    <div class="text-center mb-6">
                        <span class="text-4xl font-bold text-green-600">R$ 47</span>
                    </div>

                    <button class="w-full border-2 border-green-600 text-green-600 py-4 rounded-2xl font-semibold hover:bg-green-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                        Adquirir Guia
                    </button>
                </div>

                <!-- Jogos e Brincadeiras -->
                <div class="animate-on-scroll bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-gamepad text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Jogos e Brincadeiras</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Coleção de jogos terapêuticos para tornar o aprendizado divertido e natural.
                    </p>

                    <div class="space-y-3 mb-8">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-video text-purple-600"></i>
                            <span class="text-gray-700">8 vídeos demonstrativos</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-print text-purple-600"></i>
                            <span class="text-gray-700">Materiais para imprimir</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-smile text-purple-600"></i>
                            <span class="text-gray-700">Atividades lúdicas</span>
                        </div>
                    </div>

                    <div class="text-center mb-6">
                        <span class="text-4xl font-bold text-purple-600">R$ 67</span>
                    </div>

                    <button class="w-full border-2 border-purple-600 text-purple-600 py-4 rounded-2xl font-semibold hover:bg-purple-600 hover:text-white transition-all duration-300 hover:-translate-y-1">
                        Ver Jogos
                    </button>
                </div>
            </div>

            <!-- Bundle Offer -->
            <div class="animate-on-scroll bg-gradient-to-r from-yellow-600 to-yellow-700 rounded-3xl p-8 md:p-12 text-center text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold mb-4">🎁 Oferta Especial: Kit Completo</h3>
                    <p class="text-xl mb-8 opacity-90">Adquira todos os materiais juntos e economize R$ 114!</p>

                    <div class="flex items-center justify-center space-x-4 mb-8">
                        <span class="text-2xl line-through opacity-70">R$ 211</span>
                        <span class="text-5xl font-bold">R$ 97</span>
                        <span class="bg-white/20 px-4 py-2 rounded-full text-sm font-semibold">Economize 54%</span>
                    </div>

                    <button class="bg-white text-yellow-600 px-12 py-4 rounded-full text-xl font-bold hover:bg-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl mb-4">
                        Quero o Kit Completo
                    </button>
                    <div class="text-sm opacity-80">⏰ Oferta por tempo limitado</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="depoimentos" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">O que os pais estão dizendo</h2>
                <p class="text-xl text-gray-600">Depoimentos reais de famílias que transformaram a comunicação dos seus filhos</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="animate-on-scroll bg-gray-50 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 italic leading-relaxed">
                        "Os materiais da Dra. Ana foram fundamentais para o desenvolvimento do meu filho. Em 3 meses, ele passou de poucas palavras para formar frases completas!"
                    </p>
                    <div class="flex items-center space-x-4">
                        <img src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg?auto=compress&cs=tinysrgb&w=150"
                            alt="Maria Santos"
                            class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-semibold text-gray-900">Maria Santos</h4>
                            <p class="text-gray-600 text-sm">Mãe do Pedro, 3 anos</p>
                        </div>
                    </div>
                </div>

                <div class="animate-on-scroll bg-gray-50 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 italic leading-relaxed">
                        "Finalmente encontrei materiais práticos e fáceis de aplicar. Minha filha adora as atividades e eu vejo o progresso dela todos os dias."
                    </p>
                    <div class="flex items-center space-x-4">
                        <img src="https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg?auto=compress&cs=tinysrgb&w=150"
                            alt="Ana Costa"
                            class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-semibold text-gray-900">Ana Costa</h4>
                            <p class="text-gray-600 text-sm">Mãe da Sofia, 2 anos</p>
                        </div>
                    </div>
                </div>

                <div class="animate-on-scroll bg-gray-50 rounded-3xl p-8 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6 italic leading-relaxed">
                        "Como pai, me sentia perdido sobre como ajudar meu filho. Os vídeos da Dra. Ana me deram confiança e ferramentas práticas."
                    </p>
                    <div class="flex items-center space-x-4">
                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=150"
                            alt="Carlos Silva"
                            class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <h4 class="font-semibold text-gray-900">Carlos Silva</h4>
                            <p class="text-gray-600 text-sm">Pai do Miguel, 4 anos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Perguntas Frequentes</h2>
                <p class="text-xl text-gray-600">Tire suas dúvidas sobre os materiais</p>
            </div>

            <div class="space-y-4">
                <div class="animate-on-scroll bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-question w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <h4 class="text-lg font-semibold text-gray-900">Para que idade são indicados os materiais?</h4>
                        <i class="fas fa-chevron-down text-yellow-600 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <p class="px-8 pb-6 text-gray-600 leading-relaxed">
                            Os materiais são desenvolvidos para crianças de 0 a 6 anos, com atividades específicas para cada faixa etária. Cada material indica claramente a idade recomendada.
                        </p>
                    </div>
                </div>

                <div class="animate-on-scroll bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-question w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <h4 class="text-lg font-semibold text-gray-900">Como recebo os materiais após a compra?</h4>
                        <i class="fas fa-chevron-down text-yellow-600 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <p class="px-8 pb-6 text-gray-600 leading-relaxed">
                            Todos os materiais são digitais. Após a confirmação do pagamento, você recebe imediatamente por email o acesso à área exclusiva com todos os conteúdos.
                        </p>
                    </div>
                </div>

                <div class="animate-on-scroll bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-question w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <h4 class="text-lg font-semibold text-gray-900">Posso usar os materiais mesmo sem formação em fonoaudiologia?</h4>
                        <i class="fas fa-chevron-down text-yellow-600 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <p class="px-8 pb-6 text-gray-600 leading-relaxed">
                            Sim! Os materiais foram criados especialmente para pais e cuidadores, com linguagem simples e instruções passo a passo. Não é necessário conhecimento técnico.
                        </p>
                    </div>
                </div>

                <div class="animate-on-scroll bg-white rounded-2xl shadow-lg overflow-hidden">
                    <button class="faq-question w-full px-8 py-6 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                        <h4 class="text-lg font-semibold text-gray-900">Há garantia de satisfação?</h4>
                        <i class="fas fa-chevron-down text-yellow-600 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <p class="px-8 pb-6 text-gray-600 leading-relaxed">
                            Sim! Oferecemos 30 dias de garantia incondicional. Se não ficar satisfeito, devolvemos 100% do seu dinheiro.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contato" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12">
                <div class="animate-on-scroll">
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Vamos conversar?</h2>
                    <p class="text-xl text-gray-600 mb-8">
                        Tem dúvidas sobre qual material é ideal para seu filho? Entre em contato comigo!
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                            <i class="fab fa-whatsapp text-3xl text-green-500"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">WhatsApp</h4>
                                <p class="text-gray-600">(11) 99999-9999</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                            <i class="fas fa-envelope text-3xl text-yellow-600"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Email</h4>
                                <p class="text-gray-600">contato@draanasilva.com.br</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                            <i class="fab fa-instagram text-3xl text-pink-500"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Instagram</h4>
                                <p class="text-gray-600">@draanasilva_fono</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="animate-on-scroll">
                    <form id="contactForm" class="bg-gray-50 p-8 rounded-3xl">
                        <div class="mb-6">
                            <input type="text" id="name" name="name" placeholder="Seu nome" required
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-yellow-600 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <input type="email" id="email" name="email" placeholder="Seu email" required
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-yellow-600 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <input type="text" id="child-age" name="child-age" placeholder="Idade do seu filho"
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-yellow-600 focus:border-transparent transition-all">
                        </div>
                        <div class="mb-6">
                            <textarea id="message" name="message" placeholder="Sua mensagem ou dúvida" rows="4"
                                class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-yellow-600 focus:border-transparent transition-all resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-yellow-600 text-white py-4 rounded-2xl font-semibold hover:bg-yellow-700 transition-all duration-300 hover:-translate-y-1">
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

</html>