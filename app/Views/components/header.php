<!-- Top Bar -->
<div class="bg-agro-green text-white py-2">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="flex flex-col md:flex-row justify-between items-center text-sm">
            
            <!-- Contact Info -->
            <div class="flex items-center space-x-6">
                <a href="mailto:info@taresites.com"
                   class="hover:text-agro-light-green transition flex items-center">
                    <i class="far fa-envelope mr-2"></i>
                    info@taresites.com
                </a>

                <a href="tel:+258853592701"
                   class="hover:text-agro-light-green transition flex items-center">
                    <i class="fas fa-phone mr-2"></i>
                    +258 85 35 92701
                </a>
            </div>

            <!-- Social Media -->
            <div class="hidden md:flex items-center space-x-4 mt-2 md:mt-0">
                <span class="hidden md:inline">Siga-nos:</span>
                <a href="#" class="hover:text-agro-light-green transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="hover:text-agro-light-green transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="hover:text-agro-light-green transition">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="hover:text-agro-light-green transition">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>

        </div>
    </div>
</div>


<!-- Main Header -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 lg:px-16">
        <div class="flex justify-between items-center py-4">
            
            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?= base_url('/') ?>" class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-agro-green rounded-full flex items-center justify-center">
                        <i class="fas fa-seedling text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">AgroLanding</h1>
                        <p class="text-xs text-gray-500">Agricultura & Serviços</p>
                    </div>
                </a>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center space-x-8 ml-auto mr-8">
                <a href="<?= base_url('/') ?>" 
                class="text-gray-700 hover:text-agro-green transition font-medium <?= uri_string() == '' ? 'text-agro-green' : '' ?>">
                    Home
                </a>
                <a href="<?= base_url('/sobre-nos') ?>" 
                class="text-gray-700 hover:text-agro-green transition font-medium <?= uri_string() == 'sobre-nos' ? 'text-agro-green' : '' ?>">
                    Sobre Nós
                </a>
                <a href="<?= base_url('/servicos') ?>" 
                class="text-gray-700 hover:text-agro-green transition font-medium <?= uri_string() == 'servicos' ? 'text-agro-green' : '' ?>">
                    Serviços
                </a>
                <a href="<?= base_url('/contato') ?>" 
                class="text-gray-700 hover:text-agro-green transition font-medium <?= uri_string() == 'contato' ? 'text-agro-green' : '' ?>">
                    Contato
                </a>
            </nav>
            
            <!-- CTA Button -->
            <div class="hidden lg:block">
                <a href="<?= base_url('/contato') ?>" 
                   class="bg-agro-green text-white px-6 py-3 hover:bg-agro-dark-green transition shadow-md">
                    Solicitar Orçamento
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden text-gray-700 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden pb-4">
            <nav class="flex flex-col space-y-3">
                <a href="<?= base_url('/') ?>" 
                   class="text-gray-700 hover:text-agro-green transition font-medium py-2 border-b border-gray-100">
                    Home
                </a>
                <a href="<?= base_url('/sobre-nos') ?>" 
                   class="text-gray-700 hover:text-agro-green transition font-medium py-2 border-b border-gray-100">
                    Sobre Nós
                </a>
                <a href="<?= base_url('/servicos') ?>" 
                   class="text-gray-700 hover:text-agro-green transition font-medium py-2 border-b border-gray-100">
                    Serviços
                </a>
                <a href="<?= base_url('/contato') ?>" 
                   class="text-gray-700 hover:text-agro-green transition font-medium py-2 border-b border-gray-100">
                    Contato
                </a>
                <a href="<?= base_url('/contato') ?>" 
                   class="bg-agro-green text-white px-6 py-3 rounded-lg hover:bg-agro-dark-green transition text-center">
                    Solicitar Orçamento
                </a>
            </nav>
        </div>
    </div>
</header>