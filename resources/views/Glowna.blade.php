<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Komunikator-cv</title>

    @vite('resources/js/glowna.js')

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-lime-100 to-purple-100 min-h-screen">

<div class="w-full text-center pt-6">

    {{-- profil --}}
    <input type="button"class="bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 border-b-4 border-blue-700 hover:border-blue-500 rounded"value="Profil"onclick="Sekcje('profil')">

    {{-- posty --}}
    <input type="button"class="bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 border-b-4 border-blue-700 hover:border-blue-500 rounded"value="Posty"onclick="Sekcje('posty')">

    {{-- chat --}}
    <input type="button"class="bg-blue-500 hover:bg-blue-400 text-white font-bold py-2 px-4 border-b-4 border-blue-700 hover:border-blue-500 rounded"value="Chat"onclick="Sekcje('chat')">

    {{-- Wylogowaine --}}
    <form action="/glowna/wylog" method="post" class="flex justify-center mt-5">
    @csrf
    <button type="submit"class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200">Wyloguj</button>
    </form>

</div>
{{-- PROFIL --}}
<section id="profil" style="display:none;" class="mt-10 text-center">
   <div class="min-h-screen bg-gray-100 flex items-center justify-center">
    <form action="/glowna/akt" method="POST"  enctype="multipart/form-data" class="bg-white shadow-xl rounded-3xl p-10 w-full max-w-md space-y-6">
        @csrf   
        <div class="flex flex-col items-center gap-4">
        <img src="{{ asset('storage/' . ($profil?->avatar ?? 'dus.png')) }}" alt="Avatar" class="w-32 h-32 rounded-full border-4 border-black object-cover shadow-md">

            <label class="cursor-pointer bg-black text-white px-4 py-2 rounded-xl hover:bg-gray-800 transition">Zmień zdjęcie
                <input type="file" name="avatar" class="hidden">
            </label>

        </div>

        <div class="space-y-4">

            <div>
                <label class="block text-sm font-semibold mb-1">Imię</label>
                <input type="text" name="imie" value="{{ $profil?->imie }}" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nazwisko</label>
                <input type="text" name="nazwisko" value="{{$profil?->nazwisko}}" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{$profil?->email}}"class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-black">
            </div>

        </div>

        <button type="submit"class="w-full bg-black text-white py-3 rounded-xl font-semibold hover:bg-gray-800 transition">Zapisz zmiany</button>

    </form>
</div>
</section>


{{-- POSTY->dodawanie postuw --}}
<section id="posty" style="display:block;" class="mt-10">

    <div class="w-full flex justify-center">

        <form class="w-full max-w-sm bg-gray-800 p-6 rounded-xl shadow-lg"
              action="/glowna/post"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <h1 class="text-white text-5xl font-bold tracking-tight mb-8 text-center">
                Dodaj Post
            </h1>

            <div class="md:flex md:items-center mb-6">
                <div class="md:w-1/3">
                    <label class="block text-gray-300 font-bold md:text-right mb-1 md:mb-0 pr-4">
                        Tytuł posta:
                    </label>
                </div>

                <div class="md:w-2/3">
                    <input 
                        class="bg-gray-700 border-2 border-gray-600 rounded w-full py-2 px-4 text-white focus:outline-none focus:bg-gray-600 focus:border-purple-500"
                        type="text"
                        placeholder="Tytuł posta"
                        name="tytul" required>
                </div>
            </div>

            <div class="md:flex md:items-center mb-6">
                <div class="md:w-1/3">
                    <label class="block text-gray-300 font-bold md:text-right mb-1 md:mb-0 pr-4">
                        Treść posta
                    </label>
                </div>

                <div class="md:w-2/3">
                    <input 
                        class="bg-gray-700 border-2 border-gray-600 rounded w-full py-2 px-4 text-white focus:outline-none focus:bg-gray-600 focus:border-purple-500"
                        type="text"
                        placeholder="Napisz treść postu"
                        name="tresc" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-300 font-bold mb-2">
                    Dodaj zdjęcie
                </label>

                <input 
                    class="cursor-pointer block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-white hover:file:bg-gray-600"
                    type="file"
                    name="zdjecie">
            </div>

            <div class="mt-4 text-center">
                <button 
                    class="shadow bg-purple-600 hover:bg-purple-500 text-white font-bold py-2 px-4 rounded"
                    type="submit">
                    Prześlij post
                </button>
            </div>

        </form>

    </div>

    {{-- POSTY --}}
<div class="mt-10 text-center">

    @foreach($posty as $post)

        <div class="bg-white p-6 rounded-2xl shadow-md w-full max-w-md mx-auto mb-6 flex flex-col items-center">

            <h1 class="font-bold text-2xl text-gray-900 mb-2 w-full text-left">
                {{$post->tytul}}
            </h1>

            <div class="flex items-center gap-3 mb-4 w-full justify-start">

        <img src="{{asset('storage/' . $post->tworca->avatar) ?? asset('dus.png') }}" alt="Avatar"
                     class="w-12 h-12 rounded-full border border-black object-cover"
                     alt="Avatar">

                <h2 class="font-semibold text-gray-700 text-lg">
                    {{$post->autor}}
                </h2>

            </div>

            <p class="text-gray-600 text-left w-full mb-4 leading-relaxed">
                {{$post->tresc}}
            </p>

            @if($post->zdjecie)
                <div class="w-full mb-4">
                    <img src="{{ asset('storage/' . $post->zdjecie) }}"
                         class="w-full h-auto object-contain rounded-lg max-h-96"
                         alt="Post image">
                </div>
            @endif

            <h6 class="text-xs text-gray-400 w-full text-right mt-auto">
                {{$post->data}}
            </h6>
            @if(auth()->check() && auth()->id() === $post->tworca->id)
            <form action="/usun/{{ $post->id }}" method="POST" class="flex justify-center mt-5" onsubmit="return confirm('Czy na pewno chcesz usunąć ten post?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200">
                    Usuń Post
                </button>
            </form>
        @endif
        </div>

    @endforeach

</div>
</section>

{{-- CHAT --}}

{{-- osoby --}}
<section id="chat" class="mt-10 text-center" style="display: none">
    <h1 class="mb-4 text-4xl font-bold tracking-tight md:text-5xl lg:text-6xl">
        Osoby, do których możesz napisać:</h1>
        <div class="flex justify-center gap-2 mb-6 feel-wrap">
        @foreach($osoby as $lista)
            <form action="/chat" method="post" class="inline">
                @csrf
                <input type="hidden" name="adresat" value="{{ $lista->email }}">
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">{{ $lista->email }}</button>
            </form>
        @endforeach
    </div>
{{-- wiadomosci --}}

    @isset($adresat)
        <div class="max-w-xl mx-auto border rounded p-4 bg-gray-50 text-left">
            <h3 class="font-bold border-b pb-2 mb-4">Rozmowa z: {{ $adresat }}</h3>
            
            <div class="chat-box h-64 overflow-y-auto mb-4 p-2 bg-white border rounded">
                    @foreach($wiadomosci as $chat)
                        <div class="mb-2 p-2 rounded max-w-[80%]">
                            <small class="block text-xs text-gray-500">
                                <img src="{{ asset('storage/' . ($chat?->avatar ?? 'dus.png')) }}" alt="Avatar" class="w-32 h-32 rounded-full border-4 border-black object-cover shadow-md">
                                {{ $chat->nadawca == Auth::user()->email ? 'Ty' : $chat->nadawca }}
                            </small>
                            <p class="m-0">{{ $chat->wiadomosc }}</p>
                        </div>
                    @endforeach
            </div>

           <form action="/wyslij" method="POST" class="flex gap-2">
            @csrf
            <input type="hidden" name="adresat" value="{{ $adresat->name ?? $adresat }}">
            {{-- <input type="hidden" name="id_adresat" value="{{ $adresat->id }}">--}}
            <input type="text" name="tresc" placeholder="Wpisz wiadomość..." required class="flex-1 px-3 py-2 border rounded">
            <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Wyślij</button>
        </form>

        </div>
            @endisset

</section>

</body>
</html>