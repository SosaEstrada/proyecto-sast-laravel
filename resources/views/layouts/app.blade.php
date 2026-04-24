<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SecureApp</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>
</head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<body class="bg-gray-100">

<div class="flex h-screen">

    
    <aside class="w-64 bg-black text-white p-6 hidden md:block">
        <h2 class="text-2xl font-bold mb-8">SecureApp</h2>

        <ul class="space-y-4">
            <li>
                <a href="/dashboard" class="block hover:text-gray-300 transition">
                    Dashboard
                </a>
            </li>

            <li>
                <form method="POST" action="/logout">
                    @csrf
                    <button class="hover:text-red-400 transition">
                        Cerrar sesión
                    </button>
                </form>
            </li>
        </ul>
    </aside>

   
    <main class="flex-1 p-10 overflow-y-auto">
        @yield('content')
    </main>

</div>

</body>
</html>