<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">
        <h2 class="text-3xl font-bold mb-6 text-center text-black">Lista de Reservas</h2>

        @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded-md mb-4 text-center">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-500 text-white p-3 rounded-md mb-4 text-center">
            {{ session('error') }}
        </div>
        @endif

        {{-- Tabla para escritorio (md en adelante) --}}
        <div class="overflow-x-auto hidden md:block">
            <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">Mascota</th>
                        <th class="px-4 py-3 text-left">Raza</th>
                        <th class="px-4 py-3 text-left">Desde</th>
                        <th class="px-4 py-3 text-left">Hasta</th>
                        <th class="px-4 py-3 text-left">Estado</th>
                        <th class="px-4 py-3 text-left">Pago</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $reserva)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-4 py-2">
                            @if ($reserva->mascotas && $reserva->mascotas->count())
                            {{ $reserva->mascotas->pluck('nombre')->join(', ') }}
                            @else
                            {{ $reserva->nombre_animal ?? '—' }}
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            @if ($reserva->mascotas && $reserva->mascotas->count())
                            {{ $reserva->mascotas->pluck('raza')->filter()->join(', ') ?: '—' }}
                            @else
                            {{ $reserva->raza_animal ?? '—' }}
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">
                            <span class="
                                px-2 py-1 rounded-full text-sm font-semibold
                                @if($reserva->estado === 'pendiente') bg-yellow-100 text-yellow-800
                                @elseif($reserva->estado === 'confirmada') bg-green-100 text-green-800
                                @elseif($reserva->estado === 'cancelada') bg-red-100 text-red-800
                                @elseif($reserva->estado === 'pagado') bg-purple-200 text-purple-800
                                @endif
                            ">
                                {{ ucfirst($reserva->estado) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            @if($reserva->estado === 'confirmada')
                            <div class="flex flex-col gap-2">
                                <form method="POST" action="{{ route('reservas.metodo_pago.update', $reserva) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="metodo_pago"
                                        onchange="this.form.submit()"
                                        class="w-40 px-4 py-1 border border-gray-300 rounded"
                                        @if($reserva->metodo_pago !== 'Efectivo') disabled @endif>
                                        @foreach(['Efectivo'] as $metodo)
                                        <option value="{{ $metodo }}" {{ $reserva->metodo_pago === $metodo ? 'selected' : '' }}>
                                            {{ $metodo }}
                                        </option>
                                        @endforeach
                                    </select>
                                </form>

                                @if($reserva->metodo_pago === 'Tarjeta')
                                <form method="POST" action="{{ route('reservas.checkout', $reserva) }}">
                                    @csrf
                                    
                                </form>
                                @endif
                            </div>
                            @else
                            <span class="text-gray-400 text-sm italic">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">No hay reservas registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Vista móvil con tarjetas (hasta md) --}}
        <div class="space-y-4 md:hidden">
            @forelse($reservas as $reserva)
            <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
                <div class="font-bold text-lg mb-2">
                    @if ($reserva->mascotas && $reserva->mascotas->count())
                    {{ $reserva->mascotas->pluck('nombre')->join(', ') }}
                    @else
                    {{ $reserva->nombre_animal ?? '—' }}
                    @endif
                </div>

                <div class="text-sm text-gray-700 mb-1">
                    <strong>Raza:</strong>
                    @if ($reserva->mascotas && $reserva->mascotas->count())
                    {{ $reserva->mascotas->pluck('raza')->filter()->join(', ') ?: '—' }}
                    @else
                    {{ $reserva->raza_animal ?? '—' }}
                    @endif
                </div>

                <div class="text-sm text-gray-700 mb-1">
                    <strong>Desde:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }}
                </div>
                <div class="text-sm text-gray-700 mb-1">
                    <strong>Hasta:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y') }}
                </div>

                <div class="text-sm mb-2">
                    <strong>Estado:</strong>
                    <span class="px-2 py-1 rounded-full text-sm font-semibold
                        @if($reserva->estado === 'pendiente') bg-yellow-100 text-yellow-800
                        @elseif($reserva->estado === 'confirmada') bg-green-100 text-green-800
                        @elseif($reserva->estado === 'cancelada') bg-red-100 text-red-800
                        @elseif($reserva->estado === 'pagado') bg-purple-200 text-purple-800
                        @endif
                    ">
                        {{ ucfirst($reserva->estado) }}
                    </span>
                </div>

                <div>
                    @if($reserva->estado === 'confirmada')
                    <div class="flex flex-col gap-2">
                        <form method="POST" action="{{ route('reservas.metodo_pago.update', $reserva) }}">
                            @csrf
                            @method('PUT')
                            <select name="metodo_pago"
                                onchange="this.form.submit()"
                                class="w-full px-4 py-1 border border-gray-300 rounded"
                                @if($reserva->metodo_pago !== 'Efectivo') disabled @endif>
                                @foreach(['Efectivo'] as $metodo)
                                <option value="{{ $metodo }}" {{ $reserva->metodo_pago === $metodo ? 'selected' : '' }}>
                                    {{ $metodo }}
                                </option>
                                @endforeach
                            </select>
                        </form>

                        @if($reserva->metodo_pago === 'Tarjeta')
                        <form method="POST" action="{{ route('reservas.checkout', $reserva) }}">
                            @csrf
                            
                        </form>
                        @endif
                    </div>
                    @else
                    <span class="text-gray-400 text-sm italic">No disponible</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center text-gray-500 py-6">No hay reservas registradas.</div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $reservas->appends(request()->query())->links() }}
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('reservas.create') }}"
                class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                + Nueva Reserva
            </a>
        </div>
    </div>
</x-app-layout>
