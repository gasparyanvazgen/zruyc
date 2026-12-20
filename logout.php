<?php
require_once 'includes/auth.php';

// Մաքրում ենք սեսիան և վերադառնում գլխավոր էջ։
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;
