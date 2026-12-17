<!-- Rodapé -->
    <footer class="py-10 px-6 border-t border-slate-800/80 text-center text-slate-500 text-sm">
        <p class="mb-2">Desenvolvido como Trabalho de Conclusão de Curso (TCC) • Técnico em Informática • <?= date('Y') ?></p>
        <p class="text-xs text-slate-600">
            Ambiente rodando em contêiner Docker • PHP <?= phpversion() ?>
        </p>
    </footer>

    <!-- Script de Animação de Scroll e Controle de Tema -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Animação de entrada dos cards da timeline
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove("opacity-0", "translate-y-4");
                        entry.target.classList.add("opacity-100", "translate-y-0");
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll("#timeline .group").forEach((card) => {
                card.classList.add("opacity-0", "translate-y-4", "transition-all", "duration-700");
                observer.observe(card);
            });

            // Lógica do Modo Claro / Escuro
            const toggleBtn = document.getElementById('theme-toggle');
            const htmlTag = document.documentElement;

            if (htmlTag.classList.contains('light-mode')) {
                updateIcon(true);
            } else {
                updateIcon(false);
            }

            toggleBtn.addEventListener('click', () => {
                htmlTag.classList.toggle('light-mode');
                const isLight = htmlTag.classList.contains('light-mode');
                
                if (isLight) {
                    localStorage.setItem('theme', 'light');
                    updateIcon(true);
                } else {
                    localStorage.setItem('theme', 'dark');
                    updateIcon(false);
                }
            });

            function updateIcon(isLight) {
                const icon = document.getElementById('theme-icon');
                if (isLight) {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>';
                } else {
                    icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>';
                }
            }
        });
    </script>
</body>
</html>