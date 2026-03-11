<!-- resources/views/layout/app.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISI BURGER</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>





<body class="d-flex flex-column min-vh-100">

@include('partials.navbar')

{{-- Ici, on ouvre le content container uniquement pour le reste du contenu --}}
<div class="flex-grow-1">
    @yield('content')
</div>



@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="{{ asset('js/chatbot.js') }}"></script>


<!--  Chatbot assistant ia -->
<!-- bouton chatbot -->
<div id="chatbot-button">💬</div>

<div id="chatbot-window">
    <div id="messages"></div>
    <input type="text" id="chat-input" placeholder="Posez votre question...">
</div>
</body>
</html>

