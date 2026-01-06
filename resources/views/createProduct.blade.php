<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Produto</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">
<main class="max-w-xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6">Cadastrar Produto</h1>

  @if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded">
      <ul class="list-disc ml-4">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('products.store') }}" class="space-y-4 bg-white p-6 rounded shadow">
    @csrf
    <div>
      <label class="block text-sm font-medium">Código</label>
      <input name="code" value="{{ old('code') }}" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Nome</label>
      <input name="name" value="{{ old('name') }}" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">Descrição</label>
      <textarea name="description" rows="3" class="mt-1 w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
    </div>
    <div>
      <label class="block text-sm font-medium">Preço (R$)</label>
      <input name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" class="mt-1 w-full border rounded px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium">URL da Imagem (opcional)</label>
      <input name="image_url" type="url" value="{{ old('image_url') }}" class="mt-1 w-full border rounded px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium">Categoria (opcional)</label>
      <select name="category_id" class="mt-1 w-full border rounded px-3 py-2">
        <option value="">Sem categoria</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="flex gap-3 pt-2">
      <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded">Salvar</button>
      <a href="{{ route('products.index') }}" class="px-4 py-2 rounded border hover:bg-gray-100">Cancelar</a>
    </div>
  </form>
</main>
</body>
</html>
