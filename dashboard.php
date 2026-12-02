<?php
session_start();


if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}


if (time() - $_SESSION['last'] > 120) {
    session_destroy();
    header("Location: login.php?expired=1");
    exit();
}
$_SESSION['last'] = time();   // perbarui waktu aktif


if (md5($_SERVER['HTTP_USER_AGENT']) != $_SESSION['fp']) {
    session_destroy();
    header("Location: login.php?fp=1");
    exit();
}
?>
<h1>Dashboard</h1>
<p>Session ID: <?php echo session_id(); ?></p>
<a href="logout.php">Logout</a>
