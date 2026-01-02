<?php

include_once('../config/db.php');
include_once('../config/url.php');

$id = $_GET['id'];

$sql = "DELETE FROM contatos
    WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: {$BASE_URL}index.php");
exit();

?>

</body>

</html>