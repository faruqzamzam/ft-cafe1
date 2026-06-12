<?php

$title = 'Dashboard';

ob_start();
?>


<?php

$content = ob_get_clean();

include 'layouts/main.php';