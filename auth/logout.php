<?php
session_start();
session_unset();
session_destroy();
header('Location: /kalasa-kani/auth/login.php');
exit;
