<!-- Footer -->
<footer class="bg-gradient-to-r from-agro-dark-green to-green-800 text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            
            <!-- Logo e Descrição -->
            <div>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                        <i class="fas fa-seedling text-agro-green text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">AgroLanding</h3>
                        <p class="text-sm text-gray-300">Agricultura & Serviços</p>
                    </div>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed mb-6">
                    Oferecemos soluções completas em agricultura, com qualidade e compromisso para o desenvolvimento sustentável do seu negócio.
                </p>
                
                <!-- Social Media -->
                <div>
                    <h4 class="font-semibold mb-3">REDES SOCIAIS</h4>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Page Links -->
            <div>
                <h4 class="font-semibold mb-4 text-lg">LINKS RÁPIDOS</h4>
                <ul class="space-y-3">
                    <li>
                        <a href="<?= base_url('/') ?>" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('/sobre-nos') ?>" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Sobre Nós
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('/servicos') ?>" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Serviços
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('/contato') ?>" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Contato
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Information -->
            <div>
                <h4 class="font-semibold mb-4 text-lg">INFORMAÇÃO</h4>
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            FAQ
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Suporte ao Cliente
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Termos & Condições
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-gray-300 hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Política de Privacidade
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="font-semibold mb-4 text-lg">INFORMAÇÕES DE CONTATO</h4>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <i class="fas fa-phone mt-1 mr-3 text-agro-light-green"></i>
                        <div>
                            <p class="text-gray-300">+258 123 456 789</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-envelope mt-1 mr-3 text-agro-light-green"></i>
                        <div>
                            <p class="text-gray-300">info@agricultura.com</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1 mr-3 text-agro-light-green"></i>
                        <div>
                            <p class="text-gray-300">Av. Principal, Nº 123<br>Maputo, Moçambique</p>
                        </div>
                    </li>
                </ul>
            </div>
            
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-t border-white/10 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-300">
                <p>© <?= date('Y') ?> AgroLanding. Todos os direitos reservados.</p>
                <p class="mt-2 md:mt-0">
                    Desenvolvido com <i class="fas fa-heart text-red-500"></i> para a agricultura
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<button id="scrollToTop" class="fixed bottom-8 right-8 bg-agro-green text-white w-12 h-12 rounded-full shadow-lg hover:bg-agro-dark-green transition opacity-0 pointer-events-none z-50">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
    // Scroll to Top functionality
    const scrollToTopBtn = document.getElementById('scrollToTop');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
        } else {
            scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
        }
    });
    
    scrollToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>