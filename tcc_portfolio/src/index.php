<?php
$is_subpage = false;
require_once __DIR__ . '/layout/header.php';
?>

    <!-- Seção Hero / Apresentação -->
    <section id="sobre" class="pt-32 pb-20 px-6 max-w-5xl mx-auto">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/20 text-orange-400 text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-orange-400 animate-pulse"></span>
            Trabalho de Conclusão de Curso • Técnico em Informática
        </div>
        <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight leading-tight mb-6">
            Da teoria à prática: minha jornada no <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-amber-400">Estágio em TI</span>.
        </h1>
        <p class="text-lg text-slate-400 max-w-2xl leading-relaxed mb-8">
            Este portfólio documenta a minha evolução técnica durante o período de treinamento e atuação profissional. Aqui apresento as tecnologias dominadas, os desafios de infraestrutura e os projetos desenvolvidos na empresa.
        </p>
        <div class="flex flex-wrap gap-4">
            <a href="#timeline" class="px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg hover:bg-orange-600 transition-all shadow-lg shadow-orange-500/20">
                Explorar Linha do Tempo
            </a>
            <a href="https://github.com" target="_blank" class="card-bg px-6 py-3 bg-slate-900 text-white font-semibold rounded-lg border border-slate-800 hover:border-orange-500/50 transition-all">
                Repositório GitHub
            </a>
        </div>
    </section>

    <!-- Seção Timeline (HTML Direto) -->
    <section id="timeline" class="py-20 px-6 max-w-5xl mx-auto border-t border-slate-800/80">
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-white mb-3">Cronologia de Aprendizado</h2>
            <p class="text-slate-400">A evolução das competências adquiridas em ordem cronológica durante o treinamento.</p>
        </div>

        <div class="relative border-l-2 border-slate-800 ml-3 md:ml-6 space-y-12">
            
            <!-- Fase 01 -->
            <div class="relative pl-8 md:pl-12 group">
                <span class="timeline-dot absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-[#0f141c] border-2 border-orange-500 group-hover:bg-orange-500 transition-colors"></span>
                <div class="card-bg bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 md:p-8 hover:border-orange-500/40 transition-all">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-400">
                            Fase 01 • Preparação e Organização
                        </span>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-sky-500/10 text-sky-400 border-sky-500/20">Docker</span>
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-orange-500/10 text-orange-400 border-orange-500/20">Git & GitHub</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">
                        Padronizando o Ambiente e Organizando Códigos
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Antes de começar a criar soluções, aprendi como os profissionais organizam seus computadores e arquivos. Utilizei o <strong>Docker</strong> para garantir que os programas rodassem sem falhas (eliminando aquele velho problema de "na minha máquina funciona, na dos outros não"). Em paralelo, usei o <strong>Git e GitHub</strong> para guardar cópias seguras do meu código e controlar cada alteração feita.
                    </p>
                </div>
            </div>

            <!-- Fase 02 -->
            <div class="relative pl-8 md:pl-12 group">
                <span class="timeline-dot absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-[#0f141c] border-2 border-orange-500 group-hover:bg-orange-500 transition-colors"></span>
                <div class="card-bg bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 md:p-8 hover:border-orange-500/40 transition-all">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-400">
                            Fase 02 • A Cara do Sistema (Front-end)
                        </span>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-amber-500/10 text-amber-400 border-amber-500/20">HTML5 & CSS3</span>
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-purple-500/10 text-purple-400 border-purple-500/20">Bootstrap</span>
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-teal-500/10 text-teal-400 border-teal-500/20">Tailwind CSS</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">
                        Criando Telas Fáceis de Usar e Bonitas
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Foquei em como o usuário enxerga e interage com o sistema. Comecei aprendendo a estrutura básica com <strong>HTML e CSS</strong>. Depois, para ganhar tempo e deixar o visual profissional sem precisar desenhar tudo do zero, utilizei ferramentas prontas de design como o <strong>Bootstrap</strong> e o moderno <strong>Tailwind CSS</strong> (que inclusive dá vida a este próprio site do TCC).
                    </p>
                </div>
            </div>

            <!-- Fase 03 -->
            <div class="relative pl-8 md:pl-12 group">
                <span class="timeline-dot absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-[#0f141c] border-2 border-orange-500 group-hover:bg-orange-500 transition-colors"></span>
                <div class="card-bg bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 md:p-8 hover:border-orange-500/40 transition-all">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-400">
                            Fase 03 • Conexão e Automação
                        </span>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-emerald-500/10 text-emerald-400 border-emerald-500/20">Redes</span>
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-rose-500/10 text-rose-400 border-rose-500/20">n8n</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">
                        Entendendo Redes e Automatizando Tarefas
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Vivenciei o dia a dia de suporte da empresa compreendendo como os computadores conversam entre si através de <strong>Redes de Computadores</strong> (resolvendo falhas de conexão e diagnósticos). Além disso, aprendi a usar o <strong>n8n</strong>, uma ferramenta inteligente que automatiza tarefas repetitivas e liga diferentes sistemas automaticamente.
                    </p>
                </div>
            </div>

            <!-- Fase 04 -->
            <div class="relative pl-8 md:pl-12 group">
                <span class="timeline-dot absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-[#0f141c] border-2 border-orange-500 group-hover:bg-orange-500 transition-colors"></span>
                <div class="card-bg bg-slate-900/40 border border-slate-800/80 rounded-2xl p-6 md:p-8 hover:border-orange-500/40 transition-all">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-400">
                            Fase 04 • Inteligência e Funcionamento (Back-end)
                        </span>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-indigo-500/10 text-indigo-400 border-indigo-500/20">PHP</span>
                            <span class="px-2.5 py-1 text-xs font-medium border rounded-md bg-yellow-500/10 text-yellow-400 border-yellow-500/20">JavaScript</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">
                        Fazendo o Sistema Pensar e Funcionar
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Para fechar o ciclo, aprendi a dar inteligência aos sites. O <strong>JavaScript</strong> serviu para deixar as páginas dinâmicas e interativas direto na tela do usuário. Já o <strong>PHP</strong> foi a linguagem utilizada nos bastidores (no servidor) para processar informações, salvar dados e fazer o sistema rodar de verdade.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- Seção de Projetos Práticos -->
    <section id="projetos" class="py-20 px-6 max-w-5xl mx-auto border-t border-slate-800/80">
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-white mb-3">Projetos & Aulas Desenvolvidas</h2>
            <p class="text-slate-400">Clique em qualquer projeto abaixo para ver os prints, o site publicado e a apostila no Google Docs.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            
            <!-- Card Projeto 01 -->
            <a href="projetos/projeto01.php" class="card-bg group bg-slate-900/40 border border-slate-800 rounded-2xl overflow-hidden flex flex-col justify-between hover:border-orange-500/50 transition-all duration-300">
                <div>
                    <div class="aspect-video w-full bg-slate-900 overflow-hidden border-b border-slate-800 relative">
                        <img src="img/calc_intermediario.png" 
                             alt="Print do Projeto 01" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.src='https://placehold.co/800x450/0f141c/f97316?text=Print+do+Projeto+01'">
                    </div>

                    <div class="p-6">
                        <span class="text-xs font-semibold text-orange-400 uppercase tracking-wider">
                            Material Didático & Web
                        </span>
                        <h3 class="text-xl font-bold text-white mt-2 mb-3 group-hover:text-orange-400 transition-colors">
                            Aula Web 01: [Nome do Tema da Aula]
                        </h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Desenvolvimento de página web interativa acompanhada de apostila completa no Google Docs para apoio aos alunos.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-4 border-t border-slate-800/60 flex items-center justify-between">
                   
                    <span class="text-xs font-semibold text-orange-400 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Ver detalhes &rarr;
                    </span>
                </div>
            </a>

            <!-- Card Projeto 02 -->
            <a href="projetos/projeto02.php" class="card-bg group bg-slate-900/40 border border-slate-800 rounded-2xl overflow-hidden flex flex-col justify-between hover:border-orange-500/50 transition-all duration-300">
                <div>
                    <div class="aspect-video w-full bg-slate-900 overflow-hidden border-b border-slate-800 relative">
                        <img src="img/elaboração_de_projetos_sociais.png" 
                             alt="Print do Projeto 02" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.src='https://placehold.co/800x450/0f141c/fbbf24?text=Print+do+Projeto+02'">
                    </div>

                    <div class="p-6">
                        <span class="text-xs font-semibold text-orange-400 uppercase tracking-wider">
                            Material Didático & Web
                        </span>
                        <h3 class="text-xl font-bold text-white mt-2 mb-3 group-hover:text-orange-400 transition-colors">
                            Aula Web 02: [Elaboração de Projetos Sociais]
                        </h3>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Criação de ambiente prático em site e guia passo a passo documentado para facilitar o aprendizado em sala.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-4 border-t border-slate-800/60 flex items-center justify-between">
                   
                    <span class="text-xs font-semibold text-orange-400 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                        Ver detalhes &rarr;
                    </span>
                </div>
            </a>

        </div>
    </section>

<?php
require_once __DIR__ . '/layout/footer.php';
?>