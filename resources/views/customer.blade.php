
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Loja de Hardware</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
  <!-- Navbar simples -->
  <header class="bg-gray-900 text-white">
    <nav class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="/" class="text-lg font-semibold">Hardware Store</a>
      <ul class="hidden md:flex items-center gap-6 text-sm">
        <li><a href="/" class="hover:text-emerald-400">Home</a></li>
        <li><a href="#" class="hover:text-emerald-400">Clientes</a></li>
        <li><a href="#" class="hover:text-emerald-400">Categorias</a></li>
        <li><a href="#" class="hover:text-emerald-400">Relatórios</a></li>
        <li><a href="#" class="hover:text-emerald-400">Login</a></li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="hover:text-emerald-400">Logout</button>
          </form>
        </li>
        <li><a href="#" class="hover:text-emerald-400">Cadastrar</a></li>
      </ul>
    </nav>
  </header>

  <!-- Corpo: apenas lista de itens para comprar -->
  <main class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Lista de produtos</h1>

    <ul class="divide-y divide-gray-200 bg-white rounded-xl shadow">
      <!-- Item 1 -->
      <li class="p-4 flex items-center justify-between">
        <div>
          <p class="font-semibold">GPU - GeForce RTX 4060</p>
          <p class="text-sm text-gray-600">Descrição: 8GB GDDR6</p>
        </div>
        <div class="flex items-center gap-4">
          <span class="font-bold text-emerald-700">R$ 1.899,90</span>
          <a class="px-3 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700"
             href="/orders/create?code=GPU-001&desc=GeForce%20RTX%204060&price=1899.90">
            Comprar
          </a>
        </div>
      </li>
      <!-- Item 2 -->
      <li class="p-4 flex items-center justify-between">
        <div>
          <p class="font-semibold">CPU - Ryzen 5 5600</p>
          <p class="text-sm text-gray-600">Descrição: 6C/12T</p>
        </div>
        <div class="flex items-center gap-4">
          <span class="font-bold text-emerald-700">R$ 899,00</span>
          <a class="px-3 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700"
             href="/orders/create?code=CPU-010&desc=Ryzen%205%205600&price=899.00">
            Comprar
          </a>
        </div>
      </li>
      <!-- Item 3 -->
      <li class="p-4 flex items-center justify-between">
        <div>
          <p class="font-semibold">SSD - NVMe 1TB</p>
          <p class="text-sm text-gray-600">Descrição: PCIe 3.0</p>
        </div>
        <div class="flex items-center gap-4">
          <span class="font-bold text-emerald-700">R$ 329,90</span>
          <a class="px-3 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700"
             href="/orders/create?code=SSD-100&desc=SSD%20NVMe%201TB&price=329.90">
            Comprar
          </a>
        </div>
      </li>
    </ul>
  </main>
</body>
