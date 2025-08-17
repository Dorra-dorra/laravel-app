<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des annonces - School App</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">School App - Enseignant</h1>
            <div class="flex space-x-4">
                <a href="{{ route('teacher.dashboard') }}" class="hover:text-green-200">Dashboard</a>
                <a href="{{ route('teacher.schedule') }}" class="hover:text-green-200">Emploi du temps</a>
                <a href="{{ route('teacher.grades') }}" class="hover:text-green-200">Notes</a>
                <a href="{{ route('teacher.announcements') }}" class="hover:text-green-200">Annonces</a>
                <a href="{{ route('teacher.messages') }}" class="hover:text-green-200">Messages</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-green-200">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <h2 class="text-3xl font-bold mb-6">Gestion des annonces</h2>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b">
                <button class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                    <i class="fas fa-plus mr-2"></i>Créer une annonce
                </button>
            </div>

            <div class="divide-y divide-gray-200">
                @if($announcements->count() > 0)
                    @foreach($announcements as $announcement)
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</h3>
                                        @if($announcement->is_important)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Important
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-gray-700 mt-2">{{ $announcement->content }}</p>
                                    <p class="text-xs text-gray-500 mt-2">{{ $announcement->date->format('d/m/Y') }}</p>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-indigo-600 hover:text-indigo-900">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-bullhorn text-4xl mb-4"></i>
                        <p>Aucune annonce créée</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
