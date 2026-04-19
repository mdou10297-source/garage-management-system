<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Garage - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">
                <i class="fas fa-car mr-2"></i>Gestion Garage
            </h1>
            <div class="space-x-6">
                <a href="{{ route('vehicules.index') }}" class="hover:text-blue-200 transition duration-300">
                    <i class="fas fa-car mr-1"></i>Véhicules
                </a>
                <a href="{{ route('techniciens.index') }}" class="hover:text-blue-200 transition duration-300">
                    <i class="fas fa-tools mr-1"></i>Techniciens
                </a>
                <a href="{{ route('reparations.index') }}" class="hover:text-blue-200 transition duration-300">
                    <i class="fas fa-wrench mr-1"></i>Réparations
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="bg-gray-800 text-white p-4 mt-8">
        <div class="container mx-auto text-center">
            <p>&copy; {{ date('Y') }} Gestion Garage - Laravel v10</p>
        </div>
    </footer>
</body>
</html>