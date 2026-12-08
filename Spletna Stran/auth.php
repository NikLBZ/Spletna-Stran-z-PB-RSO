<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: podstran2.html');
    exit;
}


function requireRights($minimumRightsID)
{
    if (
        $minimumRightsID < 1 ||
        $minimumRightsID > 3 ||
        !isset($_SESSION['rights_id']) ||
        $_SESSION['rights_id'] < $minimumRightsID ||
        $_SESSION['rights_id'] > 3
    ) {
        http_response_code(403);
        exit('Nimaš dovoljenja za ogled te strani.');
    }
}
