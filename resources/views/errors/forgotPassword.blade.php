<x-layout>
    <main class="main">
        Cliquez sur ce lien pour modifier votre mot de passe
        <a href="{{route('password.forgot.link', ['token'=>$token])}}">Modifier</a>
    </main>
</x-layout>