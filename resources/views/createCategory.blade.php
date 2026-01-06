<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Nova Categoria</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
<main class="max-w-xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6">Nova Categoria</h1>

  @if($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded">
      <ul class="list-disc ml-4">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('categories.store') }}" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    <div>
      <label class="block text-sm font-medium">Nome da Categoria</label>
      <input name="name" value="{{ old('name') }}" placeholder="Ex: Placas de Vídeo"
             class="mt-1 w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
      <p class="text-xs text-gray-500 mt-1">O slug será gerado automaticamente</p>
    </div>
    <div class="flex gap-3 pt-2">
      <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded">
        Salvar
      </button>
      <a href="{{ route('store') }}" class="px-4 py-2 rounded border hover:bg-gray-100">
        Cancelar
      </a>
    </div>
  </form>
</main>
</body>
</html>
