<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Enseignant - Gestion Scolaire</title>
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
        .class-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #17a2b8;
        }
        .announcement-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #ffc107;
        }
        .grade-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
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
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-chalkboard-teacher me-1"></i>
                    {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link">
                        <i class="fas fa-sign-out-alt me-1"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="fas fa-chalkboard-teacher me-2"></i>
                    Tableau de bord Enseignant
                </h1>
            </div>
        </div>

        <!-- Teacher Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Informations personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Nom :</strong> {{ auth()->user()->name }}</p>
                        <p><strong>Email :</strong> {{ auth()->user()->email }}</p>
                        <p><strong>Téléphone :</strong> {{ auth()->user()->phone ?? 'Non renseigné' }}</p>
                        <p><strong>Adresse :</strong> {{ auth()->user()->address ?? 'Non renseignée' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            Statistiques
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="stat-card text-center">
                                    <h3>{{ $teacherStats['classes']->count() }}</h3>
                                    <p class="mb-0">Classes</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card text-center">
                                    <h3>{{ $teacherStats['announcements']->count() }}</h3>
                                    <p class="mb-0">Annonces</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classes and Announcements -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-school me-2"></i>
                            Mes classes
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($teacherStats['classes'] as $schedule)
                            <div class="class-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $schedule->schoolClass->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $schedule->subject->name }}</small>
                                        <br>
                                        <small class="text-muted">{{ $schedule->day }} - {{ $schedule->start_time }} à {{ $schedule->end_time }}</small>
                                    </div>
                                    <span class="badge bg-info">{{ $schedule->room ?? 'Salle non spécifiée' }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune classe assignée</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bullhorn me-2"></i>
                            Mes annonces
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($teacherStats['announcements'] as $announcement)
                            <div class="announcement-item">
                                <div>
                                    <strong>{{ $announcement->title }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($announcement->content, 100) }}</small>
                                    <br>
                                    <small class="text-muted">{{ $announcement->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune annonce publiée</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Grades -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-star me-2"></i>
                            Notes récentes
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($teacherStats['recent_grades']->count() > 0)
                            <div class="row">
                                @foreach($teacherStats['recent_grades'] as $grade)
                                    <div class="col-md-6 mb-3">
                                        <div class="grade-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $grade->student->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $grade->subject->name }}</small>
                                                    <br>
                                                    <small class="text-muted">{{ $grade->created_at->format('d/m/Y') }}</small>
                                                </div>
                                                <span class="badge bg-success fs-6">{{ $grade->grade }}/20</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Aucune note saisie récemment</p>
                        @endif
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
                                <a href="/admin/grades" class="btn btn-outline-success w-100">
                                    <i class="fas fa-star me-2"></i>
                                    Saisir des notes
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="/admin/announcements" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-bullhorn me-2"></i>
                                    Publier une annonce
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="/admin/absences" class="btn btn-outline-info w-100">
                                    <i class="fas fa-calendar-times me-2"></i>
                                    Gérer les absences
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="/admin/schedules" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-calendar me-2"></i>
                                    Voir l'emploi du temps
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
