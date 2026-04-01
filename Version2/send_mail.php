<?php
// ============================================================
//  send_mail.php — L'Instant Désir
//  Reçoit le formulaire et envoie un e-mail stylisé à l'hôte
//  avec les boutons "Accepter" et "Refuser"
// ============================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

error_reporting(0);
ini_set('display_errors', '0');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Méthode non autorisée."]);
    exit;
}

// ─── CONFIGURATION (à modifier) ───────────────────────────
$votre_email = "carotte.5970@gmail.com";       // Votre Gmail (expéditeur ET destinataire hôte)
$mdp_app     = "wzveyntartknogif";             // Mot de passe d'application Gmail (16 lettres)
$nom_affiche = "❤️ L'Instant Désir";           // Nom affiché dans l'e-mail (personnalisable)

// URL de base du site (pour que les boutons Accepter/Refuser fonctionnent)
// Sur XAMPP mettez : http://localhost/version2
// Sur OVH mettez   : https://www.votre-domaine.fr
$base_url = "http://localhost/version2";
// ──────────────────────────────────────────────────────────

// ─── Nettoyage des données ─────────────────────────────────
$client_name    = htmlspecialchars(filter_input(INPUT_POST, 'client_name',    FILTER_SANITIZE_STRING) ?: "Non renseigné");
$client_email   = filter_input(INPUT_POST, 'client_email', FILTER_VALIDATE_EMAIL);
$client_phone   = htmlspecialchars(filter_input(INPUT_POST, 'client_phone',   FILTER_SANITIZE_STRING) ?: "Non renseigné");
$arrival_date   = htmlspecialchars(filter_input(INPUT_POST, 'arrival_date',   FILTER_SANITIZE_STRING) ?: "Non renseignée");
$pack_selection = htmlspecialchars(filter_input(INPUT_POST, 'pack_selection', FILTER_SANITIZE_STRING) ?: "Aucun");
$client_message = htmlspecialchars(filter_input(INPUT_POST, 'client_message', FILTER_SANITIZE_STRING) ?: "Aucun message spécial.");

if (!$client_email) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Adresse e-mail invalide."]);
    exit;
}

// ─── Token sécurisé pour les boutons Accepter/Refuser ─────
// Ce token unique lie la réponse à CE client précis, impossible à deviner
$token    = hash_hmac('sha256', $client_email . $arrival_date . $client_name, $mdp_app);
$enc_name = urlencode($client_name);
$enc_mail = urlencode($client_email);
$enc_date = urlencode($arrival_date);
$enc_pack = urlencode($pack_selection);

$url_accept = "$base_url/action.php?action=accept&token=$token&name=$enc_name&email=$enc_mail&date=$enc_date&pack=$enc_pack";
$url_refuse = "$base_url/action.php?action=refuse&token=$token&name=$enc_name&email=$enc_mail&date=$enc_date";

// ─── Template HTML de l'e-mail pour l'HÔTE ────────────────
$body_hote = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nouvelle demande de réservation</title>
</head>
<body style="margin:0;padding:0;background:#0d0d0d;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#0d0d0d;padding:32px 12px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#111111;border-radius:16px;overflow:hidden;border:1px solid #2a0a0f;">

      <!-- EN-TÊTE -->
      <tr>
        <td style="background:linear-gradient(135deg,#1a0005 0%,#3d0010 50%,#1a0005 100%);padding:40px 30px;text-align:center;">
          <div style="display:inline-block;width:80px;height:80px;border-radius:50%;border:2px solid #C41E3A;line-height:80px;font-size:36px;margin-bottom:16px;background:rgba(196,30,58,0.1);">❤️</div>
          <h1 style="margin:0;color:#ffffff;font-size:22px;letter-spacing:3px;text-transform:uppercase;font-weight:300;">L'Instant Désir</h1>
          <p style="margin:8px 0 0;color:#C41E3A;font-size:11px;letter-spacing:4px;text-transform:uppercase;">Love Room · Jacuzzi · Ferrières-en-Gâtinais</p>
          <div style="width:50px;height:1px;background:#C41E3A;margin:16px auto 0;"></div>
        </td>
      </tr>

      <!-- TITRE NOTIFICATION -->
      <tr>
        <td style="padding:32px 30px 8px;text-align:center;">
          <p style="margin:0;color:#C41E3A;font-size:10px;letter-spacing:4px;text-transform:uppercase;">Nouvelle notification</p>
          <h2 style="margin:10px 0 0;color:#ffffff;font-size:24px;font-weight:700;">Demande de réservation</h2>
          <p style="margin:10px 0 0;color:#666;font-size:13px;">Reçue le <?php echo date('d/m/Y à H:i'); ?></p>
        </td>
      </tr>

      <!-- FICHE CLIENT -->
      <tr>
        <td style="padding:24px 30px;">
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a;border-radius:12px;overflow:hidden;border:1px solid rgba(196,30,58,0.2);">
            <tr><td style="background:rgba(196,30,58,0.08);padding:14px 20px;border-bottom:1px solid rgba(196,30,58,0.15);">
              <p style="margin:0;color:#C41E3A;font-size:10px;letter-spacing:3px;text-transform:uppercase;">👤 Informations client</p>
            </td></tr>
            <tr><td style="padding:20px;">
              <table width="100%" cellpadding="0" cellspacing="6">
                <tr>
                  <td style="color:#888;font-size:11px;letter-spacing:2px;text-transform:uppercase;padding:8px 0 4px;">Nom / Prénom</td>
                </tr>
                <tr>
                  <td style="color:#fff;font-size:18px;font-weight:600;padding-bottom:16px;border-bottom:1px solid #2a2a2a;">$client_name</td>
                </tr>
                <tr>
                  <td style="padding-top:14px;">
                    <table width="100%" cellpadding="0" cellspacing="0">
                      <tr>
                        <td width="50%" valign="top" style="padding-right:10px;">
                          <p style="margin:0 0 4px;color:#888;font-size:10px;letter-spacing:2px;text-transform:uppercase;">📧 E-mail</p>
                          <p style="margin:0;color:#E32636;font-size:13px;"><a href="mailto:$client_email" style="color:#E32636;text-decoration:none;">$client_email</a></p>
                        </td>
                        <td width="50%" valign="top" style="padding-left:10px;">
                          <p style="margin:0 0 4px;color:#888;font-size:10px;letter-spacing:2px;text-transform:uppercase;">📞 Téléphone</p>
                          <p style="margin:0;color:#fff;font-size:13px;"><a href="tel:$client_phone" style="color:#fff;text-decoration:none;">$client_phone</a></p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td></tr>
          </table>
        </td>
      </tr>

      <!-- DÉTAILS RÉSERVATION -->
      <tr>
        <td style="padding:0 30px 24px;">
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a1a;border-radius:12px;overflow:hidden;border:1px solid rgba(196,30,58,0.2);">
            <tr><td style="background:rgba(196,30,58,0.08);padding:14px 20px;border-bottom:1px solid rgba(196,30,58,0.15);">
              <p style="margin:0;color:#C41E3A;font-size:10px;letter-spacing:3px;text-transform:uppercase;">🌙 Détails du séjour</p>
            </td></tr>
            <tr><td style="padding:20px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td width="50%" valign="top" style="padding-right:10px;padding-bottom:16px;">
                    <p style="margin:0 0 4px;color:#888;font-size:10px;letter-spacing:2px;text-transform:uppercase;">📅 Date d'arrivée</p>
                    <p style="margin:0;color:#fff;font-size:16px;font-weight:600;">$arrival_date</p>
                  </td>
                  <td width="50%" valign="top" style="padding-left:10px;padding-bottom:16px;">
                    <p style="margin:0 0 4px;color:#888;font-size:10px;letter-spacing:2px;text-transform:uppercase;">🎁 Pack choisi</p>
                    <p style="margin:0;color:#C41E3A;font-size:14px;font-weight:600;">$pack_selection</p>
                  </td>
                </tr>
                <tr>
                  <td colspan="2" style="border-top:1px solid #2a2a2a;padding-top:16px;">
                    <p style="margin:0 0 6px;color:#888;font-size:10px;letter-spacing:2px;text-transform:uppercase;">💬 Message spécial</p>
                    <p style="margin:0;color:#ccc;font-size:13px;line-height:1.6;font-style:italic;">"$client_message"</p>
                  </td>
                </tr>
              </table>
            </td></tr>
          </table>
        </td>
      </tr>

      <!-- BOUTONS ACCEPTER / REFUSER -->
      <tr>
        <td style="padding:8px 30px 32px;">
          <p style="margin:0 0 18px;text-align:center;color:#888;font-size:12px;">Cliquez sur un bouton pour répondre automatiquement au client :</p>
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td width="48%" align="right" style="padding-right:6px;">
                <a href="$url_accept" style="display:block;background:linear-gradient(135deg,#C41E3A,#8B0000);color:#fff;text-decoration:none;padding:16px 10px;border-radius:50px;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;text-align:center;">✅ Accepter la réservation</a>
              </td>
              <td width="48%" align="left" style="padding-left:6px;">
                <a href="$url_refuse" style="display:block;background:#1a1a1a;color:#C41E3A;text-decoration:none;padding:16px 10px;border-radius:50px;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;text-align:center;border:1.5px solid #C41E3A;">❌ Refuser la réservation</a>
              </td>
            </tr>
          </table>
          <p style="margin:16px 0 0;text-align:center;color:#555;font-size:11px;">⚠️ Chaque bouton envoie automatiquement un e-mail de réponse au client.</p>
        </td>
      </tr>

      <!-- FOOTER -->
      <tr>
        <td style="background:#0d0d0d;padding:20px 30px;text-align:center;border-top:1px solid #2a0a0f;">
          <p style="margin:0;color:#555;font-size:11px;letter-spacing:1px;">❤️ L'Instant Désir — 10 Grande Rue, 45210 Ferrières-en-Gâtinais</p>
          <p style="margin:6px 0 0;color:#333;font-size:10px;">Cet e-mail est généré automatiquement par votre site web.</p>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
HTML;

// ─── Envoi de l'e-mail ─────────────────────────────────────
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

    // ⚠️ CORRECTIF XAMPP : Désactiver la vérification du certificat SSL
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ]
    ];

    // Nom affiché dans la boîte mail = personnalisable
    $mail->setFrom($votre_email, $nom_affiche);
    $mail->addAddress($votre_email, 'Hôte — L\'Instant Désir');
    $mail->addReplyTo($client_email, $client_name);

    $mail->isHTML(true);
    $mail->Subject = "❤️ Nouvelle réservation — $client_name · $arrival_date";
    $mail->Body    = $body_hote;
    $mail->AltBody = "Nouvelle demande de réservation de $client_name ($client_email). Date : $arrival_date. Pack : $pack_selection.";

    $mail->send();

    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "Votre demande a bien été envoyée ! Nous vous répondons très vite. ❤️"]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Erreur SMTP : " . $mail->ErrorInfo]);
}
?>
