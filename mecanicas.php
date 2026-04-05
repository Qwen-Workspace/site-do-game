<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mecânicas - Fragmentos de Éter</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .page-header {
            padding: 150px 0 80px;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 27, 75, 0.95));
            text-align: center;
            border-bottom: 1px solid rgba(6, 182, 212, 0.1);
        }
        
        .page-title {
            font-family: var(--font-display);
            font-size: clamp(2.5rem, 6vw, 4rem);
            color: var(--color-text-primary);
            margin-bottom: var(--spacing-sm);
            letter-spacing: 4px;
        }
        
        .page-subtitle {
            font-size: 1.2rem;
            color: var(--color-text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .mechanics-detail-section {
            padding: var(--spacing-xl) 0;
        }
        
        .mechanic-detail-card {
            background: var(--color-bg-secondary);
            border: 1px solid rgba(6, 182, 212, 0.1);
            border-radius: var(--border-radius-lg);
            padding: var(--spacing-lg);
            margin-bottom: var(--spacing-md);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-lg);
            align-items: center;
            transition: var(--transition-medium);
        }
        
        .mechanic-detail-card:hover {
            border-color: rgba(6, 182, 212, 0.3);
            box-shadow: 0 10px 40px rgba(6, 182, 212, 0.1);
        }
        
        .mechanic-detail-card:nth-child(even) {
            direction: rtl;
        }
        
        .mechanic-detail-card:nth-child(even) > * {
            direction: ltr;
        }
        
        .mechanic-visual {
            aspect-ratio: 4/3;
            background: var(--gradient-glow);
            border-radius: var(--border-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .mechanic-icon-large {
            width: 120px;
            height: 120px;
            color: var(--color-cyan);
            filter: drop-shadow(0 0 20px rgba(6, 182, 212, 0.5));
        }
        
        .mechanic-info h3 {
            font-family: var(--font-display);
            font-size: 2rem;
            color: var(--color-text-primary);
            margin-bottom: var(--spacing-sm);
            letter-spacing: 2px;
        }
        
        .mechanic-info p {
            color: var(--color-text-secondary);
            line-height: 1.8;
            margin-bottom: var(--spacing-sm);
        }
        
        .mechanic-features {
            list-style: none;
            margin-top: var(--spacing-sm);
        }
        
        .mechanic-features li {
            color: var(--color-text-muted);
            padding: var(--spacing-xs) 0;
            padding-left: var(--spacing-sm);
            border-left: 2px solid var(--color-violet);
            margin-bottom: var(--spacing-xs);
        }
        
        .controls-section {
            background: var(--color-bg-primary);
            padding: var(--spacing-xl) 0;
        }
        
        .controls-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-md);
            margin-top: var(--spacing-lg);
        }
        
        .control-card {
            background: var(--color-bg-secondary);
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: var(--border-radius-md);
            padding: var(--spacing-md);
        }
        
        .control-key {
            display: inline-block;
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.3);
            color: var(--color-cyan);
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: var(--border-radius-sm);
            font-family: monospace;
            font-size: 0.9rem;
            margin-right: var(--spacing-xs);
        }
        
        @media (max-width: 768px) {
            .mechanic-detail-card {
                grid-template-columns: 1fr;
            }
            
            .mechanic-detail-card:nth-child(even) {
                direction: ltr;
            }
        }
    </style>
</head>
<body>
    <!-- Background Effects -->
    <div class="bg-particles" id="particles"></div>
    <div class="bg-gradient"></div>
    
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span class="logo-text">FRAGMENTOS DE <span class="highlight">ÉTER</span></span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link">Início</a></li>
                <li><a href="sobre.php" class="nav-link">Sobre</a></li>
                <li><a href="mecanicas.php" class="nav-link active">Mecânicas</a></li>
                <li><a href="galeria.php" class="nav-link">Galeria</a></li>
                <li><a href="contato.php" class="nav-link">Contato</a></li>
                <li><a href="#" class="btn-nav">Jogar Demo</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1 class="page-title">Mecânicas de Jogo</h1>
            <p class="page-subtitle">Domine o Éter e reconstrua seu caminho através das ruínas</p>
        </div>
    </header>

    <!-- Mechanics Detail Section -->
    <section class="mechanics-detail-section">
        <div class="container">
            
            <!-- Movement -->
            <div class="mechanic-detail-card fade-in">
                <div class="mechanic-visual">
                    <svg class="mechanic-icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                </div>
                <div class="mechanic-info">
                    <h3>Movimentação Fluida</h3>
                    <p>O sistema de movimentação foi projetado para oferecer liberdade vertical e precisão. Cada ação flui naturalmente para a próxima, criando uma dança constante através dos fragmentos do mundo.</p>
                    <ul class="mechanic-features">
                        <li>Pulo duplo com altura variável</li>
                        <li>Dash aéreo em 8 direções</li>
                        <li>Wall-running e wall-jumping</li>
                        <li>Deslizamento em superfícies inclinadas</li>
                        <li>Agarrar-se a bordas de plataformas</li>
                    </ul>
                </div>
            </div>

            <!-- Combat -->
            <div class="mechanic-detail-card fade-in">
                <div class="mechanic-visual">
                    <svg class="mechanic-icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                </div>
                <div class="mechanic-info">
                    <h3>Combate Estratégico</h3>
                    <p>O combate recompensa timing preciso e leitura de padrões. Não se trata apenas de atacar — é sobre encontrar aberturas, contra-atacar no momento certo e usar o ambiente a seu favor.</p>
                    <ul class="mechanic-features">
                        <li>Ataques leves e pesados combináveis</li>
                        <li>Sistema de parry e contra-ataque</li>
                        <li>Habilidades desbloqueáveis com Éter</li>
                        <li>Inimigos com padrões únicos</li>
                        <li>Chefes desafiadores com múltiplas fases</li>
                    </ul>
                </div>
            </div>

            <!-- Fragment Manipulation -->
            <div class="mechanic-detail-card fade-in">
                <div class="mechanic-visual">
                    <svg class="mechanic-icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                        <polyline points="2 17 12 22 22 17"/>
                        <polyline points="2 12 12 17 22 12"/>
                    </svg>
                </div>
                <div class="mechanic-info">
                    <h3>Manipulação de Fragmentos</h3>
                    <p>A mecânica central do jogo. Colete fragmentos de Éter e use-os para manipular a realidade — restaurando plataformas, ativando mecanismos antigos e abrindo caminhos anteriormente inacessíveis.</p>
                    <ul class="mechanic-features">
                        <li>Colete fragmentos espalhados pelo mundo</li>
                        <li>Restaure estruturas quebradas</li>
                        <li>Altere o ambiente para resolver puzzles</li>
                        <li>Desbloqueie áreas secretas</li>
                        <li>Combine fragmentos para efeitos poderosos</li>
                    </ul>
                </div>
            </div>

            <!-- Exploration -->
            <div class="mechanic-detail-card fade-in">
                <div class="mechanic-visual">
                    <svg class="mechanic-icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M2 12h20"/>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                    </svg>
                </div>
                <div class="mechanic-info">
                    <h3>Exploração Profunda</h3>
                    <p>Cada região esconde segredos, memórias do passado e desafios opcionais. A exploração é recompensada com lore, upgrades e fragmentos raros que expandem suas habilidades.</p>
                    <ul class="mechanic-features">
                        <li>Regiões interconectadas estilo metroidvania</li>
                        <li>Segredos escondidos em áreas opcionais</li>
                        <li>Colecionáveis de lore e história</li>
                        <li>Atalhos que se abrem com progressão</li>
                        <li>Áreas que mudam com o tempo</li>
                    </ul>
                </div>
            </div>

            <!-- Progression -->
            <div class="mechanic-detail-card fade-in">
                <div class="mechanic-visual">
                    <svg class="mechanic-icon-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                    </svg>
                </div>
                <div class="mechanic-info">
                    <h3>Progressão & Upgrades</h3>
                    <p>Evolua seu personagem através da jornada. Novas habilidades não apenas tornam o combate mais eficaz — elas abrem novas possibilidades de exploração e resolução de puzzles.</p>
                    <ul class="mechanic-features">
                        <li>Árvore de habilidades baseada em Éter</li>
                        <li>Upgrades de movimento e combate</li>
                        <li>Equipamentos encontrados em baús</li>
                        <li>Melhorias permanentes de status</li>
                        <li>Habilidades que alteram a exploração</li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- Controls Section -->
    <section class="controls-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Controles</h2>
                <div class="title-divider"></div>
            </div>
            
            <div class="controls-grid">
                <div class="control-card">
                    <h4 style="color: var(--color-text-primary); margin-bottom: var(--spacing-sm);">Movimentação</h4>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">W</span><span class="control-key">A</span><span class="control-key">S</span><span class="control-key">D</span> Mover</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">Espaço</span> Pular</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">Shift</span> Correr/Dash</p>
                </div>
                
                <div class="control-card">
                    <h4 style="color: var(--color-text-primary); margin-bottom: var(--spacing-sm);">Combate</h4>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">K</span> Ataque Leve</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">L</span> Ataque Pesado</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">J</span> Habilidade</p>
                </div>
                
                <div class="control-card">
                    <h4 style="color: var(--color-text-primary); margin-bottom: var(--spacing-sm);">Interação</h4>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">E</span> Interagir</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">Q</span> Usar Fragmento</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">Tab</span> Mapa</p>
                </div>
                
                <div class="control-card">
                    <h4 style="color: var(--color-text-primary); margin-bottom: var(--spacing-sm);">Câmera</h4>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">←</span><span class="control-key">→</span> Olhar</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">↑</span><span class="control-key">↓</span> Ajustar</p>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--spacing-xs);"><span class="control-key">R</span> Resetar Câmera</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <span class="footer-logo">FRAGMENTOS DE <span class="highlight">ÉTER</span></span>
                    <p>Um jogo de plataforma atmosférico sobre reconstruir um mundo fragmentado.</p>
                </div>
                <div class="footer-links">
                    <div class="footer-column">
                        <h4>Navegação</h4>
                        <ul>
                            <li><a href="index.php">Início</a></li>
                            <li><a href="sobre.php">Sobre</a></li>
                            <li><a href="mecanicas.php">Mecânicas</a></li>
                            <li><a href="galeria.php">Galeria</a></li>
                            <li><a href="contato.php">Contato</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>Legal</h4>
                        <ul>
                            <li><a href="#">Política de Privacidade</a></li>
                            <li><a href="#">Termos de Uso</a></li>
                            <li><a href="#">Cookies</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Fragmentos de Éter. Todos os direitos reservados.</p>
                <p>Desenvolvido com paixão e Éter.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
