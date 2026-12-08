<?php
session_start();
session_destroy();
header('Location: podstran2.html');
exit;
