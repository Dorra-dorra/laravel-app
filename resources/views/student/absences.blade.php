<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absences - School App</title>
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
        <h2 class="text-3xl font-bold mb-6">Mes absences</h2>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matière</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Raison</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($absences as $absence)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $absence->date->format("d/m/Y") }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $absence->subject->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-sm font-semibold rounded-full {{ $absence->type === "justified" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800" }}">
                                    {{ $absence->type === "justified" ? "Justifiée" : "Non justifiée" }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $absence->reason ?? "Aucune raison spécifiée" }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
