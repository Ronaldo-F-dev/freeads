<!DOCTYPE html>
<html lang="en">
<head>
   
    <title>Bienvenue sur notre site</title>
</head>
<body>
    <h1>Bonjour {{$user['name']}}</h1>
    <p>Merci pour votre inscription .Vous etes maintenant en mesure de vous connecter</p>
    <a href="{{ route('login') }}">connecter</a>
</body>
</html>