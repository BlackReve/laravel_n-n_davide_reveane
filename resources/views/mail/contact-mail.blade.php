<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnimeBlog</title>
</head>
<body>

    <h1>Ciao {{ $userData['user'] }}, grazie per averci contattato!</h1>
    <h2>Verrai contattato al più presto dal nostro team.</h2>
    <h3>Riepilogo del tuo messaggio:</h3>
    <p>{{ $userData['message'] }}</p>
</body>
</html>
