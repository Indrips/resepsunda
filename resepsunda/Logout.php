<?php
session_start();
session_destroy();
header("Location: HalamanSebelumLogin.php");
exit();
