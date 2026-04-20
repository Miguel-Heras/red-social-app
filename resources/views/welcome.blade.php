<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi Red Social</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="text-center max-w-2xl px-6">
        <h1 class="text-5xl font-extrabold text-blue-600 tracking-tight mb-4">
            DevConnect
        </h1>
        <p class="text-gray-600 text-lg mb-8">
            La red social diseñada para que estudiantes de ingeniería compartan sus proyectos de software, machine learning y conecten con la comunidad.
        </p>

        <div class="flex justify-center gap-4">
            @auth
                <a href="{{ url('/dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-semibold transition">
                    Ir a mi Feed
                </a>
            @else
                <a href="{{ route('login') }}" class="bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-8 py-3 rounded-full font-semibold transition">
                    Iniciar Sesión
                </a>
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-semibold transition">
                    Regístrate
                </a>
            @endauth
        </div>
    </div>
</body>
</html>