<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
 <body class="min-h-screen bg-gray-200">



    <div class="flex items-center justify-center py-10">
        <div class="w-full max-w-lg">
            <div class="bg-white rounded-2xl shadow">
                <div class="flex items-start justify-between p-6 border-b">
                    <h2 class="text-2xl font-bold">Cadastre-se gratuitamente</h2>
                    <button type="button" aria-label="Fechar" onclick="history.go(-1)" class="ml-4 text-gray-500 hover:text-gray-700">
                        <!-- Ícone de fechar (X) -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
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

                <div class="p-6 pt-4">
                <form method="POST" action="{{ route('register.store') }}" class="text-left">
                         @csrf
                        <label for="name" class="block text-sm font-medium text-gray-700">Nome</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="mt-1 mb-4 w-full rounded-lg border border-gray-300 px-3 py-2" required />

                        <label for="email" class="block text-sm font-medium text-gray-700">Endereço de e-mail</label>
                        <input id="email" name="email" type="email" placeholder="name@example.com" value="{{ old('email') }}" class="mt-1 mb-4 w-full rounded-lg border border-gray-300 px-3 py-2" required />

                        <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                        <input id="password" name="password" type="password" placeholder="••••••••" class="mt-1 mb-4 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" />
                        <p>
                            <button type="submit" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg transition">Inscreva-se</button>
                        </p>
                        <small class="block mt-2 text-gray-500">Ao clicar em Inscrever-se, você concorda com os termos de uso.</small>


                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
