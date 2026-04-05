<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre o Jogo - Fragmentos de Éter</title>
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
        
        .story-section {
            padding: var(--spacing-xl) 0;
        }
        
        .story-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .story-text {
            color: var(--color-text-secondary);
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: var(--spacing-md);
        }
        
        .story-text p {
            margin-bottom: var(--spacing-sm);
        }
        
        .lore-card {
            background: var(--gradient-glow);
            border: 1px solid rgba(6, 182, 212, 0.2);
            border-radius: var(--border-radius-lg);
            padding: var(--spacing-lg);
            margin: var(--spacing-lg) 0;
        }
        
        .lore-card h3 {
            font-family: var(--font-display);
            color: var(--color-cyan);
            margin-bottom: var(--spacing-sm);
            font-size: 1.5rem;
        }
        
        .character-section {
            background: var(--color-bg-secondary);
            padding: var(--spacing-xl) 0;
        }
        
        .character-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-md);
            margin-top: var(--spacing-lg);
        }
        
        .character-card {
            background: var(--color-bg-primary);
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: var(--border-radius-md);
            padding: var(--spacing-md);
            transition: var(--transition-medium);
        }
        
        .character-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            transform: translateY(-5px);
        }
        
        .character-avatar {
            width: 100%;
            aspect-ratio: 1;
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(139, 92, 246, 0.1));
            border-radius: var(--border-radius-md);
            margin-bottom: var(--spacing-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
        
        .character-card h3 {
            font-family: var(--font-display);
            color: var(--color-text-primary);
            margin-bottom: var(--spacing-xs);
        }
        
        .character-card p {
            color: var(--color-text-secondary);
            font-size: 0.95rem;
            line-height: 1.7;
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
                <li><a href="sobre.php" class="nav-link active">Sobre</a></li>
                <li><a href="mecanicas.php" class="nav-link">Mecânicas</a></li>
                <li><a href="galeria.php" class="nav-link">Galeria</a></li>
                <li><a href="contato.php" class="nav-link">Contato</a></li>
                <li><a href="#" class="btn-nav">Jogar Demo</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1 class="page-title">A História</h1>
            <p class="page-subtitle">Descubra os segredos de um mundo despedaçado pelo colapso do Éter</p>
        </div>
    </header>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <p><strong>Aetherea</strong> já foi um mundo próspero, onde civilizações antigas dominavam a manipulação do Éter — uma energia cósmica que fluía através de toda a realidade. Por milênios, essa força sustentou a vida, a tecnologia e a magia em perfeito equilíbrio.</p>
                    
                    <p>Mas o equilíbrio foi quebrado. O <strong>Grande Colapso</strong> reduziu o mundo a fragmentos flutuantes, ilhas de realidade suspensas em um vazio infinito. Civilizações inteiras foram apagadas, e apenas ecos de seu conhecimento permanecem.</p>
                </div>
                
                <div class="lore-card">
                    <h3>O Viajante do Éter</h3>
                    <p>Você é um dos últimos capazes de manipular o Éter residual. Marcado por uma antiga profecia, sua jornada não é apenas sobre sobrevivência — é sobre restaurar o que foi perdido, ou aceitar que alguns fragmentos devem permanecer quebrados.</p>
                </div>
                
                <div class="story-text">
                    <p>Cada região que você explora guarda memórias do passado. Cada inimigo que enfrenta carrega a corrupção do Colapso. E cada fragmento de Éter que coleta é um passo mais perto da verdade sobre o que realmente aconteceu.</p>
                    
                    <p><strong>O mundo está quebrado. Mas nas mãos certas, até os fragmentos podem ser reconstruídos.</strong></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Character Section -->
    <section class="character-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Personagens & Entidades</h2>
                <div class="title-divider"></div>
            </div>
            
            <div class="character-grid">
                <div class="character-card">
                    <div class="character-avatar">⚔️</div>
                    <h3>O Viajante</h3>
                    <p>Protagonista marcado pelo Éter. Único capaz de manipular fragmentos da realidade e restaurar o caminho através das ruínas.</p>
                </div>
                
                <div class="character-card">
                    <div class="character-avatar">👁️</div>
                    <h3>Os Observadores</h3>
                    <p>Entidades antigas que testemunharam o Colapso. Alguns oferecem conhecimento; outros, apenas advertências sombrias.</p>
                </div>
                
                <div class="character-card">
                    <div class="character-avatar">💀</div>
                    <h3>Corrompidos</h3>
                    <p>Criaturas que perderam sua essência para o Éter instável. Guardam fragmentos valiosos, mas atacam sem piedade.</p>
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
