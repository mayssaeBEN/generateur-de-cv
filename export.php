<?php
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);


require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;


function clean($data) {
  return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$nom = isset($_POST['nom']) ? clean($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? clean($_POST['prenom']) : '';

if ($nom === '' || $prenom === '') {
  die("Champs obligatoires manquants");
}

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$data = ($_SERVER['REQUEST_METHOD'] === 'POST') ? $_POST : $_GET;

$html = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        @page { margin: 0px; }
        body { margin: 0px; padding: 0px; font-family: Arial, sans-serif; background: #f5f1ed; }
        
        /* bacho dak lon yb9a tal tali dyal safha  */
        .sidebar-bg {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 30%;
            background-color: #b39090;
            z-index: -1;
        }

        .main-container {
            width: 100%;
        }

        /* 3amod aysar li fo9 dik wardi */
        .left-content {
            width: 30%;
            float: left;
            padding: 40px 20px;
            color: #333;
            box-sizing: border-box;
        }

        /* 3amod aymane */
        .right-content {
            width: 70%;
            float: left;
            padding: 40px 30px;
            box-sizing: border-box;
            background-color: #f5f1ed;
        }

        h2 { font-size: 26px; text-transform: uppercase; margin: 0; }
        h3 { border-bottom: 1px solid #333; padding-bottom: 5px; text-transform: uppercase; font-size: 14px; margin-top: 25px; }
        ul { padding-left: 15px; margin-top: 10px; }
        li { margin-bottom: 5px; font-size: 13px; }
        p { font-size: 13px; line-height: 1.5; }
        .entry { margin-bottom: 15px; }
        .date { font-size: 11px; font-weight: bold; color: #666; }
        
        /* na9iw tafw */
        .clearfix::after { content: ''; clear: both; display: table; }
    </style>
</head>
<body>
  <div class='sidebar-bg'></div>
  <div class='main-container clearfix'>
  <div class='left-content'>
    <h3>CONTACT</h3>
    <p><strong>Email:</strong><br>{$data['email']}</p>
     <p><strong>Téléphone:</strong><br>{$data['tel']}</p>

     <h3>COMPÉTENCES</h3>
     <ul>";
         foreach ((array)($data['skills'] ?? []) as $s) {
           if(!empty($s)) $html .= "<li>".htmlspecialchars($s)."</li>";
            }
 $html .= "</ul>
 <h3>LANGUES</h3>
    <ul>";
     foreach ((array)($data['langue'] ?? []) as $i => $l) {
      if(!empty($l)) {
         $niv = htmlspecialchars($data['niveau'][$i] ?? '');
              $html .= "<li>".htmlspecialchars($l)." ($niv)</li>";
             }   }
 $html .= "</ul>
 <h3>INTÉRÊTS</h3>
 <p>".nl2br(htmlspecialchars($data['interets'] ?? ''))."</p>
</div>      
    <div class='right-content'>
     <h2>".strtoupper(htmlspecialchars($data['prenom'] ?? ''))." ".strtoupper(htmlspecialchars($data['nom'] ?? ''))."</h2>
     <p style='font-size: 18px; color: #555; margin-bottom: 30px;'><strong>".htmlspecialchars($data['titre'] ?? '')."</strong></p>

     <h3>PROFIL</h3>
     <p>".nl2br(htmlspecialchars($data['description'] ?? ''))."</p>
     <h3>EXPÉRIENCES</h3>";
        foreach ((array)($data['experience_titre'] ?? []) as $i => $t) {
         if(!empty($t)) {
            $html .= "<div class='entry'>
             <strong>".htmlspecialchars($t)."</strong><br>
            <span class='date'>".htmlspecialchars($data['experience_debut'][$i] ?? '')." - ".htmlspecialchars($data['experience_fin'][$i] ?? '')."</span>
            <p>".nl2br(htmlspecialchars($data['experience_desc'][$i] ?? ''))."</p>
            </div>";
                } }

    $html .= "<h3>FORMATIONS</h3>";
    foreach ((array)($data['formation_titre'] ?? []) as $i => $f) {
    if(!empty($f)) {
     $html .= "<div class='entry'>
        <strong>".htmlspecialchars($f)."</strong><br>
        <span class='date'>".htmlspecialchars($data['formation_debut'][$i] ?? '')." - ".htmlspecialchars($data['formation_fin'][$i] ?? '')."</span>
        </div>";
                } }
$html .= "
 </div>
 </div>
</body>
</html>";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("CV_".$data['nom'].".pdf", ["Attachment" => true]);