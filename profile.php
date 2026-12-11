<?php
// Old static directory page. The professionals list now lives in
// professionals.php and is loaded from the database.
header('Location: professionals.php', true, 301);
exit;