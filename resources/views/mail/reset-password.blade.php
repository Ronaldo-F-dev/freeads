
<x-mail::message>
# Introduction

Cliquez ici pour modiefier votre mot de passe

<x-mail::button :url="''">
Modifier mot de passe
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
