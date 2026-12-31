<?
require_once 'device.php';

// Création des objets
$devices = [
    new Device(1, "Capteur température", "SN001", "active"),
    new Device(2, "Capteur humidité", "SN002", "inactive"),
    new Device(3, "Capteur pression", "SN003", "maintenance")
];

// Affichage
foreach ($devices as $device) {
    echo "Nom : " . $device->getName() . "<br>";
    echo "Numéro de série : " . $device->getSerialNumber() . "<br>";
    echo "État : " . $device->getStatus() . "<br>";
    echo "<hr>";
}
// les erreurs 
try {
    $device = new Device(
        4,
        "Capteur gaz",
        "SN004",
        "broken"
    );

} catch (InvalidArgumentException $e) {
    echo "Erreur : " . $e->getMessage();
}
// autres 
try {
    $device = new Device(
        5,
        "Capteur gaz",
        "",
        "active"
    );

} catch (InvalidArgumentException $e) {
    echo $e->getMessage();
}?>