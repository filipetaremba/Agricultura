<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-agro-green to-green-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Nossos Serviços</h1>
        <p class="text-xl text-gray-100">Soluções completas para todas as suas necessidades agrícolas</p>
    </div>
</section>

<!-- Serviços Principais -->
<section class="py-16">
    <div class="container mx-auto px-4">
        
        <!-- Serviço 1 -->
        <div class="mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <div class="inline-block bg-agro-green/10 px-4 py-2 rounded-full mb-4">
                        <span class="text-agro-green font-semibold">Serviço Premium</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Manutenção Agrícola</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Oferecemos serviços completos de manutenção e cultivo de terras agrícolas. Nossa equipa 
                        experiente garante que sua produção atinja o máximo potencial com técnicas modernas e sustentáveis.
                    </p>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Preparação e análise de solo</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Plantio e cultivo especializado</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Controle de pragas ecológico</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Irrigação e drenagem</span>
                        </li>
                    </ul>
                    <a href="<?= base_url('/contato') ?>" 
                       class="inline-block bg-agro-green text-white px-6 py-3 rounded-lg hover:bg-agro-dark-green transition">
                        Solicitar Orçamento
                    </a>
                </div>
                <div class="order-1 lg:order-2">
                    <div class="bg-gradient-to-br from-agro-green to-green-600 rounded-2xl p-12 h-96 flex items-center justify-center">
                        <i class="fas fa-tractor text-white text-9xl opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Serviço 2 -->
        <div class="mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="bg-gradient-to-br from-green-600 to-agro-dark-green rounded-2xl p-12 h-96 flex items-center justify-center">
                        <i class="fas fa-seedling text-white text-9xl opacity-50"></i>
                    </div>
                </div>
                <div>
                    <div class="inline-block bg-agro-green/10 px-4 py-2 rounded-full mb-4">
                        <span class="text-agro-green font-semibold">Popular</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Jardinagem Profissional</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Criamos e mantemos jardins exuberantes que transformam qualquer espaço. Do design inicial 
                        à manutenção contínua, cuidamos de cada detalhe do seu jardim.
                    </p>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Design e planejamento de jardins</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Plantio de flores e arbustos</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Manutenção regular e poda</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Controle de ervas daninhas</span>
                        </li>
                    </ul>
                    <a href="<?= base_url('/contato') ?>" 
                       class="inline-block bg-agro-green text-white px-6 py-3 rounded-lg hover:bg-agro-dark-green transition">
                        Solicitar Orçamento
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Serviço 3 -->
        <div class="mb-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <div class="inline-block bg-agro-green/10 px-4 py-2 rounded-full mb-4">
                        <span class="text-agro-green font-semibold">Exclusivo</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Paisagismo & Design</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Transformamos espaços exteriores em ambientes únicos e funcionais. Nossos projetos de paisagismo 
                        combinam estética, sustentabilidade e funcionalidade.
                    </p>
                    <ul class="space-y-3 mb-6">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Projeto paisagístico personalizado</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Instalação de sistemas de irrigação</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Iluminação paisagística</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-agro-green mt-1 mr-3"></i>
                            <span class="text-gray-600">Construção de caminhos e decks</span>
                        </li>
                    </ul>
                    <a href="<?= base_url('/contato') ?>" 
                       class="inline-block bg-agro-green text-white px-6 py-3 rounded-lg hover:bg-agro-dark-green transition">
                        Solicitar Orçamento
                    </a>
                </div>
                <div class="order-1 lg:order-2">
                    <div class="bg-gradient-to-br from-agro-dark-green to-green-800 rounded-2xl p-12 h-96 flex items-center justify-center">
                        <i class="fas fa-tree text-white text-9xl opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>

<!-- Outros Serviços -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Outros Serviços</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Oferecemos uma variedade de serviços complementares.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-water text-4xl text-agro-green mb-4"></i>
                <h3 class="font-semibold text-gray-800 mb-2">Sistemas de Irrigação</h3>
                <p class="text-sm text-gray-600">Instalação e manutenção</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-cut text-4xl text-agro-green mb-4"></i>
                <h3 class="font-semibold text-gray-800 mb-2">Poda de Árvores</h3>
                <p class="text-sm text-gray-600">Poda profissional e segura</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-leaf text-4xl text-agro-green mb-4"></i>
                <h3 class="font-semibold text-gray-800 mb-2">Adubação Orgânica</h3>
                <p class="text-sm text-gray-600">Fertilização natural</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-xl transition">
                <i class="fas fa-flask text-4xl text-agro-green mb-4"></i>
                <h3 class="font-semibold text-gray-800 mb-2">Análise de Solo</h3>
                <p class="text-sm text-gray-600">Diagnóstico completo</p>
            </div>
        </div>
    </div>
</section>

<!-- Processo -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Como Trabalhamos</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Um processo simples e transparente do início ao fim.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-agro-green text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
                <h3 class="font-semibold text-gray-800 mb-2">Consulta Inicial</h3>
                <p class="text-gray-600 text-sm">Conversamos sobre suas necessidades</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-agro-green text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
                <h3 class="font-semibold text-gray-800 mb-2">Orçamento</h3>
                <p class="text-gray-600 text-sm">Proposta detalhada e transparente</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-agro-green text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
                <h3 class="font-semibold text-gray-800 mb-2">Execução</h3>
                <p class="text-gray-600 text-sm">Realizamos o trabalho com qualidade</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-agro-green text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">4</div>
                <h3 class="font-semibold text-gray-800 mb-2">Acompanhamento</h3>
                <p class="text-gray-600 text-sm">Suporte contínuo após conclusão</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-agro-green to-green-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Interessado nos Nossos Serviços?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">Solicite um orçamento gratuito e sem compromisso.</p>
        <a href="<?= base_url('/contato') ?>" 
           class="inline-block bg-white text-agro-green px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
            Solicitar Orçamento Gratuito
        </a>
    </div>
</section>

<?= $this->endSection() ?>