<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-center flex items-center justify-center">

        <main class="w-full max-w-sm bg-blue-50 rounded shadow p-6">
            <form class="text-left" method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="flex flex-col items-center">
                    <h1 class="text-xl font-semibold mb-6">Inscreva-se</h1>
                </div>

                @if ($errors->any())
                <div class="mb-4 rounded bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                    <ul class="list-disc ml-4">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                <label for="email" class="block text-sm font-medium text-gray-700">Endereço de e-mail</label>
                <input id="email" name="email" type="email" placeholder="name@example.com" class="mt-1 mb-4 w-full rounded border border-gray-300 px-3 py-2 text-gray-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />

                <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                <input id="password" name="password" type="password" placeholder="••••••••" class="mt-1 mb-4 w-full rounded border border-gray-300 px-3 py-2 text-gray-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />

                <label class="inline-flex items-center mb-4 select-none">
                    <input type="checkbox" class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" />
                    <span class="ml-2 text-sm text-gray-700">Lembre de mim</span>
                </label>

                <div class="space-y-3">
                    <button type="submit" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded transition">Acessar</button>
                    <a href="{{ route('store') }}" class="block w-full text-center bg-emerald-100 hover:bg-emerald-200 text-emerald-800 font-semibold px-4 py-2 rounded transition">Continuar sem cadastro</a>
                </div>

                <div class="mt-6 text-center space-y-2">
                    <p><a href="{{ route('register') }}" class="text-emerald-700 hover:text-emerald-800 underline">Ainda não sou cadastrado</a></p>
                    <p><a href="index.html" class="text-emerald-700 hover:text-emerald-800 underline">Voltar</a></p>
                    <p class="text-xs text-gray-500">&copy; 2017–2021</p>
                </div>
            </form>
        </main>

    </body>
</html>
