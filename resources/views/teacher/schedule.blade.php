<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du temps - School App</title>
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
        <h2 class="text-3xl font-bold mb-6">Mon emploi du temps</h2>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="grid grid-cols-6 gap-1">
                <!-- En-têtes des jours -->
                <div class="bg-gray-200 p-4 font-semibold text-center">Heure</div>
                <div class="bg-gray-200 p-4 font-semibold text-center">Lundi</div>
                <div class="bg-gray-200 p-4 font-semibold text-center">Mardi</div>
                <div class="bg-gray-200 p-4 font-semibold text-center">Mercredi</div>
                <div class="bg-gray-200 p-4 font-semibold text-center">Jeudi</div>
                <div class="bg-gray-200 p-4 font-semibold text-center">Vendredi</div>

                @php
                    $hours = ['08:00', '09:00', '10:00', '11:00', '14:00', '15:00', '16:00', '17:00'];
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                @endphp

                @foreach($hours as $hour)
                    <div class="bg-gray-100 p-4 font-semibold text-center border-r">{{ $hour }}</div>
                    @foreach($days as $day)
                        @php
                            $schedule = $schedules->where('day_of_week', $day)->where('start_time', $hour)->first();
                        @endphp
                        <div class="p-4 border-r border-b {{ $schedule ? 'bg-green-100' : 'bg-white' }}">
                            @if($schedule)
                                <div class="text-sm">
                                    <div class="font-semibold text-green-800">{{ $schedule->subject->name }}</div>
                                    <div class="text-green-600">{{ $schedule->schoolClass->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $schedule->room ?? 'Salle non définie' }}</div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>
