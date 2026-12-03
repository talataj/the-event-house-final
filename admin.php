<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

header('Location: admindashboard.php');
exit;