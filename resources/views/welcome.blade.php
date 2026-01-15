<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des cadeaux</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Liste des cadeaux</h1>

        <div class="mb-4">
            <a href="{{ route('gifts.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Ajouter un cadeau
            </a>
        </div>

        @if($gifts->isEmpty())
            <p class="text-gray-500">Aucun cadeau pour le moment.</p>
        @else
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($gifts as $gift)
                            <tr>
                                <td class="px-6 py-4 text-gray-900">{{ $gift->name }}</td>
                                <td class="px-6 py-4 text-gray-900">{{ number_format($gift->price, 2, ',', ' ') }} &euro;</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('gifts.show', $gift) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                                    <a href="{{ route('gifts.edit', $gift) }}" class="text-yellow-600 hover:text-yellow-800">Modifier</a>
                                    <form action="{{ route('gifts.destroy', $gift) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</body>
</html>
