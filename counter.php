<?php
session_start();

if (isset($_POST['reset'])) {
    $_SESSION['counter'] = 0;
} else {
   
    if (isset($_SESSION['counter'])) {
        $_SESSION['counter'] = $_SESSION['counter'] + 1;
    } else {
        $_SESSION['counter'] = 1;
    }
}
?>
<h1>Counter Kunjungan</h1>
<p>Anda mengunjungi halaman ini <?php echo $_SESSION['counter']; ?> kali</p>
<p>Tekan F5 untuk menambah hitungan.</p>

<form method="post">
    <button type="submit" name="reset">Reset</button>
</form>
