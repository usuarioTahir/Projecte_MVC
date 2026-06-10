<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Els meus jugadors
            </h2>
            <a href="{{ route('jugadors.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Nou jugador
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($jugadors->isEmpty())
                <div class="bg-white p-6 rounded shadow text-center text-gray-500">
                    No tens cap jugador. <a href="{{ route('jugadors.create') }}" class="text-blue-600 underline">Afegeix-ne un!</a>
                </div>
            @else
                <div class="bg-white rounded shadow overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Nom</th>
                                <th class="px-4 py-3 text-left">Posició</th>
                                <th class="px-4 py-3 text-left">Edat</th>
                                <th class="px-4 py-3 text-left">Valoració</th>
                                <th class="px-4 py-3 text-left">Equip</th>
                                <th class="px-4 py-3 text-left">Accions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($jugadors as $jugador)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">{{ $jugador->nom }}</td>
                                <td class="px-4 py-3">{{ $jugador->posicio }}</td>
                                <td class="px-4 py-3">{{ $jugador->edat }}</td>
                                <td class="px-4 py-3">{{ $jugador->valoracio }}</td>
                                <td class="px-4 py-3">{{ $jugador->equip->nom }}</td>
                                <td class="px-4 py-3 flex gap-2">
                                    <a href="{{ route('jugadors.edit', $jugador) }}"
                                       class="bg-yellow-400 text-white px-3 py-1 rounded text-xs hover:bg-yellow-500">
                                        Editar
                                    </a>
                                    <form action="{{ route('jugadors.destroy', $jugador) }}" method="POST"
                                          onsubmit="return confirm('Segur que vols eliminar aquest jugador?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>