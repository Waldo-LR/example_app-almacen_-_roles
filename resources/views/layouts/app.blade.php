<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Almacén</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
{{-- Un solo elemento dentro de <body>: las páginas Livewire usan @extends
     y Livewire exige un único elemento raíz. --}}
<div>
    @auth
        <nav class="bg-white shadow">
            <div class="container mx-auto max-w-7xl px-6 py-3 flex items-center justify-between">
                <div class="space-x-4">
                    <a href="{{ route('productos.index') }}" class="font-medium hover:underline">Productos</a>
                    <a href="{{ route('movimientos.registrar') }}" class="font-medium hover:underline">Movimientos</a>
                </div>
                <div class="flex items-center gap-3">
                    {{-- Sesión 07, paso 5: quién está dentro y botón Salir --}}
                    <span>{{ auth()->user()->name }} <span class="text-sm text-gray-500">({{ auth()->user()->rol }})</span></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded bg-gray-200 px-3 py-1 hover:bg-gray-300">Salir</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <div class="container mx-auto py-10 px-6 rounded-2xl bg-gradient-to-b from-gray-300 to-gray-500 shadow-lg max-w-7xl mt-7">
        @yield('contenido')
    </div>
</div>
</body>
</html>
