<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Récupération de votre compte EduManage</title>
</head>

<body style="margin:0;padding:25px 10px;background:#edf2f8;font-family:Arial,sans-serif;color:#14213d">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0">
<tr>
<td align="center">

<table role="presentation" width="100%" cellspacing="0" cellpadding="0"
       style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden">

    <tr>
        <td align="center" style="background:#071b3a;padding:32px;color:#ffffff">

            <img src="https://edumanage-993o.onrender.com/images/logo-edumanage.jpeg"
                 width="150" alt="EduManage"
                 style="display:block;max-width:150px;height:auto;margin:auto">

            <h1 style="font-size:26px;margin:15px 0 5px">
                EduManage
            </h1>

            <p style="font-size:13px;color:#dbeafe;margin:0">
                Gestion scolaire professionnelle
            </p>
        </td>
    </tr>

    <tr>
        <td style="height:5px;background:#f5bd28"></td>
    </tr>

    <tr>
        <td style="padding:32px;font-size:15px;line-height:1.8">

            <h2 style="font-size:23px;color:#071b3a;margin-top:0">
                Réinitialisation du mot de passe
            </h2>

            <p>Bonjour {{ $userName }},</p>

            <p>
                Nous avons reçu une demande de réinitialisation
                du mot de passe de votre compte EduManage.
            </p>

            <p>
                Cliquez sur le bouton suivant pour définir
                un nouveau mot de passe.
            </p>

            <table role="presentation" width="100%">
                <tr>
                    <td align="center" style="padding:20px 0">
                        <a href="{{ $resetUrl }}"
                           style="display:inline-block;padding:15px 24px;background:#174b91;color:#ffffff;border-radius:9px;text-decoration:none;font-weight:bold">
                            Réinitialiser mon mot de passe
                        </a>
                    </td>
                </tr>
            </table>

            <p style="background:#fff6df;padding:15px;border-radius:9px;color:#854d0e;font-size:13px">
                Ce lien expire dans {{ $expire }} minutes.
                Ne le communiquez à personne.
            </p>

            <p>
                Si vous n'êtes pas à l'origine de cette demande,
                ignorez simplement cet email.
            </p>

            <p>
                Cordialement,<br>
                <strong>L'équipe EduManage</strong>
            </p>

            <hr style="border:0;border-top:1px solid #dce4ef">

            <p style="font-size:11px;color:#64748b;overflow-wrap:anywhere;word-break:break-all">
                Si le bouton ne fonctionne pas, copiez ce lien
                dans votre navigateur :<br>
                <a href="{{ $resetUrl }}" style="color:#174b91">
                    {{ $resetUrl }}
                </a>
            </p>

        </td>
    </tr>

    <tr>
        <td align="center"
            style="padding:20px;background:#f1f5f9;color:#64748b;font-size:12px">
            &copy; {{ date('Y') }} EduManage
        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>