<?php
session_start();
unset($_SESSION['rl']);
echo 'Session rate limit cleared. <a href="/kk/contact.php">Go to contact form</a>';
