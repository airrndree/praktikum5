<?php
setcookie("user", "", time() - 3600, "/"); // set waktu kadaluarsa di masa lalu
echo "Cookie telah dihapus.";
?>