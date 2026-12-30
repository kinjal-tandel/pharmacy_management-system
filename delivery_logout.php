
<?php
session_start();
unset(
    $_SESSION['delivery_person_id'],
    $_SESSION['delivery_person_name']
);
session_regenerate_id(true);
header("Location: delivery_login.php");
exit;
?>
