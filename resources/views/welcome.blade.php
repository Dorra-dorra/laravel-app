<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Scolaire - Plateforme de gestion éducative</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        .btn-hero {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 0 10px 10px 0;
        }
        
        .btn-hero:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .features-section {
            padding: 80px 0;
            background: #f8f9fa;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 2rem;
        }
        
        .services-section {
            padding: 80px 0;
        }
        
        .service-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-right: 20px;
        }
        
        .login-section {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 80px 0;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-login-type {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin: 10px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-login-type:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .stats-section {
            background: var(--primary-color);
            color: white;
            padding: 60px 0;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .footer {
            background: #2c3e50;
            color: white;
            padding: 40px 0;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: white !important;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: rgba(255, 255, 255, 0.8) !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                Gestion Scolaire
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fonctionnalités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#login">Connexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="hero-title">Gestion Scolaire Moderne</h1>
                    <p class="hero-subtitle">
                        Une plateforme complète pour la gestion administrative et pédagogique de votre établissement scolaire. 
                        Simplifiez la communication entre enseignants, élèves et parents.
                    </p>
                    <div>
                        <a href="#login" class="btn btn-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Se connecter
                        </a>
                        <a href="#features" class="btn btn-hero">
                            <i class="fas fa-info-circle me-2"></i>
                            En savoir plus
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-school" style="font-size: 15rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold mb-3">Fonctionnalités Principales</h2>
                    <p class="lead text-muted">Découvrez les outils qui révolutionnent la gestion scolaire</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Gestion des Utilisateurs</h4>
                        <p class="text-muted">
                            Gestion complète des profils élèves, enseignants et administrateurs avec des rôles et permissions personnalisés.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>Suivi des Notes</h4>
                        <p class="text-muted">
                            Système de notation avancé avec historique des notes, moyennes et bulletins personnalisés.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <h4>Emplois du Temps</h4>
                        <p class="text-muted">
                            Gestion des emplois du temps par classe avec planning des cours et salles de classe.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h4>Communication</h4>
                        <p class="text-muted">
                            Système d'annonces et de messagerie pour une communication efficace entre tous les acteurs.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Tableaux de Bord</h4>
                        <p class="text-muted">
                            Tableaux de bord personnalisés avec statistiques en temps réel et indicateurs de performance.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Sécurité Avancée</h4>
                        <p class="text-muted">
                            Protection des données avec authentification sécurisée et chiffrement des informations sensibles.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-4 fw-bold mb-3">Nos Services</h2>
                    <p class="lead text-muted">Des solutions adaptées à chaque utilisateur</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h5>Pour les Élèves</h5>
                            <p class="text-muted mb-0">
                                Consultez vos notes, absences, emploi du temps et communiquez avec vos enseignants.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <h5>Pour les Enseignants</h5>
                            <p class="text-muted mb-0">
                                Gérez vos classes, saisissez les notes, publiez des annonces et suivez les absences.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <h5>Pour les Administrateurs</h5>
                            <p class="text-muted mb-0">
                                Supervision complète de l'établissement avec outils de gestion et statistiques avancées.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div>
                            <h5>Gestion Administrative</h5>
                            <p class="text-muted mb-0">
                                Automatisation des tâches administratives et génération de rapports personnalisés.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 stat-item">
                    <div class="stat-number">500+</div>
                    <div>Élèves</div>
                </div>
                <div class="col-md-3 stat-item">
                    <div class="stat-number">50+</div>
                    <div>Enseignants</div>
                </div>
                <div class="col-md-3 stat-item">
                    <div class="stat-number">20+</div>
                    <div>Classes</div>
                </div>
                <div class="col-md-3 stat-item">
                    <div class="stat-number">15+</div>
                    <div>Matières</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Section -->
    <section id="login" class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="display-4 fw-bold mb-4">Accédez à votre espace</h2>
                    <p class="lead mb-5">Choisissez votre profil pour vous connecter ou créer un compte</p>
                    
                    <div class="login-card">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('login') }}" class="btn-login-type">
                                    <i class="fas fa-user-graduate me-2"></i>
                                    Élève
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('login') }}" class="btn-login-type">
                                    <i class="fas fa-chalkboard-teacher me-2"></i>
                                    Enseignant
                                </a>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('login') }}" class="btn-login-type">
                                    <i class="fas fa-user-tie me-2"></i>
                                    Administrateur
                                </a>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <p class="mb-3">Nouveau sur la plateforme ?</p>
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-user-plus me-2"></i>
                                Créer un compte
                            </a>
                        </div>
                        
                        <div class="mt-4">
                            <small class="opacity-75">
                                <strong>Comptes de démonstration :</strong><br>
                                Élève: lucas.durand@school.com / password<br>
                                Enseignant: marie.dupont@school.com / password<br>
                                Admin: admin@school.com / password
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-graduation-cap me-2"></i>Gestion Scolaire</h5>
                    <p class="text-muted">
                        Plateforme moderne de gestion scolaire pour un enseignement de qualité.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6>Liens rapides</h6>
                    <ul class="list-unstyled">
                        <li><a href="#features" class="text-muted">Fonctionnalités</a></li>
                        <li><a href="#services" class="text-muted">Services</a></li>
                        <li><a href="#login" class="text-muted">Connexion</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>Contact</h6>
                    <ul class="list-unstyled text-muted">
                        <li><i class="fas fa-envelope me-2"></i>contact@school.com</li>
                        <li><i class="fas fa-phone me-2"></i>+33 1 23 45 67 89</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-muted mb-0">
                        © 2025 Gestion Scolaire. Tous droits réservés.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(102, 126, 234, 0.95) !important';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.1) !important';
            }
        });
    </script>
</body>
</html>
