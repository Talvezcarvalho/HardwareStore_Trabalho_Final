<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Loja de Hardware</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">
<!-- Navbar -->
<header class="bg-gray-900 text-white shadow">
  <nav class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="{{ route('store') }}" class="text-lg font-semibold">Hardware Store</a>
    <div class="hidden md:flex items-center space-x-6 text-sm">
      <a href="{{ route('store') }}" class="hover:text-emerald-400">Home</a>
      <a href="{{ route('products.create') }}" class="hover:text-emerald-400">Cadastrar Produto</a>
      <a href="{{ route('categories.create') }}" class="hover:text-emerald-400">Cadastrar Categoria</a>
      <a href="{{ route('products.index') }}" class="block text-white/90 hover:text-white">Listar Produtos</a>
      <a href="{{ route('reports.index') }}" class="hover:text-emerald-400">Relatórios</a>
      <a href="{{ route('login') }}" class="hover:text-emerald-400">Login</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="hover:text-emerald-400">Logout</button>
      </form>
      <a href="{{ route('register') }}" class="hover:text-emerald-400">Cadastrar</a>
    </div>
    <button id="menuToggle" class="md:hidden p-2 rounded border border-gray-700 hover:bg-gray-800">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
  </nav>
</header>

<main class="flex-1 max-w-7xl mx-auto px-4 py-8 w-full">
  @if(session('success'))
    <div class="mb-6 bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm p-3 rounded">
      {{ session('success') }}
    </div>
  @endif

  <h1 class="text-3xl font-bold mb-6">Nossos Produtos</h1>

  @if(empty($products) || $products->isEmpty())
    <div class="text-center py-12">
      <p class="text-gray-600 mb-4">Nenhum produto cadastrado.</p>
      <a href="{{ route('products.create') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded font-medium">
        Cadastrar primeiro produto
      </a>
    </div>
  @else
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach($products as $p)
      <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
        <img src="{{ $p->image_url ?? 'https://via.placeholder.com/300x200.png?text=Produto' }}"
             alt="{{ $p->name }}"
             class="w-full h-48 object-cover">
        <div class="p-4">
          <h2 class="font-semibold text-lg mb-1">{{ $p->name }}</h2>
          <p class="text-xs text-gray-500 mb-2">Código: {{ $p->code }}</p>
          <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $p->description }}</p>
          <div class="flex items-center justify-between">
            <span class="text-xl font-bold text-emerald-700">R$ {{ number_format($p->price, 2, ',', '.') }}</span>
            <a href="{{ route('orders.create',['product' => $p->id]) }}"
               class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm px-4 py-2 rounded font-medium">
              Comprar
            </a>

          </div>

        </div>
      </div>
    @endforeach
  </div>
  @endif
</main>

<!-- Footer -->
<footer class="bg-gray-100 border-t mt-auto">
  <div class="max-w-7xl mx-auto px-4 py-6 text-sm text-gray-600 text-center">
    <p>&copy; 2017–{{ date('Y') }} Hardware Store Inc. · <a href="#" class="hover:underline">Privacidade</a> · <a href="#" class="hover:underline">Termos</a></p>
  </div>
</footer>

</body>
</html>
