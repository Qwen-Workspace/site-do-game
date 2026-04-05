<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria - Fragmentos de Éter</title>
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
        
        .gallery-section {
            padding: var(--spacing-xl) 0;
        }
        
        .gallery-filter {
            display: flex;
            justify-content: center;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-lg);
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: transparent;
            border: 1px solid rgba(6, 182, 212, 0.3);
            color: var(--color-text-secondary);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            transition: var(--transition-fast);
            font-family: var(--font-body);
            font-size: 0.9rem;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: rgba(6, 182, 212, 0.1);
            border-color: var(--color-cyan);
            color: var(--color-text-primary);
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: var(--spacing-md);
        }
        
        .gallery-item {
            position: relative;
            aspect-ratio: 16/9;
            border-radius: var(--border-radius-md);
            overflow: hidden;
            cursor: pointer;
            border: 1px solid rgba(139, 92, 246, 0.1);
            transition: var(--transition-medium);
        }
        
        .gallery-item:hover {
            border-color: rgba(139, 92, 246, 0.3);
            transform: scale(1.02);
            box-shadow: 0 10px 40px rgba(139, 92, 246, 0.15);
        }
        
        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition-medium);
        }
        
        .gallery-item:hover .gallery-image {
            transform: scale(1.05);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: var(--spacing-md);
            background: linear-gradient(to top, rgba(10, 14, 26, 0.95), transparent);
            opacity: 0;
            transition: var(--transition-fast);
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-caption {
            color: var(--color-text-primary);
            font-family: var(--font-display);
            font-size: 1rem;
            letter-spacing: 1px;
        }
        
        .gallery-category {
            color: var(--color-cyan);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: var(--spacing-xs);
        }
        
        /* Placeholder gradients for images */
        .img-placeholder-1 { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%); }
        .img-placeholder-2 { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%); }
        .img-placeholder-3 { background: linear-gradient(135deg, #312e81 0%, #4c1d95 50%, #6d28d9 100%); }
        .img-placeholder-4 { background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 50%, #0284c7 100%); }
        .img-placeholder-5 { background: linear-gradient(135deg, #115e59 0%, #0d9488 50%, #14b8a6 100%); }
        .img-placeholder-6 { background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 50%, #8b5cf6 100%); }
        
        .featured-section {
            background: var(--color-bg-secondary);
            padding: var(--spacing-xl) 0;
        }
        
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: var(--spacing-lg);
        }
        
        .featured-item {
            position: relative;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            aspect-ratio: 16/10;
            border: 1px solid rgba(6, 182, 212, 0.2);
        }
        
        .featured-item:hover {
            border-color: rgba(6, 182, 212, 0.4);
        }
        
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .featured-grid {
                grid-template-columns: 1fr;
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
                <li><a href="mecanicas.php" class="nav-link">Mecânicas</a></li>
                <li><a href="galeria.php" class="nav-link active">Galeria</a></li>
                <li><a href="contato.php" class="nav-link">Contato</a></li>
                <li><a href="#" class="btn-nav">Jogar Demo</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1 class="page-title">Galeria</h1>
            <p class="page-subtitle">Explore artes conceituais, cenários e personagens do universo fragmentado</p>
        </div>
    </header>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            
            <div class="gallery-filter">
                <button class="filter-btn active" data-filter="all">Todos</button>
                <button class="filter-btn" data-filter="cenarios">Cenários</button>
                <button class="filter-btn" data-filter="personagens">Personagens</button>
                <button class="filter-btn" data-filter="inimigos">Inimigos</button>
                <button class="filter-btn" data-filter="concept">Concept Art</button>
            </div>
            
            <div class="gallery-grid">
                <!-- Gallery Item 1 -->
                <div class="gallery-item fade-in" data-category="cenarios">
                    <div class="gallery-image img-placeholder-1"></div>
                    <div class="gallery-overlay">
                        <div class="gallery-category">Cenário</div>
                        <div class="gallery-caption">Abismo Cristalino</div>
                    </div>
                </div>
                
                <!-- Gallery Item 2 -->
                <div class="gallery-item fade-in" data-category="personagens">
                    <div class="gallery-image img-placeholder-2"></div>
                    <div class="gallery-overlay">
                        <div class="gallery-category">Personagem</div>
                        <div class="gallery-caption">O Viajante do Éter</div>
                    </div>
                </div>
                
                <!-- Gallery Item 3 -->
                <div class="gallery-item fade-in" data-category="inimigos">
                    <div class="gallery-image img-placeholder-3"></div>
                    <div class="gallery-overlay">
                        <div class="gallery-category">Inimigo</div>
                        <div class="gallery-caption">Guardião Corrompido</div>
                    </div>
                </div>
                
                <!-- Gallery Item 4 -->
                <div class="gallery-item fade-in" data-category="cenarios">
                    <div class="gallery-image img-placeholder-4"></div>
                    <div class="gallery-overlay">
                        <div class="gallery-category">Cenário</div>
                        <div class="gallery-caption">Ruínas Ancestrais</div>
                    </div>
                </div>
                
                <!-- Gallery Item 5 -->
                <div class="gallery-item fade-in" data-category="concept">
                    <div class="gallery-image img-placeholder-5"></div>
                    <div class="gallery-overlay">
                        <div class="gallery-category">Concept Art</div>
                        <div class="gallery-caption">Design de Fragmentos</div>
                    </div>
                </div>
                
                <!-- Gallery Item 6 -->
                <div class="gallery-item fade-in" data-category="cenarios">
                    <div class="gallery-image img-placeholder-6"></div>
                    <div class="gallery-overlay">
                        <div class="gallery-category">Cenário</div>
                        <div class="gallery-caption">Núcleo do Éter</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Section -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Arte em Destaque</h2>
                <div class="title-divider"></div>
            </div>
            
            <div class="featured-grid">
                <div class="featured-item fade-in">
                    <div class="gallery-image img-placeholder-1" style="aspect-ratio: 16/10;"></div>
                </div>
                <div class="featured-item fade-in">
                    <div class="gallery-image img-placeholder-3" style="aspect-ratio: 16/10;"></div>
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
    <script>
        // Gallery Filter Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');
            
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Update active button
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filter = this.getAttribute('data-filter');
                    
                    // Filter items
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 100);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
            
            // Lightbox functionality (placeholder)
            galleryItems.forEach(item => {
                item.addEventListener('click', function() {
                    const caption = this.querySelector('.gallery-caption').textContent;
                    alert('Visualização ampliada de: ' + caption + '\n\n(Em breve: lightbox completo)');
                });
            });
        });
    </script>
</body>
</html>
