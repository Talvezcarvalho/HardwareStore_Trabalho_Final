<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Apresentação</title>
  <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen h-full text-center text-white flex bg-cover bg-center" style="background-image: url('/images/bg-main.png')">
  <div class="w-full max-w-2xl min-h-screen p-3 mx-auto flex flex-col">
    <header class="mb-10">
       <div class="flex flex-col md:flex-row items-center justify-between">
      <h3 class="text-xl font-semibold">Hardware</h3>
      <nav class="flex items-center gap-4 md:gap-6 mt-4 md:mt-0">
        <a aria-current="page" href="#" class="pb-1 font-bold text-white border-b-4 border-white">Home</a>
        <a href="#" class="pb-1 font-bold text-white/70 hover:text-white border-b-4 border-transparent hover:border-white/25 transition">Features</a>
        <a href="#" class="pb-1 font-bold text-white/70 hover:text-white border-b-4 border-transparent hover:border-white/25 transition">Contact</a>
        <a href="{{ route('login') }}" class="pb-1 font-bold text-white/70 hover:text-white border-b-4 border-transparent hover:border-white/25 transition">Login</a>
      </nav>
    </div>
    </header>
     <main class="flex-1 flex flex-col items-center justify-center">
    <div class="bg-slate-600/70 p-4 w-full max-w-md shadow-lg">
        <h1 class="text-center text-4xl md:text-5xl font-bold">Core Store</h1>
        <p class="mt-4 text-lg md:text-xl">Compre Hardware barato.</p>
    </div>
    <p class="mt-6">
      <a href="{{ route('login') }}" class="inline-block text-gray-800 bg-white font-bold border border-white px-6 py-3 rounded shadow hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-white/60">Saiba Mais</a>
    </p>
  </main>
  </div>
</body>
</html>
