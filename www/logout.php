<?php
require 'config.php';

// Svuoto la sessione e la distruggo
session_unset();
session_destroy();

header('Location: login.php');
exit;
