<?php
session_start();
$_SESSION['visiter'] = ($_SESSION['visiter'] ?? 0) + 1;
?>
<p>vous avez visité ce site <?php echo $_SESSION['visiter']; ?> fois </p>
