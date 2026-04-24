<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ARGON2ID | Registro Seguro</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    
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

<body class="flex items-center justify-center min-h-screen px-4">

<div class="w-full max-w-md relative">

    <div class="absolute -inset-1 bg-gradient-to-r from-cyan-500/30 to-green-400/20 blur-lg rounded-2xl"></div>

    <div class="relative bg-[#141432]/90 backdrop-blur-xl p-10 rounded-2xl neon-glow neon-border text-white">

        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-widest text-gradient">
                ARGON2ID
            </h1>
            <p class="text-gray-400 text-sm uppercase tracking-wider">
                Sistema de Autenticación Seguro
            </p>
        </div>

      
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

           
            <div>
                <label class="text-xs uppercase text-gray-400">Nombre</label>
                <input type="text" name="name" required
                    class="w-full mt-2 bg-transparent border neon-border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-cyan-400 transition">
            </div>
            
            <div>
                <label class="text-xs uppercase text-gray-400">Contraseña</label>
                <div class="relative mt-2">
                    <input type="password" name="password" id="password" required
                        oninput="checkStrength()"
                        class="w-full bg-transparent border neon-border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-cyan-400 transition">
                    
                    <button type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-3 text-gray-400 hover:text-cyan-400">
                        👁
                    </button>
                </div>
            </div>

           
            <div class="flex gap-2">
                <div class="h-1 flex-1 bg-gray-700 rounded" id="bar1"></div>
                <div class="h-1 flex-1 bg-gray-700 rounded" id="bar2"></div>
                <div class="h-1 flex-1 bg-gray-700 rounded" id="bar3"></div>
                <div class="h-1 flex-1 bg-gray-700 rounded" id="bar4"></div>
            </div>

           
            <button type="submit"
                class="btn-neon w-full py-3 rounded-xl font-bold uppercase tracking-widest mt-4">
                Crear Cuenta 
            </button>

        </form>

       
        <div class="text-center mt-6 text-xs text-green-400">
            
        </div>

    </div>
</div>

<script>
function togglePassword() {
    let input = document.getElementById("password");
    input.type = input.type === "password" ? "text" : "password";
}

function checkStrength() {
    let password = document.getElementById("password").value;
    let bars = ["bar1","bar2","bar3","bar4"];

    bars.forEach(id => document.getElementById(id).style.background = "#1f2937");

    if (password.length > 3)
        document.getElementById("bar1").style.background = "red";
    if (password.length > 6)
        document.getElementById("bar2").style.background = "orange";
    if (password.length > 9)
        document.getElementById("bar3").style.background = "yellow";
    if (password.length > 12)
        document.getElementById("bar4").style.background = "lime";
}
</script>

</body>
</html>