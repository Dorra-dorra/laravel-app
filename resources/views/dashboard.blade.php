<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gestion Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-card h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .recent-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-graduation-cap me-2"></i>
                Gestion Scolaire
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>
                            Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin">
                            <i class="fas fa-cog me-1"></i>
                            Administration
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="fas fa-chart-line me-2"></i>
                    Tableau de bord
                </h1>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h3>{{ $stats['total_students'] }}</h3>
                    <p class="mb-0">Élèves</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                    <h3>{{ $stats['total_teachers'] }}</h3>
                    <p class="mb-0">Enseignants</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <i class="fas fa-school fa-2x mb-2"></i>
                    <h3>{{ $stats['total_classes'] }}</h3>
                    <p class="mb-0">Classes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <i class="fas fa-book fa-2x mb-2"></i>
                    <h3>{{ $stats['total_subjects'] }}</h3>
                    <p class="mb-0">Matières</p>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-star me-2"></i>
                            Notes récentes
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($stats['recent_grades'] as $grade)
                            <div class="recent-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $grade->student->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $grade->subject->name }}</small>
                                    </div>
                                    <span class="badge bg-success">{{ $grade->grade }}/20</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune note récente</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-times me-2"></i>
                            Absences récentes
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($stats['recent_absences'] as $absence)
                            <div class="recent-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $absence->student->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $absence->date }}</small>
                                    </div>
                                    <span class="badge bg-warning">Absent</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune absence récente</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bullhorn me-2"></i>
                            Annonces récentes
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($stats['recent_announcements'] as $announcement)
                            <div class="recent-item">
                                <div>
                                    <strong>{{ $announcement->title }}</strong>
                                    <br>
                                    <small class="text-muted">Par {{ $announcement->teacher->name }}</small>
                                    <br>
                                    <small class="text-muted">{{ $announcement->created_at->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune annonce récente</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Actions rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="/admin/users" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-users me-2"></i>
                                    Gérer les utilisateurs
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="/admin/grades" class="btn btn-outline-success w-100">
                                    <i class="fas fa-star me-2"></i>
                                    Gérer les notes
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="/admin/schedules" class="btn btn-outline-info w-100">
                                    <i class="fas fa-calendar me-2"></i>
                                    Gérer les emplois du temps
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="/admin/announcements" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-bullhorn me-2"></i>
                                    Publier une annonce
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
