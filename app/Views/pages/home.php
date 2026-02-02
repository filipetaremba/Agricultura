<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="relative bg-white overflow-hidden">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[600px] py-12 lg:py-0">
            <!-- Left Content -->
            <div class="order-2 lg:order-1">
                <div class="inline-block bg-agro-green/10 px-4 py-2 mb-4">
                    <span class="text-agro-green font-semibold text-sm">🌿 Profissionais em Agricultura</span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                    Agricultura de<br>
                    <span class="text-agro-green">Excelência</span>
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    Transformamos espaços verdes com expertise profissional. Mais de 10 anos de experiência 
                    em jardinagem, paisagismo e agricultura sustentável.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    <a href="<?= base_url('/servicos') ?>" 
                       class="bg-agro-green text-white px-8 py-4 font-semibold hover:bg-agro-dark-green transition shadow-lg text-center inline-flex items-center justify-center">
                        Ver Serviços
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="<?= base_url('/contato') ?>" 
                       class="bg-white border-2 border-gray-300 text-gray-700 px-8 py-4 font-semibold hover:border-agro-green hover:text-agro-green transition text-center inline-flex items-center justify-center">
                        <i class="fas fa-phone mr-2"></i>
                        Fale Conosco
                    </a>
                </div>
                <!-- Stats -->
                <!-- <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-200">
                    <div>
                        <div class="text-3xl font-bold text-agro-green mb-1">10+</div>
                        <div class="text-sm text-gray-600">Anos de Experiência</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-agro-green mb-1">500+</div>
                        <div class="text-sm text-gray-600">Projetos Concluídos</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-agro-green mb-1">100%</div>
                        <div class="text-sm text-gray-600">Clientes Satisfeitos</div>
                    </div>
                </div> -->
            </div>
            
            <!-- Right Image -->
            <div class="order-1 lg:order-2">
                <div class="relative">
                    <!-- Main Image -->
                    <div class="overflow-hidden shadow-2xl h-[500px]">
                        <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=800&h=500&fit=crop" 
                             alt="Jardineiro profissional trabalhando" 
                             class="w-full h-full object-cover">
                    </div>
                    <!-- Floating Card -->
                    <div class="absolute bottom-8 left-8 bg-white shadow-xl p-6 max-w-xs">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-agro-green flex items-center justify-center">
                                <i class="fas fa-check text-white text-xl"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">Certificado</div>
                                <div class="text-sm text-gray-600">Profissionais Qualificados</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section with Green Background -->
<section class="bg-agro-green text-white py-20">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div>
                <h2 class="text-3xl md:text-4xl font-bold mb-6">
                    Tenha o Seu Jardim dos Sonhos com Produtos Frescos
                </h2>
                <p class="text-lg text-white/90 mb-8 leading-relaxed">
                    Nossa equipa especializada oferece soluções completas para transformar o seu espaço 
                    verde em um verdadeiro paraíso natural. Desde o planejamento até a manutenção contínua.
                </p>
                
                <!-- Features Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/20 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-leaf text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">100% Orgânico</h3>
                            <p class="text-sm text-white/80">Produtos naturais e sustentáveis</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/20 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-certificate text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">Certificados</h3>
                            <p class="text-sm text-white/80">Profissionais licenciados</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/20 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-headset text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">Suporte 24/7</h3>
                            <p class="text-sm text-white/80">Atendimento sempre disponível</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-white/20 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-truck text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">Entrega Rápida</h3>
                            <p class="text-sm text-white/80">Serviços ágeis e pontuais</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Image -->
            <div class="relative">
                <div class="overflow-hidden shadow-2xl h-[400px]">
                    <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=700&h=400&fit=crop" 
                         alt="Jardim paisagístico profissional" 
                         class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Nossos Serviços Profissionais</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Soluções completas para todas as suas necessidades em agricultura e paisagismo</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-white overflow-hidden shadow-lg hover:shadow-2xl transition group">
                <div class="relative h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1558904541-efa843a96f01?w=400&h=300&fit=crop" 
                         alt="Jardinagem Residencial" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-agro-green/10 flex items-center justify-center mb-4">
                        <i class="fas fa-spa text-2xl text-agro-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Jardinagem<br>Residencial</h3>
                    <p class="text-gray-600 mb-4">Design e manutenção de jardins para residências com cuidado profissional.</p>
                    <a href="<?= base_url('/servicos') ?>" class="text-agro-green font-semibold hover:underline inline-flex items-center">
                        Saiba mais <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>
            
            <!-- Service 2 -->
            <div class="bg-white overflow-hidden shadow-lg hover:shadow-2xl transition group">
                <div class="relative h-64 overflow-hidden">
                    <img src="https://images.homify.com/c_fill,f_auto,h_700,q_auto/v1504562239/p/photo/image/2210847/alessandra_arquiteta-1937.jpg" 
                         alt="Paisagismo Comercial" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-agro-green/10 flex items-center justify-center mb-4">
                        <i class="fas fa-tree text-2xl text-agro-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Paisagismo<br>Comercial</h3>
                    <p class="text-gray-600 mb-4">Projetos de paisagismo para empresas e espaços comerciais modernos.</p>
                    <a href="<?= base_url('/servicos') ?>" class="text-agro-green font-semibold hover:underline inline-flex items-center">
                        Saiba mais <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>
            
            <!-- Service 3 -->
            <div class="bg-white overflow-hidden shadow-lg hover:shadow-2xl transition group">
                <div class="relative h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=400&h=300&fit=crop" 
                         alt="Manutenção de Jardins" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>
                <div class="p-6">
                    <div class="w-14 h-14 bg-agro-green/10 flex items-center justify-center mb-4">
                        <i class="fas fa-seedling text-2xl text-agro-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Manutenção<br>Contínua</h3>
                    <p class="text-gray-600 mb-4">Planos de manutenção regular para manter seu jardim sempre impecável.</p>
                    <a href="<?= base_url('/servicos') ?>" class="text-agro-green font-semibold hover:underline inline-flex items-center">
                        Saiba mais <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Section with Image and Text -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left Image -->
            <div class="order-2 lg:order-1">
                <div class="overflow-hidden shadow-2xl h-[500px]">
                    <img src="https://img.freepik.com/fotos-gratis/retrato-de-um-femininas-e-macho-jardineiro-segurando-enxada-e-potted-plantas-cesta-jardim_23-2148165255.jpg" 
                         alt="Equipa profissional de jardinagem" 
                         class="w-full h-full object-cover">
                </div>
            </div>
            
            <!-- Right Content -->
            <div class="order-1 lg:order-2">
                <div class="inline-block bg-agro-green/10 px-4 py-2 mb-4">
                    <span class="text-agro-green font-semibold text-sm">Por Que Escolher-nos</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Confiança Construída com Dedicação e Qualidade
                </h2>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    Com mais de uma década de experiência, transformamos espaços verdes em verdadeiras obras de arte. 
                    Nossa equipa é apaixonada por criar ambientes naturais que superam expectativas.
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-agro-green flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Profissionais Certificados</h3>
                            <p class="text-gray-600">Equipa treinada e certificada com anos de experiência prática</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-agro-green flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Materiais Premium</h3>
                            <p class="text-gray-600">Utilizamos apenas produtos de alta qualidade e sustentáveis</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-agro-green flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1">Garantia de Satisfação</h3>
                            <p class="text-gray-600">100% de garantia em todos os nossos serviços prestados</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <a href="<?= base_url('/sobre-nos') ?>" 
                       class="inline-flex items-center bg-agro-green text-white px-8 py-4 font-semibold hover:bg-agro-dark-green transition shadow-lg">
                        Conheça Nossa História
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio/Gallery Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Galeria de Projetos</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Conheça alguns dos nossos trabalhos realizados com excelência</p>
        </div>
        
        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Gallery Item 1 -->
            <div class="group relative overflow-hidden shadow-lg h-72 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1558904541-efa843a96f01?w=400&h=300&fit=crop" 
                     alt="Jardim Residencial" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <div class="text-white text-center">
                        <h3 class="font-bold text-xl mb-2">Jardim Residencial</h3>
                        <p class="text-sm">Ver detalhes</p>
                    </div>
                </div>
            </div>
            
            <!-- Gallery Item 2 -->
            <div class="group relative overflow-hidden shadow-lg h-72 cursor-pointer">
                <img src="https://images.homify.com/c_fill,f_auto,h_700,q_auto/v1504562239/p/photo/image/2210847/alessandra_arquiteta-1937.jpg" 
                     alt="Paisagismo Comercial" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <div class="text-white text-center">
                        <h3 class="font-bold text-xl mb-2">Paisagismo Comercial</h3>
                        <p class="text-sm">Ver detalhes</p>
                    </div>
                </div>
            </div>
            
            <!-- Gallery Item 3 -->
            <div class="group relative overflow-hidden shadow-lg h-72 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?w=400&h=300&fit=crop" 
                     alt="Horta Urbana" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <div class="text-white text-center">
                        <h3 class="font-bold text-xl mb-2">Horta Urbana</h3>
                        <p class="text-sm">Ver detalhes</p>
                    </div>
                </div>
            </div>
            
            <!-- Gallery Item 4 -->
            <div class="group relative overflow-hidden shadow-lg h-72 cursor-pointer">
                <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=400&h=300&fit=crop" 
                     alt="Parque Público" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <div class="text-white text-center">
                        <h3 class="font-bold text-xl mb-2">Parque Público</h3>
                        <p class="text-sm">Ver detalhes</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">O Que Dizem Nossos Clientes</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Depoimentos reais de clientes satisfeitos com nossos serviços</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-gray-50 p-8 shadow-md">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-600 mb-6 italic">"Excelente trabalho! Transformaram completamente o nosso jardim. Equipa muito profissional e atenciosa."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-agro-green flex items-center justify-center text-white font-bold mr-3">
                        MJ
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Maria João</div>
                        <div class="text-sm text-gray-500">Cliente Residencial</div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="bg-gray-50 p-8 shadow-md">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-600 mb-6 italic">"Profissionalismo do início ao fim. O resultado superou todas as nossas expectativas. Recomendo!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-agro-green flex items-center justify-center text-white font-bold mr-3">
                        AS
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">António Silva</div>
                        <div class="text-sm text-gray-500">Empresário</div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="bg-gray-50 p-8 shadow-md">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-600 mb-6 italic">"Serviço de manutenção impecável. Sempre pontuais e cuidadosos. Estamos muito satisfeitos!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-agro-green flex items-center justify-center text-white font-bold mr-3">
                        CF
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Carla Fernandes</div>
                        <div class="text-sm text-gray-500">Condomínio</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-agro-green to-green-600 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"1\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Pronto para Transformar o Seu Espaço?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto text-white/90">
            Solicite um orçamento gratuito hoje e descubra como podemos criar o jardim dos seus sonhos
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?= base_url('/contato') ?>" 
               class="inline-flex items-center justify-center bg-white text-agro-green px-8 py-4 font-semibold hover:bg-gray-100 transition shadow-lg">
                <i class="fas fa-calendar-check mr-2"></i>
                Solicitar Orçamento Gratuito
            </a>
            <a href="tel:+258123456789" 
               class="inline-flex items-center justify-center bg-transparent border-2 border-white text-white px-8 py-4 font-semibold hover:bg-white hover:text-agro-green transition">
                <i class="fas fa-phone mr-2"></i>
                Ligar Agora
            </a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>