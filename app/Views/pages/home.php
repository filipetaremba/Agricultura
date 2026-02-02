<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-agro-green to-green-600 text-white py-20 overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"1\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Soluções Agrícolas para o Seu Sucesso
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-100">
                    Oferecemos serviços de qualidade em agricultura, jardinagem e paisagismo para transformar o seu espaço.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?= base_url('/servicos') ?>" 
                       class="bg-white text-agro-green px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg text-center">
                        Nossos Serviços
                    </a>
                    <a href="<?= base_url('/contato') ?>" 
                       class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-agro-green transition text-center">
                        Solicitar Orçamento
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                    <i class="fas fa-leaf text-9xl text-white/30"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Por Que Escolher-nos?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Somos especialistas em agricultura com anos de experiência e compromisso com a excelência.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <div class="w-16 h-16 bg-agro-green/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-award text-3xl text-agro-green"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800">Qualidade Garantida</h3>
                <p class="text-gray-600">Compromisso com a excelência em todos os nossos serviços agrícolas.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <div class="w-16 h-16 bg-agro-green/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-users text-3xl text-agro-green"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800">Equipa Experiente</h3>
                <p class="text-gray-600">Profissionais qualificados e dedicados ao seu projeto.</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition">
                <div class="w-16 h-16 bg-agro-green/10 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-leaf text-3xl text-agro-green"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-gray-800">Sustentabilidade</h3>
                <p class="text-gray-600">Práticas ecológicas e sustentáveis para o meio ambiente.</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Nossos Serviços</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Oferecemos uma ampla gama de serviços agrícolas personalizados.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg">
                <div class="bg-gradient-to-br from-agro-green to-green-600 h-64 flex items-center justify-center">
                    <i class="fas fa-tractor text-white text-6xl group-hover:scale-110 transition"></i>
                </div>
                <div class="p-6 bg-white">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Manutenção Agrícola</h3>
                    <p class="text-gray-600 mb-4">Serviços completos de manutenção e cultivo de terras.</p>
                    <a href="<?= base_url('/servicos') ?>" class="text-agro-green font-semibold hover:underline">
                        Saiba mais <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            
            <!-- Service 2 -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg">
                <div class="bg-gradient-to-br from-green-600 to-agro-dark-green h-64 flex items-center justify-center">
                    <i class="fas fa-seedling text-white text-6xl group-hover:scale-110 transition"></i>
                </div>
                <div class="p-6 bg-white">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Jardinagem</h3>
                    <p class="text-gray-600 mb-4">Criação e manutenção de jardins bonitos e saudáveis.</p>
                    <a href="<?= base_url('/servicos') ?>" class="text-agro-green font-semibold hover:underline">
                        Saiba mais <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            
            <!-- Service 3 -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg">
                <div class="bg-gradient-to-br from-agro-dark-green to-green-800 h-64 flex items-center justify-center">
                    <i class="fas fa-tree text-white text-6xl group-hover:scale-110 transition"></i>
                </div>
                <div class="p-6 bg-white">
                    <h3 class="text-xl font-semibold mb-2 text-gray-800">Paisagismo</h3>
                    <p class="text-gray-600 mb-4">Design e implementação de paisagens espetaculares.</p>
                    <a href="<?= base_url('/servicos') ?>" class="text-agro-green font-semibold hover:underline">
                        Saiba mais <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-agro-green to-green-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Pronto para Começar?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">Entre em contato conosco hoje e transforme o seu projeto agrícola em realidade.</p>
        <a href="<?= base_url('/contato') ?>" 
           class="inline-block bg-white text-agro-green px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
            Solicitar Orçamento Gratuito
        </a>
    </div>
</section>

<?= $this->endSection() ?>