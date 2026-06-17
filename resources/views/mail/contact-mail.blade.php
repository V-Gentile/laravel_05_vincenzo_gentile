<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Nuovo Messaggio</title>
</head>
<body>
    <h2>Hai ricevuto un nuovo messaggio dal sito!</h2>
    
    <p><strong>Nome:</strong> {{ $contactData['name'] }}</p>
    <p><strong>Email:</strong> {{ $contactData['email'] }}</p>
    
    <h3>Messaggio:</h3>
    <p>{{ $contactData['message'] }}</p>
    
    <hr>
    <p><small>Questa email è stata inviata dal form di contatto di MailBlog.</small></p>
</body>
</html>
