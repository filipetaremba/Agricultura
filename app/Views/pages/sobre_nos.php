<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-agro-green to-green-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Sobre Nós</h1>
        <p class="text-xl text-gray-100">Conheça nossa história e compromisso com a agricultura sustentável</p>
    </div>
</section>

<!-- Nossa História -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Nossa História</h2>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Fundada em 2010, a AgroLanding nasceu da paixão pela agricultura e do desejo de oferecer soluções 
                    inovadoras e sustentáveis para o setor agrícola em Moçambique.
                </p>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Ao longo dos anos, desenvolvemos expertise em diversas áreas da agricultura, desde o cultivo 
                    tradicional até técnicas modernas de jardinagem e paisagismo.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Hoje, somos reconhecidos pela qualidade dos nossos serviços e pelo compromisso com a 
                    satisfação dos nossos clientes e com a preservação do meio ambiente.
                </p>
            </div>
            <div class="bg-gradient-to-br from-agro-green to-green-600 rounded-2xl p-12 text-white">
                <div class="text-center">
                    <i class="fas fa-leaf text-8xl mb-6 opacity-50"></i>
                    <h3 class="text-4xl font-bold mb-2">13+</h3>
                    <p class="text-xl">Anos de Experiência</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Missão, Visão e Valores -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Missão, Visão e Valores</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Missão -->
            <div class="bg-white p-8 rounded-xl shadow-md">
                <div class="w-16 h-16 bg-agro-green/10 rounded-full flex items-center justify-center mb-6 mx-auto">
                    <i class="fas fa-bullseye text-3xl text-agro-green"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-4 text-center text-gray-800">Missão</h3>
                <p class="text-gray-600 text-center leading-relaxed">
                    Fornecer soluções agrícolas de excelência, promovendo práticas sustentáveis e contribuindo 
                    para o desenvolvimento da comunidade.
                </p>
            </div>
            
            <!-- Visão -->
            <div class="bg-white p-8 rounded-xl shadow-md">
                <div class="w-16 h-16 bg-agro-green/10 rounded-full flex items-center justify-center mb-6 mx-auto">
                    <i class="fas fa-eye text-3xl text-agro-green"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-4 text-center text-gray-800">Visão</h3>
                <p class="text-gray-600 text-center leading-relaxed">
                    Ser referência nacional em serviços agrícolas, reconhecida pela qualidade, inovação 
                    e compromisso ambiental.
                </p>
            </div>
            
            <!-- Valores -->
            <div class="bg-white p-8 rounded-xl shadow-md">
                <div class="w-16 h-16 bg-agro-green/10 rounded-full flex items-center justify-center mb-6 mx-auto">
                    <i class="fas fa-heart text-3xl text-agro-green"></i>
                </div>
                <h3 class="text-2xl font-semibold mb-4 text-center text-gray-800">Valores</h3>
                <ul class="text-gray-600 space-y-2">
                    <li class="flex items-center">
                        <i class="fas fa-check text-agro-green mr-2"></i>
                        Sustentabilidade
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-agro-green mr-2"></i>
                        Excelência
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-agro-green mr-2"></i>
                        Integridade
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-agro-green mr-2"></i>
                        Inovação
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Nossa Equipa -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Nossa Equipa</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Profissionais dedicados e experientes, prontos para realizar o seu projeto.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Membro 1 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="bg-gradient-to-br from-agro-green to-green-600 h-48 flex items-center justify-center">
                    <i class="fas fa-user-tie text-white text-6xl"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">João Silva</h3>
                    <p class="text-agro-green font-medium mb-3">Diretor Geral</p>
                    <p class="text-gray-600 text-sm">Especialista em gestão agrícola com 15 anos de experiência.</p>
                </div>
            </div>
            
            <!-- Membro 2 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="bg-gradient-to-br from-green-600 to-agro-dark-green h-48 flex items-center justify-center">
                    <i class="fas fa-user-tie text-white text-6xl"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Maria Santos</h3>
                    <p class="text-agro-green font-medium mb-3">Engenheira Agrónoma</p>
                    <p class="text-gray-600 text-sm">Especializada em agricultura sustentável e orgânica.</p>
                </div>
            </div>
            
            <!-- Membro 3 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="bg-gradient-to-br from-agro-dark-green to-green-800 h-48 flex items-center justify-center">
                    <i class="fas fa-user-tie text-white text-6xl"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Carlos Mendes</h3>
                    <p class="text-agro-green font-medium mb-3">Especialista em Paisagismo</p>
                    <p class="text-gray-600 text-sm">Designer de jardins com projetos premiados.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-agro-green to-green-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Quer Saber Mais?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">Entre em contato conosco e descubra como podemos ajudar no seu projeto.</p>
        <a href="<?= base_url('/contato') ?>" 
           class="inline-block bg-white text-agro-green px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
            Entre em Contato
        </a>
    </div>
</section>

<?= $this->endSection() ?>