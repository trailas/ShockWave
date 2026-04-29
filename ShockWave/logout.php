<?php
session_start();
session_unset();
session_destroy();
header("Location: map_disasters.php");
exit;
