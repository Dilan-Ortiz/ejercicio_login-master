<?php
session_start();

unset($_session['code']);
unset($_session['user']);

session_destroy();
session_write_close();

header("location:index.html");
exit();
?>