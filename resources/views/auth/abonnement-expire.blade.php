<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abonnement expiré | EduManage</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(145deg, #071b3a, #174b91);
            font-family: Arial, sans-serif;
        }

        .expire-card {
            width: 100%;
            max-width: 510px;
            padding: 38px;
            border-radius: 25px;
            background: #ffffff;
            color: #14213d;
            text-align: center;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
        }

        .expire-icon {
            width: 85px;
            height: 85px;
            display: grid;
            place-items: center;
            margin: 25px auto;
            border-radius: 24px;
            background: #fff0d6;
            color: #b45309;
            font-size: 38px;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 18px;
        }

        p {
            font-size: 14px;
            line-height: 1.8;
            color: #64748b;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            color: #174b91;
        }

        .information {
            background: #eef5ff;
            color: #174b91;
            padding: 18px;
            border-radius: 13px;
            font-size: 13px;
            line-height: 1.7;
            margin: 24px 0;
        }

        .login-btn {
            display: block;
            padding: 15px;
            border-radius: 12px;
            background: #174b91;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        @media (prefers-color-scheme: dark) {
            .expire-card {
                background: #152238;
                color: #f8fafc;
            }

            .brand { color: #93c5fd; }
            p { color: #cbd5e1; }

            .information {
                background: #1e3a5f;
                color: #dbeafe;
            }
        }
    </style>
</head>

<body>

    <main class="expire-card">

        <div class="brand">
            <i class="bi bi-mortarboard-fill"></i>
            EduManage
        </div>

        <div class="expire-icon">
            <i class="bi bi-calendar-x"></i>
        </div>

        <h1>Abonnement expiré</h1>

        <p>
            L'abonnement EduManage de votre établissement
            est arrivé à expiration.
            L'accès aux services est temporairement indisponible.
        </p>

        <div class="information">
            <i class="bi bi-shield-check"></i>

            Vos données scolaires sont conservées.
            L'accès pourra être rétabli après le renouvellement
            de l'abonnement.
        </div>

        <p>
            Veuillez contacter l'administration de votre
            établissement pour régulariser la situation.
        </p>

        <a href="{{ route('login') }}" class="login-btn">
            <i class="bi bi-arrow-left"></i>
            Retour à la connexion
        </a>

        <p style="margin-bottom:0;font-size:11px;">
            &copy; {{ date('Y') }} EduManage
        </p>

    </main>

</body>
</html>