<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fragmentos de Éter - Site Oficial</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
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
                <li><a href="index.php" class="nav-link active">Início</a></li>
                <li><a href="sobre.php" class="nav-link">Sobre</a></li>
                <li><a href="mecanicas.php" class="nav-link">Mecânicas</a></li>
                <li><a href="galeria.php" class="nav-link">Galeria</a></li>
                <li><a href="contato.php" class="nav-link">Contato</a></li>
                <li><a href="#" class="btn-nav">Jogar Demo</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1 class="hero-title glitch" data-text="FRAGMENTOS DE ÉTER">FRAGMENTOS DE ÉTER</h1>
            <p class="hero-subtitle">Um mundo partido em fragmentos. Reconstrua o que restou.</p>
            <div class="hero-buttons">
                <a href="#trailer" class="btn btn-primary">
                    <span class="btn-icon">▶</span> Ver Trailer
                </a>
                <a href="sobre.php" class="btn btn-secondary">
                    Conhecer o Jogo
                </a>
            </div>
        </div>
        <div class="hero-image">
            <div class="floating-fragment fragment-1"></div>
            <div class="floating-fragment fragment-2"></div>
            <div class="floating-fragment fragment-3"></div>
        </div>
        <div class="scroll-indicator">
            <span>Role para explorar</span>
            <div class="scroll-arrow"></div>
        </div>
    </header>

    <!-- Apresentação -->
    <section class="section presentation" id="apresentacao">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">O Colapso do Éter</h2>
                <div class="title-divider"></div>
            </div>
            <div class="presentation-content">
                <div class="presentation-text">
                    <p class="lead">Em um universo despedaçado pela catástrofe cósmica, apenas você pode restaurar o equilíbrio.</p>
                    <p>O mundo de Aetherea foi reduzido a fragmentos flutuantes após o Grande Colapso. Como um Viajante do Éter, você possui a habilidade única de manipular os restos da realidade e reconstruir o caminho através das ruínas.</p>
                    <p>Cada fragmento carrega memórias do passado. Cada passo é uma escolha entre reconstruir ou deixar desaparecer.</p>
                </div>
                <div class="presentation-visual">
                    <div class="visual-card">
                        <div class="crystal-animation"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mecânicas -->
    <section class="section mechanics" id="mecanicas">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Pilares do Gameplay</h2>
                <div class="title-divider"></div>
            </div>
            <div class="mechanics-grid">
                <div class="mechanic-card">
                    <div class="mechanic-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                        </svg>
                    </div>
                    <h3>Movimentação Fluida</h3>
                    <p>Deslize entre plataformas flutuantes com precisão. Pulos duplos, dashes no ar e wall-running permitem navegação vertical dinâmica.</p>
                </div>
                <div class="mechanic-card">
                    <div class="mechanic-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 6v6l4 2"/>
                        </svg>
                    </div>
                    <h3>Combate Estratégico</h3>
                    <p>Domine o timing perfeito. Ataques leves, pesados e contra-ataques criam um sistema de combate fluido e recompensador.</p>
                </div>
                <div class="mechanic-card">
                    <div class="mechanic-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                            <polyline points="2 17 12 22 22 17"/>
                            <polyline points="2 12 12 17 22 12"/>
                        </svg>
                    </div>
                    <h3>Reconstrução de Fragmentos</h3>
                    <p>Manipule a realidade. Reuna fragmentos de Éter para restaurar plataformas, abrir caminhos e desvendar segredos ocultos.</p>
                </div>
                <div class="mechanic-card">
                    <div class="mechanic-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M2 12h20"/>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                        </svg>
                    </div>
                    <h3>Exploração Profunda</h3>
                    <p>Descubra regiões esquecidas. De ruínas cristalinas a abismos etéreos, cada área esconde histórias e desafios únicos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mundo -->
    <section class="section world" id="mundo">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Regiões do Mundo Fragmentado</h2>
                <div class="title-divider"></div>
            </div>
            <div class="world-grid">
                <div class="world-card" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 27, 75, 0.9));">
                    <div class="world-image" style="background: linear-gradient(45deg, #0f172a, #1e293b);">
                        <div class="world-overlay"></div>
                    </div>
                    <div class="world-info">
                        <h3>Abismo Cristalino</h3>
                        <p>Fragmentos suspensos em um vazio infinito, onde cristais de Éter puro emanam energia residual.</p>
                    </div>
                </div>
                <div class="world-card" style="background: linear-gradient(135deg, rgba(30, 27, 75, 0.9), rgba(49, 46, 129, 0.9));">
                    <div class="world-image" style="background: linear-gradient(45deg, #1e1b4b, #312e81);">
                        <div class="world-overlay"></div>
                    </div>
                    <div class="world-info">
                        <h3>Ruínas Ancestrais</h3>
                        <p>Os restos de uma civilização antiga, agora tomados por energia instável e guardiões corrompidos.</p>
                    </div>
                </div>
                <div class="world-card" style="background: linear-gradient(135deg, rgba(49, 46, 129, 0.9), rgba(76, 29, 149, 0.9));">
                    <div class="world-image" style="background: linear-gradient(45deg, #312e81, #4c1d95);">
                        <div class="world-overlay"></div>
                    </div>
                    <div class="world-info">
                        <h3>Núcleo do Éter</h3>
                        <p>O coração pulsante do colapso, onde a realidade se dobra e o tempo perde seu significado.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mídia -->
    <section class="section media" id="trailer">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Mídia & Gameplay</h2>
                <div class="title-divider"></div>
            </div>
            <div class="media-content">
                <div class="trailer-container">
                    <div class="trailer-placeholder">
                        <div class="play-button">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                        <p>Trailer de Anúncio</p>
                    </div>
                </div>
                <div class="screenshots-grid">
                    <div class="screenshot-item">
                        <div class="screenshot-placeholder" style="background: linear-gradient(135deg, #0f172a, #1e293b);"></div>
                    </div>
                    <div class="screenshot-item">
                        <div class="screenshot-placeholder" style="background: linear-gradient(135deg, #1e1b4b, #312e81);"></div>
                    </div>
                    <div class="screenshot-item">
                        <div class="screenshot-placeholder" style="background: linear-gradient(135deg, #312e81, #4c1d95);"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section cta">
        <div class="container">
            <div class="cta-content">
                <h2>Acompanhe a Jornada</h2>
                <p>Junte-se à comunidade e seja o primeiro a saber sobre atualizações, demos e lançamentos.</p>
                <div class="cta-buttons">
                    <a href="contato.php" class="btn btn-primary">Entrar na Newsletter</a>
                    <a href="#" class="btn btn-outline">Seguir nas Redes</a>
                </div>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Discord">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028 14.09 14.09 0 0 0 1.226-1.994.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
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
