<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Élève - Gestion Scolaire</title>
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
        .grade-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #28a745;
        }
        .absence-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #ffc107;
        }
        .schedule-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #17a2b8;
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
                    <i class="fas fa-user me-1"></i>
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
                    <i class="fas fa-user-graduate me-2"></i>
                    Tableau de bord Élève
                </h1>
            </div>
        </div>

        <!-- Student Info -->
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
                        <p><strong>Classe :</strong> {{ auth()->user()->schoolClass->name ?? 'Non assigné' }}</p>
                        <p><strong>Téléphone :</strong> {{ auth()->user()->phone ?? 'Non renseigné' }}</p>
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
                                    <h3>{{ $studentStats['grades']->count() }}</h3>
                                    <p class="mb-0">Notes</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-card text-center">
                                    <h3>{{ $studentStats['absences']->count() }}</h3>
                                    <p class="mb-0">Absences</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grades and Absences -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-star me-2"></i>
                            Mes notes
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($studentStats['grades'] as $grade)
                            <div class="grade-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $grade->subject->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $grade->created_at->format('d/m/Y') }}</small>
                                    </div>
                                    <span class="badge bg-success fs-6">{{ $grade->grade }}/20</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune note disponible</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-times me-2"></i>
                            Mes absences
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($studentStats['absences'] as $absence)
                            <div class="absence-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $absence->date }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $absence->reason ?? 'Aucune raison spécifiée' }}</small>
                                    </div>
                                    <span class="badge bg-warning">Absent</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Aucune absence enregistrée</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            Mon emploi du temps
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($studentStats['class_schedule']->count() > 0)
                            <div class="row">
                                @foreach($studentStats['class_schedule'] as $schedule)
                                    <div class="col-md-6 mb-3">
                                        <div class="schedule-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $schedule->subject->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $schedule->day }} - {{ $schedule->start_time }} à {{ $schedule->end_time }}</small>
                                                </div>
                                                <span class="badge bg-info">{{ $schedule->room ?? 'Salle non spécifiée' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Aucun emploi du temps disponible</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
