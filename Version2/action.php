<?php
// ============================================================
//  action.php — L'Instant Désir
//  Gère le clic sur "Accepter" ou "Refuser" depuis l'e-mail hôte
//  et envoie automatiquement un e-mail stylisé au client
// ============================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// ─── CONFIGURATION (identique à send_mail.php) ────────────
$votre_email = "carotte.5970@gmail.com";
$mdp_app     = "wzveyntartknogif";
$nom_affiche = "❤️ L'Instant Désir";

// URL de base du site
$base_url = "http://localhost/version2";
// ──────────────────────────────────────────────────────────

// ─── Récupération et validation des paramètres ────────────
$action       = $_GET['action'] ?? '';
$token_recu   = $_GET['token']  ?? '';
$client_name  = htmlspecialchars(urldecode($_GET['name']  ?? 'Client'));
$client_email = filter_var(urldecode($_GET['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$arrival_date = htmlspecialchars(urldecode($_GET['date']  ?? 'Non précisée'));
$pack         = htmlspecialchars(urldecode($_GET['pack']  ?? 'Aucun'));

// Vérification du token de sécurité (anti-piratage)
$token_attendu = hash_hmac('sha256', $client_email . $arrival_date . $client_name, $mdp_app);

if (!$client_email || !in_array($action, ['accept', 'refuse']) || !hash_equals($token_attendu, $token_recu)) {
    header("Content-Type: text/html; charset=UTF-8");
    echo "<h2 style='font-family:sans-serif;color:#C41E3A;text-align:center;margin-top:60px;'>❌ Lien invalide ou expiré.</h2>";
    exit;
}

// ─── Contenu de l'e-mail selon la réponse ─────────────────
if ($action === 'accept') {

    $subject_client = "✅ Votre réservation est confirmée — L'Instant Désir ❤️";
    $couleur_haut   = "linear-gradient(135deg,#1a0005 0%,#3d0010 50%,#1a0005 100%)";
    $couleur_badge  = "#C41E3A";
    $emoji_statut   = "✅";
    $titre_statut   = "Réservation confirmée !";
    $sous_titre     = "Nous avons le plaisir de confirmer votre séjour.";
    $message_corps  = "Votre demande a été <strong style='color:#C41E3A;'>acceptée avec joie</strong> par notre équipe. Tout est prêt pour vous accueillir dans les meilleures conditions.<br><br>
        Vous recevrez sous peu les informations pratiques pour votre arrivée (code, instructions, etc.) par un second message. En attendant, si vous avez la moindre question, n'hésitez pas.";
    $couleur_bouton = "background:linear-gradient(135deg,#C41E3A,#8B0000);";
    $texte_bouton   = "Appeler L'Instant Désir";
    $lien_bouton    = "tel:0756947669";

} else {

    $subject_client = "Votre demande — L'Instant Désir";
    $couleur_haut   = "linear-gradient(135deg,#0d0d0d 0%,#1a1a1a 50%,#0d0d0d 100%)";
    $couleur_badge  = "#555555";
    $emoji_statut   = "😔";
    $titre_statut   = "Demande non disponible";
    $sous_titre     = "Nous sommes désolés pour votre demande.";
    $message_corps  = "Nous sommes vraiment désolés, mais nous ne sommes pas en mesure de confirmer votre réservation pour la date demandée. Cela peut être dû à une <strong>indisponibilité de la love room</strong> à cette période, ou à d'autres contraintes.<br><br>
        N'hésitez pas à nous contacter directement pour trouver une autre date qui vous conviendrait. Nous ferons notre possible pour vous offrir la meilleure expérience possible. ❤️";
    $couleur_bouton = "background:#1a1a1a;color:#C41E3A !important;border:1.5px solid #C41E3A;";
    $texte_bouton   = "Trouver une autre date";
    $lien_bouton    = "$base_url#resa";
}

// ─── Template HTML pour l'e-mail du CLIENT ────────────────
$body_client = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>L'Instant Désir — Réponse à votre demande</title>
</head>
<body style="margin:0;padding:0;background:#0d0d0d;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#0d0d0d;padding:32px 12px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#111111;border-radius:16px;overflow:hidden;border:1px solid #2a0a0f;">

      <!-- EN-TÊTE -->
      <tr>
        <td style="background:{$couleur_haut};padding:44px 30px;text-align:center;">
          <div style="font-size:52px;margin-bottom:16px;">$emoji_statut</div>
          <div style="display:inline-block;font-size:40px;line-height:1;">❤️</div>
          <h1 style="margin:12px 0 4px;color:#ffffff;font-size:20px;letter-spacing:3px;text-transform:uppercase;font-weight:300;">L'Instant Désir</h1>
          <p style="margin:4px 0 0;color:{$couleur_badge};font-size:10px;letter-spacing:4px;text-transform:uppercase;">Love Room · Jacuzzi · Ferrières-en-Gâtinais</p>
          <div style="width:50px;height:1px;background:{$couleur_badge};margin:16px auto 0;"></div>
        </td>
      </tr>

      <!-- STATUT -->
      <tr>
        <td style="padding:36px 30px 20px;text-align:center;">
          <h2 style="margin:0 0 10px;color:#ffffff;font-size:26px;font-weight:700;">$titre_statut</h2>
          <p style="margin:0;color:#888;font-size:14px;">$sous_titre</p>
        </td>
      </tr>

      <!-- PRÉNOM DU CLIENT -->
      <tr>
        <td style="padding:0 30px 20px;">
          <div style="background:#1a1a1a;border-radius:12px;padding:20px 24px;border-left:3px solid {$couleur_badge};">
            <p style="margin:0;color:#ccc;font-size:15px;line-height:1.7;">
              Bonjour <strong style="color:#fff;">$client_name</strong>,<br><br>
              $message_corps
            </p>
          </div>
        </td>
      </tr>

      <!-- RÉCAPITULATIF DU SÉJOUR -->
      <tr>
        <td style="padding:0 30px 28px;">
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a;border-radius:12px;overflow:hidden;border:1px solid rgba(196,30,58,0.2);">
            <tr><td style="background:rgba(196,30,58,0.08);padding:12px 20px;border-bottom:1px solid rgba(196,30,58,0.15);">
              <p style="margin:0;color:{$couleur_badge};font-size:10px;letter-spacing:3px;text-transform:uppercase;">📋 Récapitulatif de votre demande</p>
            </td></tr>
            <tr><td style="padding:18px 20px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td width="50%" valign="top" style="padding-bottom:12px;">
                    <p style="margin:0 0 3px;color:#666;font-size:10px;letter-spacing:2px;text-transform:uppercase;">Date souhaitée</p>
                    <p style="margin:0;color:#fff;font-size:14px;font-weight:600;">$arrival_date</p>
                  </td>
                  <td width="50%" valign="top" style="padding-bottom:12px;">
                    <p style="margin:0 0 3px;color:#666;font-size:10px;letter-spacing:2px;text-transform:uppercase;">Pack</p>
                    <p style="margin:0;color:{$couleur_badge};font-size:14px;font-weight:600;">$pack</p>
                  </td>
                </tr>
              </table>
            </td></tr>
          </table>
        </td>
      </tr>

      <!-- BOUTON CTA -->
      <tr>
        <td style="padding:0 30px 36px;text-align:center;">
          <a href="$lien_bouton" style="display:inline-block;{$couleur_bouton}color:#fff;text-decoration:none;padding:16px 36px;border-radius:50px;font-size:13px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">$texte_bouton</a>
        </td>
      </tr>

      <!-- CITATION -->
      <tr>
        <td style="padding:24px 30px;text-align:center;border-top:1px solid #2a0a0f;">
          <p style="margin:0;color:#555;font-size:14px;font-style:italic;line-height:1.6;">"Une nuit. Une experience. Inoubliable."</p>
          <div style="font-size:22px;margin-top:10px;">❤️ 🌹 ❤️</div>
        </td>
      </tr>

      <!-- FOOTER -->
      <tr>
        <td style="background:#0d0d0d;padding:20px 30px;text-align:center;border-top:1px solid #2a0a0f;">
          <p style="margin:0;color:#444;font-size:11px;letter-spacing:1px;">L'Instant Désir — 10 Grande Rue, 45210 Ferrières-en-Gâtinais</p>
          <p style="margin:6px 0 0;"><a href="tel:0756947669" style="color:#C41E3A;font-size:12px;font-weight:600;text-decoration:none;">07 56 94 76 69</a></p>
          <p style="margin:8px 0 0;color:#333;font-size:10px;">100% confidentiel · Expérience unique</p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>

</body>
</html>
HTML;

// ─── Envoi de l'e-mail au client ──────────────────────────
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $votre_email;
    $mail->Password   = str_replace(' ', '', $mdp_app);
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ]
    ];

    $mail->setFrom($votre_email, $nom_affiche);
    $mail->addAddress($client_email, $client_name);
    $mail->addReplyTo($votre_email, $nom_affiche);

    $mail->isHTML(true);
    $mail->Subject = $subject_client;
    $mail->Body    = $body_client;
    $mail->AltBody = "Réponse à votre demande de réservation — L'Instant Désir. Date : $arrival_date.";

    $mail->send();

    // ─── Page de confirmation pour l'hôte après le clic ──
    $msg_hote  = ($action === 'accept') ? "La réservation a été <strong>acceptée</strong>. Un e-mail de confirmation a été envoyé à $client_name ($client_email)." : "La réservation a été <strong>refusée</strong>. Un e-mail d'information a été envoyé à $client_name ($client_email).";
    $emoji_ok  = ($action === 'accept') ? "✅" : "❌";

    header("Content-Type: text/html; charset=UTF-8");
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Action traitée — L'Instant Désir</title>
    <style>
      body { margin:0; background:#0d0d0d; font-family:sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; }
      .card { background:#111; border:1px solid #2a0a0f; border-radius:16px; padding:48px 40px; text-align:center; max-width:500px; }
      .emoji { font-size:56px; display:block; margin-bottom:20px; }
      h2 { color:#fff; font-size:22px; margin:0 0 14px; }
      p { color:#888; font-size:14px; line-height:1.6; }
      strong { color:#C41E3A; }
      a { display:inline-block; margin-top:28px; background:linear-gradient(135deg,#C41E3A,#8B0000); color:#fff; text-decoration:none; padding:14px 32px; border-radius:50px; font-size:12px; letter-spacing:2px; text-transform:uppercase; font-weight:700; }
    </style>
    </head>
    <body>
      <div class="card">
        <span class="emoji">$emoji_ok</span>
        <h2>Action traitée avec succès</h2>
        <p>$msg_hote</p>
        <a href="$base_url">Retour au site</a>
      </div>
    </body>
    </html>
HTML;

} catch (Exception $e) {
    header("Content-Type: text/html; charset=UTF-8");
    echo "<div style='font-family:sans-serif;text-align:center;padding:60px;color:#C41E3A;'><h2>Erreur d'envoi</h2><p style='color:#999;'>SMTP : " . htmlspecialchars($mail->ErrorInfo) . "</p></div>";
}
?>
