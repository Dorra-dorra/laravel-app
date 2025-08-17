<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - School App</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">School App</h1>
            <div class="flex space-x-4">
                <a href="{{ route("student.dashboard") }}" class="hover:text-blue-200">Dashboard</a>
                <a href="{{ route("student.schedule") }}" class="hover:text-blue-200">Emploi du temps</a>
                <a href="{{ route("student.grades") }}" class="hover:text-blue-200">Notes</a>
                <a href="{{ route("student.absences") }}" class="hover:text-blue-200">Absences</a>
                <a href="{{ route("student.messages") }}" class="hover:text-blue-200">Messages</a>
                <form method="POST" action="{{ route("logout") }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-blue-200">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <h2 class="text-3xl font-bold mb-6">Messages reçus</h2>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($messages->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($messages as $message)
                        <div class="p-6 {{ $message->read_at ? "bg-gray-50" : "bg-white" }}">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $message->subject }}</h3>
                                        @if(!$message->read_at)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Nouveau
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">De: {{ $message->sender->name }}</p>
                                    <p class="text-gray-700 mt-2">{{ $message->message }}</p>
                                    <p class="text-xs text-gray-500 mt-2">{{ $message->created_at->format("d/m/Y H:i") }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-4"></i>
                    <p>Aucun message reçu</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
