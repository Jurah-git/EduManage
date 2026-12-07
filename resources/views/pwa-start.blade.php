<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1933">
    <title>EduManage - Démarrage</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #0b1933;
            color: white;
            font-family: Arial, sans-serif;
        }
        .message {
            text-align: center;
            padding: 30px;
        }
        .message strong {
            color: #ffc928;
            font-size: 25px;
        }
    </style>
</head>
<body>
    <div class="message">
        <strong>EduManage</strong>
        <p>Préparation de votre espace de connexion...</p>
    </div>

    <form id="pwaLogoutForm" method="POST" action="{{ route('pwa.start.logout') }}">
        @csrf
    </form>

    <script>
    (function () {
        'use strict';

        const isStandalone =
            window.matchMedia('(display-mode: standalone)').matches ||
            window.navigator.standalone === true;

        if (isStandalone) {
            document.getElementById('pwaLogoutForm').submit();
        } else {
            window.location.replace('/');
        }
    })();
</script>
</body>
</html>