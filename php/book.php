<?php

// include_once 'crud.php';
include_once 'mailer.php';
//Nom	Prenom	Email	Telephone	ID_Depart	Date_Reservation	nb_passager	Budget	Statut
//ID	Nom	Prenom	CNI	ID_Reservation	

$mailAdmin = 'goniabakar101@gmail.com';

// print_r($_POST);

$date = $_POST['date'];
$destination = $_POST['Destination'];
$nom = $_POST['Nom'];
$genre = $_POST['Genre'];
$mail = $_POST['Email'];
$phone = $_POST['Telephone'];
$guide = $_POST['Guide'];
$Budget = $_POST['Budget'];

$formule = $_POST['Formule'];

$visiteurs = [
    [
        'visiteur1Nom' => $_POST['visiteur1Nom'],
        'visiteur1Prenom' => $_POST['visiteur1Prenom']
    ],
    [
        'visiteur2Nom' => $_POST['visiteur2Nom'],
        'visiteur2Prenom' => $_POST['visiteur2Prenom']
    ],
    [
        'visiteur3Nom' => $_POST['visiteur3Nom'],
        'visiteur3Prenom' => $_POST['visiteur3Prenom']
    ],
    [
        'visiteur4Nom' => $_POST['visiteur4Nom'],
        'visiteur4Prenom' => $_POST['visiteur4Prenom']
    ],
    [
        'visiteur5Nom' => $_POST['visiteur5Nom'],
        'visiteur5Prenom' => $_POST['visiteur5Prenom']
    ],
    [
        'visiteur6Nom' => $_POST['visiteur6Nom'],
        'visiteur6Prenom' => $_POST['visiteur6Prenom']
    ],
    [
        'visiteur7Nom' => $_POST['visiteur7Nom'],
        'visiteur7Prenom' => $_POST['visiteur7Prenom']
    ],
];

// Informations de la réservation
$reservationDetails = "
<h3>Confirmation de Réservation</h3>
<p>Bonjour $genre $nom,</p>
<p>Merci d'utiliser le guide touristique en ligne GuideMe. Voici les détails de votre réservation :</p>
<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>
    <tr>
        <th style='text-align:left;'>Détails de la Réservation</th>
        <th style='text-align:left;'>Valeurs</th>
    </tr>
    <tr>
        <td>Destination</td>
        <td>" . $destination . "</td>
    </tr>    
    <tr>
        <td>Date de visite prévue :</td>
        <td>" . $date . "</td>
    </tr>
    <tr>
        <td>Guide Touristique</td>
        <td>" . $guide . "</td>
    </tr>
    <tr>
        <td>Nom</td>
        <td>$nom</td>
    </tr>
    <tr>
        <td>Email</td>
        <td>$mail</td>
    </tr>
    <tr>
        <td>Téléphone</td>
        <td>$phone</td>
    </tr>
    <tr>
        <td>Budget Total</td>
        <td>$Budget FCFA</td>
    </tr>
</table>
<h4>Formule : $formule</h4>
";

// Informations sur les passagers
$visiteursDetails = "<h4>Visiteurs</h4>";
$visiteursDetails .= "
<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>
    <tr>
        <th style='text-align:left;'>Nom</th>
        <th style='text-align:left;'>Prénom</th>
    </tr>
";

foreach ($visiteurs as $key =>  $visiteur) {
    $num = $key + 1;
    $keyNom = 'visiteur' . $num . 'Nom';
    $keyPrenom = 'visiteur' . $num . 'Prenom';
    $visiteursDetails .= "
    <tr>
        <td>{$visiteur[$keyNom]}</td>
        <td>{$visiteur[$keyPrenom]}</td>
    </tr>
";
}

$visiteursDetails .= "
    <tr>
        <td>Budget</td>
        <td>$Budget</td>
    </tr>
</table>";

// Corps de l'email
$emailBody = "
<html>
<head>
    <title>Confirmation de Réservation</title>
</head>
<body>
    $reservationDetails
    <br>
    $visiteursDetails
    <br>
    <p>Merci de choisir notre service. Si vous avez des questions ou besoin d'assistance supplémentaire, n'hésitez pas à nous contacter.</p>
    <p>Cordialement,</p>
    <p>L'équipe GuideMe</p>
    <p>Numero : 674-270-529</p>
    <p>Adresse mail : guidemeassistance@gmail.com</p>
    <p>Facebook : tourismoofficiel</p>
</body>
</html>
";

envoyerMail($mail, $emailBody);
envoyerMail($mailAdmin, $emailBody);
