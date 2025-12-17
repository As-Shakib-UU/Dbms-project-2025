<?php

session_start();

$_SESSION['test'] = 'Working';

echo session_id() . '<br>';

print_r($_SESSION);

?>