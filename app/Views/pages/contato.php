<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-agro-green to-green-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Entre em Contato</h1>
        <p class="text-xl text-gray-100">Estamos prontos para atender suas necessidades agrícolas</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Informações de Contato -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Fale Conosco</h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Tem alguma dúvida ou quer solicitar um orçamento? Entre em contato conosco através 
                    do formulário ou pelos meios abaixo. Nossa equipa está pronta para ajudar!
                </p>
                
                <!-- Informações -->
                <div class="space-y-6 mb-8">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-agro-green/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-agro-green"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Endereço</h3>
                            <p class="text-gray-600">Av. Principal, Nº 123<br>Maputo, Moçambique</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-agro-green/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-phone text-agro-green"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Telefone</h3>
                            <p class="text-gray-600">+258 123 456 789</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-agro-green/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-envelope text-agro-green"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Email</h3>
                            <p class="text-gray-600">info@agricultura.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-agro-green/10 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-clock text-agro-green"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-1">Horário de Atendimento</h3>
                            <p class="text-gray-600">Segunda a Sexta: 08:00 - 18:00<br>Sábado: 08:00 - 13:00</p>
                        </div>
                    </div>
                </div>
                
                <!-- Redes Sociais -->
                <div>
                    <h3 class="font-semibold text-gray-800 mb-4">Siga-nos nas Redes Sociais</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 bg-agro-green/10 hover:bg-agro-green hover:text-white text-agro-green rounded-full flex items-center justify-center transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-agro-green/10 hover:bg-agro-green hover:text-white text-agro-green rounded-full flex items-center justify-center transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-agro-green/10 hover:bg-agro-green hover:text-white text-agro-green rounded-full flex items-center justify-center transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-agro-green/10 hover:bg-agro-green hover:text-white text-agro-green rounded-full flex items-center justify-center transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Formulário de Contato -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Envie sua Mensagem</h2>
                
                <!-- Mensagens de Sucesso/Erro -->
                <?php if (session()->has('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= session('success') ?>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->has('errors')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <ul class="list-disc list-inside">
                            <?php foreach (session('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form action="<?= base_url('/contato/enviar') ?>" method="POST" class="space-y-6">
                    <?= csrf_field() ?>
                    
                    <div>
                        <label for="nome" class="block text-gray-700 font-medium mb-2">
                            Nome Completo <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nome" 
                               name="nome" 
                               value="<?= old('nome') ?>"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-agro-green focus:border-transparent outline-none"
                               placeholder="Seu nome completo"
                               required>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block text-gray-700 font-medium mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="<?= old('email') ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-agro-green focus:border-transparent outline-none"
                                   placeholder="seu@email.com"
                                   required>
                        </div>
                        
                        <div>
                            <label for="telefone" class="block text-gray-700 font-medium mb-2">
                                Telefone <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" 
                                   id="telefone" 
                                   name="telefone" 
                                   value="<?= old('telefone') ?>"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-agro-green focus:border-transparent outline-none"
                                   placeholder="+258 123 456 789"
                                   required>
                        </div>
                    </div>
                    
                    <div>
                        <label for="assunto" class="block text-gray-700 font-medium mb-2">
                            Assunto <span class="text-red-500">*</span>
                        </label>
                        <select id="assunto" 
                                name="assunto" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-agro-green focus:border-transparent outline-none"
                                required>
                            <option value="">Selecione um assunto</option>
                            <option value="Orçamento" <?= old('assunto') == 'Orçamento' ? 'selected' : '' ?>>Solicitar Orçamento</option>
                            <option value="Informações" <?= old('assunto') == 'Informações' ? 'selected' : '' ?>>Informações sobre Serviços</option>
                            <option value="Dúvidas" <?= old('assunto') == 'Dúvidas' ? 'selected' : '' ?>>Dúvidas Gerais</option>
                            <option value="Reclamação" <?= old('assunto') == 'Reclamação' ? 'selected' : '' ?>>Reclamação</option>
                            <option value="Outro" <?= old('assunto') == 'Outro' ? 'selected' : '' ?>>Outro</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="mensagem" class="block text-gray-700 font-medium mb-2">
                            Mensagem <span class="text-red-500">*</span>
                        </label>
                        <textarea id="mensagem" 
                                  name="mensagem" 
                                  rows="5" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-agro-green focus:border-transparent outline-none resize-none"
                                  placeholder="Descreva sua necessidade ou dúvida..."
                                  required><?= old('mensagem') ?></textarea>
                    </div>
                    
                    <div>
                        <button type="submit" 
                                class="w-full bg-agro-green text-white px-8 py-4 rounded-lg font-semibold hover:bg-agro-dark-green transition shadow-md">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Enviar Mensagem
                        </button>
                    </div>
                    
                    <p class="text-sm text-gray-500 text-center">
                        <span class="text-red-500">*</span> Campos obrigatórios
                    </p>
                </form>
            </div>
            
        </div>
    </div>
</section>

<!-- Mapa (Placeholder) -->
<section class="py-0">
    <div class="w-full h-96 bg-gray-200 relative overflow-hidden">
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center">
                <i class="fas fa-map-marked-alt text-6xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Mapa - Integrar Google Maps aqui</p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>