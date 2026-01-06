<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Registrar Venda</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">
  <main class="max-w-xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Registrar Venda</h1>

    @if(session('success'))
      <div class="mb-4 rounded bg-emerald-100 border border-emerald-300 p-3 text-sm text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    @if(!$product)
      <div class="rounded bg-yellow-100 border border-yellow-300 p-3 text-sm text-yellow-800 mb-4">
        Produto não encontrado. Volte e escolha um produto válido.
      </div>
      <p><a href="{{ route('home') }}" class="text-emerald-700 underline">Voltar</a></p>
    @else
    <form method="POST" action="{{ route('orders.store') }}" class="bg-white rounded-xl shadow p-6 space-y-4">
      @csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">

      <div>
        <label class="block text-sm font-medium">Produto</label>
        <input class="mt-1 w-full border rounded px-3 py-2 bg-gray-100"
               value="{{ $product->name }}" readonly>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium">Preço unitário (R$)</label>
          <input class="mt-1 w-full border rounded px-3 py-2 bg-gray-100"
                 value="{{ number_format($product->price, 2, ',', '.') }}" readonly>
        </div>
        <div>
          <label class="block text-sm font-medium">Quantidade</label>
          <input name="quantity" type="number" min="1" value="1"
                 class="mt-1 w-full border rounded px-3 py-2" required>
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium">Nome do cliente</label>
        <input name="customer_name" class="mt-1 w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium">E-mail do cliente</label>
        <input name="customer_email" type="email" class="mt-1 w-full border rounded px-3 py-2" required>
      </div>

      <div>
        <label class="block text-sm font-medium">Método de pagamento</label>
        <select name="payment_method" class="mt-1 w-full border rounded px-3 py-2" required>
          <option value="">Selecione</option>
          <option value="avista">À vista</option>
          <option value="2x">2x sem juros</option>
          <option value="3x">3x sem juros</option>
          <option value="6x">6x com juros</option>
        </select>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded">
          Confirmar venda
        </button>
        <a href="{{ route('store') }}" class="px-4 py-2 rounded border hover:bg-gray-100">
          Cancelar
        </a>
      </div>
    </form>
    @endif
  </main>
</body>
</html>
