<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
  <script src="plugins/jquery/jquery.min.js"></script>
  <script src="plugins/alert.js"></script>
</head>
<body>
<script>
  Swal.fire({
    title: 'Logout Berhasil',
    icon: 'success',
    timer: 1000,
    timerProgressBar: true,
    showConfirmButton: false
  }).then(() => {
    window.location = 'login.php';
  });
</script>
</body>
</html>