@extends('layouts.app')

@section('content')

<style>
    body {
        background: radial-gradient(circle at top left, #0f0c29, #302b63, #24243e);
    }

    .card-tech {
        background: rgba(20, 20, 40, 0.85);
        border: 1px solid rgba(0,255,255,0.2);
        box-shadow: 0 0 25px rgba(0,255,255,0.15);
        transition: 0.3s ease;
    }

    .card-tech:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 35px rgba(0,255,255,0.4);
    }

    .title-gradient {
        background: linear-gradient(90deg,#00f5ff,#00ff88);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .table-tech thead {
        background: rgba(0,255,255,0.08);
    }

    .table-tech tbody tr:hover {
        background: rgba(0,255,255,0.08);
    }
</style>

<div class="mb-8">
    <h1 class="text-4xl font-bold title-gradient">
        Dashboard
    </h1>
    <p class="text-gray-400 mt-2">
        Bienvenido, 
        <span class="text-cyan-400 font-semibold">
            {{ auth()->user()->name }}
        </span>
    </p>
</div>


<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

    <div class="card-tech p-6 rounded-xl">
        <p class="text-gray-400 text-sm">Usuarios Totales</p>
        <h2 class="text-4xl font-bold text-cyan-400 mt-2">
            {{ $totalUsers }}
        </h2>
    </div>

    <div class="card-tech p-6 rounded-xl">
        <p class="text-gray-400 text-sm">Sesión activa</p>
        <h2 class="text-4xl font-bold text-green-400 mt-2">
            1
        </h2>
    </div>

    <div class="card-tech p-6 rounded-xl">
        <p class="text-gray-400 text-sm">Registros hoy</p>
        <h2 class="text-4xl font-bold text-purple-400 mt-2">
            {{ $todayUsers }}
        </h2>
    </div>

</div>


<div class="card-tech p-6 rounded-xl">

    <h3 class="text-white text-xl font-semibold mb-6">
        Últimos usuarios registrados
    </h3>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-300 table-tech">
            <thead class="text-xs uppercase border-b border-gray-700">
                <tr>
                    <th class="py-3">ID</th>
                    <th class="py-3">Nombre</th>
                    <th class="py-3">Fecha registro</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestUsers as $user)
                <tr class="border-b border-gray-800 transition duration-300">
                    <td class="py-3">{{ $user->id }}</td>
                    <td class="py-3 text-cyan-400 font-semibold">
                        {{ $user->name }}
                    </td>
                    <td class="py-3">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="py-4 text-center text-gray-500">
                        No hay usuarios registrados
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection