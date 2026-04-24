<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SecureApp - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at center, #0f0c29, #302b63, #24243e);
        }
        .neon-glow {
            box-shadow: 0 0 40px rgba(0,245,255,0.15);
        }
        .neon-border {
            border: 1px solid rgba(0,245,255,0.3);
        }
        .text-gradient {
            background: linear-gradient(90deg,#00f5ff,#00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-neon {
            background: linear-gradient(90deg,#00f5ff,#00ff88);
            color: black;
            transition: 0.3s ease;
        }
        .btn-neon:hover {
            box-shadow: 0 0 25px rgba(0,255,255,0.6);
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

<div class="w-full max-w-md relative">
    <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500/30 to-green-400/20 blur-lg rounded-2xl"></div>

    <div id="authCard" class="relative bg-[#141432]/90 backdrop-blur-xl border neon-border shadow-2xl rounded-2xl p-10 neon-glow transition-all duration-700 ease-out text-white">

        <h1 class="text-3xl font-black text-center mb-2 tracking-widest text-gradient uppercase">
            SecureApp
        </h1>

        <p class="text-gray-400 text-center mb-8 uppercase text-sm tracking-wider">
            Acceso seguro al sistema
        </p>

        <form method="POST" action="/login">
            @csrf

            <div class="mb-5">
                <label class="block text-xs uppercase text-gray-400 mb-2">
                    Usuario
                </label>
                <input 
                    type="text"
                    name="name"
                    required
                    class="w-full bg-transparent border neon-border text-white p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition"
                    placeholder="Ingresa tu usuario"
                >
            </div>

            <div class="mb-6">
                <label class="block text-xs uppercase text-gray-400 mb-2">
                    Contraseña
                </label>
                <input 
                    type="password"
                    name="password"
                    required
                    class="w-full bg-transparent border neon-border text-white p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-cyan-400 transition"
                    placeholder="••••••••"
                >
            </div>

            <button 
                type="submit"
                class="btn-neon w-full py-3 rounded-lg font-bold uppercase tracking-widest transition duration-300"
            >
                Iniciar sesión →
            </button>

        </form>

        <p class="text-center text-gray-500 text-sm mt-6">
            ¿No tienes cuenta?
            <a href="/register" class="text-white font-semibold hover:underline">
                Regístrate
            </a>
        </p>

    </div>
</div>

</body>
</html>