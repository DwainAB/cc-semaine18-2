<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $gift->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-2xl mx-auto px-4">
        <div class="mb-4">
            <a href="{{ route('gifts.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Retour à la liste</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $gift->name }}</h1>

            <dl class="space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Prix</dt>
                    <dd class="text-lg text-gray-900">{{ number_format($gift->price, 2, ',', ' ') }} &euro;</dd>
                </div>

                @if($gift->url)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">URL</dt>
                        <dd class="text-gray-900">
                            <a href="{{ $gift->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">{{ $gift->url }}</a>
                        </dd>
                    </div>
                @endif

                @if($gift->details)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Détails</dt>
                        <dd class="text-gray-900">{{ $gift->details }}</dd>
                    </div>
                @endif
            </dl>

            <div class="mt-6 flex space-x-4">
                <a href="{{ route('gifts.edit', $gift) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Modifier</a>
                <form action="{{ route('gifts.destroy', $gift) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
