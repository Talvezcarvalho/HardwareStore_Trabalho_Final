<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerenciar Produtos</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
<main class="max-w-7xl mx-auto px-4 py-8">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Gerenciar Produtos</h1>
    <div class="flex gap-3">
      <a href="{{ route('store') }}" class="px-4 py-2 rounded border hover:bg-gray-100">← Voltar</a>
      <a href="{{ route('products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-medium">
        Novo Produto
      </a>
    </div>
  </div>

  @if(session('success'))
    <div class="mb-4 bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm p-3 rounded">
      {{ session('success') }}
    </div>
  @endif

  @if($products->isEmpty())
    <p class="text-gray-600">Nenhum produto cadastrado.</p>
  @else
  <div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-gray-100">
        <tr class="text-left">
          <th class="p-3 border-b">Imagem</th>
          <th class="p-3 border-b">Código</th>
          <th class="p-3 border-b">Nome</th>
          <th class="p-3 border-b">Categoria</th>
          <th class="p-3 border-b">Preço</th>
          <th class="p-3 border-b text-center">Ações</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
        <tr class="border-b hover:bg-gray-50">
          <td class="p-3">
            <img src="{{ $p->image_url ?? 'https://via.placeholder.com/60x60.png?text=Img' }}"
                 alt="{{ $p->name }}"
                 class="w-12 h-12 object-cover rounded">
          </td>
          <td class="p-3 text-gray-600">{{ $p->code }}</td>
          <td class="p-3 font-medium">{{ $p->name }}</td>
          <td class="p-3 text-gray-600">{{ $p->category?->name ?? '—' }}</td>
          <td class="p-3 font-semibold text-emerald-700">R$ {{ number_format($p->price, 2, ',', '.') }}</td>
          <td class="p-3">
            <div class="flex items-center justify-center gap-2">
              <a href="{{ route('products.edit', $p) }}"
                 class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded font-medium">
                Editar
              </a>
              <button onclick="confirmDelete({{ $p->id }})"
                      class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded font-medium">
                Excluir
              </button>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $products->links() }}
  </div>
  @endif
</main>

<!-- Modal de confirmação de exclusão -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg shadow-xl p-6 max-w-sm w-full mx-4">
    <h3 class="text-lg font-semibold mb-2">Confirmar exclusão</h3>
    <p class="text-gray-600 mb-4">Tem certeza que deseja excluir este produto?</p>
    <div class="flex gap-3">
      <form id="deleteForm" method="POST" class="flex-1">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded">
          Excluir
        </button>
      </form>
      <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 rounded border hover:bg-gray-100">
        Cancelar
      </button>
    </div>
  </div>
</div>

<script>
function confirmDelete(id) {
  document.getElementById('deleteForm').action = `/products/${id}`;
  document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
  document.getElementById('deleteModal').classList.add('hidden');
}
</script>
</body>
</html>
