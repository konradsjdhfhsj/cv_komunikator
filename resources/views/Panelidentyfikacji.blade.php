<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Identyfikacyjny</title>
    @vite('resources/js/panel.js')
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-900 to-gray-800 min-h-screen flex items-center justify-center text-white">

    <div class="bg-gray-900/70 backdrop-blur-lg shadow-2xl rounded-2xl p-8 w-full max-w-md border border-gray-700">

        <h1 class="text-3xl font-bold text-center mb-6">Komunikator</h1>
        <p class="text-center text-gray-400 mb-8">Panel identyfikacji użytkownika</p>

      {{-- przyciski --}}
<div class="flex justify-center gap-4 mb-6">
    <button type="button" onclick="panel('rejestracja')" 
        class="px-4 py-2 bg-blue-600 hover:bg-blue-500 rounded-lg transition">
        Rejestracja
    </button>

    <button type="button" onclick="panel('logowanie')"
        class="px-4 py-2 bg-green-600 hover:bg-green-500 rounded-lg transition">
        Logowanie
    </button>
</div>


        {{-- Rejestracja --}}
        <form id="rejestracja" action="/rejestracja" method="post" class="hidden space-y-4">
            @csrf
            <input type="text" name="imie" placeholder="Imię"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <input type="text" name="nazwisko" placeholder="Nazwisko"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <input type="number" name="wiek" placeholder="Wiek" min="18"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <input type="email" name="email" placeholder="Email"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <input type="password" name="password" placeholder="Hasło"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-500 py-3 rounded-lg font-semibold transition">
                Zarejestruj się
            </button>
        </form>

        {{-- Logowanie --}}
        <form id="logowanie" action="/logowanie" method="post" class="hidden space-y-4">
           @csrf
            <input type="email" name="email" placeholder="Email"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">

            <input type="password" name="password" placeholder="Hasło"
                class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-500 py-3 rounded-lg font-semibold transition">
                Zaloguj się
            </button>
        </form>
    </div>
</body>
</html>