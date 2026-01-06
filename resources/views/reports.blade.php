<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatórios</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
   <header class="bg-gray-900 text-white shadow">
  <nav class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="{{ route('store') }}" class="text-lg font-semibold">Hardware Store</a>
    <div class="hidden md:flex items-center space-x-6 text-sm">
      <a href="{{ route('store') }}" class="hover:text-emerald-400">Home</a>
      <a href="{{ route('products.create') }}" class="hover:text-emerald-400">Cadastrar Produto</a>
      <a href="{{ route('reports.index') }}" class="hover:text-emerald-400">Relatórios</a>
      <a href="{{ route('login') }}" class="hover:text-emerald-400">Login</a>
      <a href="{{ route('register') }}" class="hover:text-emerald-400">Cadastrar</a>
    </div>
    <button id="menuToggle" class="md:hidden p-2 rounded border border-gray-700 hover:bg-gray-800">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
  </nav>

</header>
<main class="max-w-5xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6">Relatórios</h1>

  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    <button data-report="sales" class="report-btn bg-white hover:bg-gray-50 border rounded p-4 text-left shadow">
      <h2 class="font-semibold">Vendas por Data</h2>
      <p class="text-sm text-gray-600">Total de vendas e receita por dia</p>
    </button>
    <button data-report="topProducts" class="report-btn bg-white hover:bg-gray-50 border rounded p-4 text-left shadow">
      <h2 class="font-semibold">Produtos Mais Vendidos</h2>
      <p class="text-sm text-gray-600">Top 10 produtos por quantidade</p>
    </button>
    <button data-report="byCustomer" class="report-btn bg-white hover:bg-gray-50 border rounded p-4 text-left shadow">
      <h2 class="font-semibold">Vendas por Cliente</h2>
      <p class="text-sm text-gray-600">Clientes e total gasto</p>
    </button>
    <button data-report="byPayment" class="report-btn bg-white hover:bg-gray-50 border rounded p-4 text-left shadow">
      <h2 class="font-semibold">Vendas por Método de Pagamento</h2>
      <p class="text-sm text-gray-600">Receita por condição</p>
    </button>
    <button data-report="revenueCategory" class="report-btn bg-white hover:bg-gray-50 border rounded p-4 text-left shadow">
      <h2 class="font-semibold">Receita por Categoria</h2>
      <p class="text-sm text-gray-600">Total vendido por categoria</p>
    </button>
  </div>

  <div id="reportResult" class="hidden">
    <h2 class="text-xl font-semibold mb-4" id="reportTitle"></h2>
    <div id="reportContent" class="bg-white rounded shadow overflow-auto"></div>
  </div>
</main>

<script>
document.querySelectorAll('.report-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const report = btn.dataset.report;
    const url = `/reports/${report === 'sales' ? 'sales' :
                           report === 'topProducts' ? 'top-products' :
                           report === 'byCustomer' ? 'by-customer' :
                           report === 'byPayment' ? 'by-payment' : 'revenue-category'}`;

    const title = btn.querySelector('h2').textContent;
    document.getElementById('reportTitle').textContent = title;
    document.getElementById('reportResult').classList.remove('hidden');
    document.getElementById('reportContent').innerHTML = '<p class="p-4 text-gray-600">Carregando...</p>';

    try {
      const res = await fetch(url);
      const data = await res.json();

      if (!data || data.length === 0) {
        document.getElementById('reportContent').innerHTML = '<p class="p-4 text-gray-600">Sem dados</p>';
        return;
      }

      let html = '<table class="w-full text-sm"><thead class="bg-gray-100"><tr>';
      const keys = Object.keys(data[0]);
      keys.forEach(k => html += `<th class="p-2 text-left border-b">${k}</th>`);
      html += '</tr></thead><tbody>';
      data.forEach(row => {
        html += '<tr class="border-b">';
        keys.forEach(k => html += `<td class="p-2">${row[k] ?? '—'}</td>`);
        html += '</tr>';
      });
      html += '</tbody></table>';
      document.getElementById('reportContent').innerHTML = html;
    } catch (err) {
      document.getElementById('reportContent').innerHTML = '<p class="p-4 text-red-600">Erro ao carregar</p>';
    }
  });
});
</script>
</body>
</html>
