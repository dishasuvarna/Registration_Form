<?php
function c($k) { return htmlspecialchars(trim($_POST[$k] ?? ''), ENT_QUOTES, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: register.html'); exit; }
$rows = ['Full Name' => c('name'), 'Email' => c('email'), 'Phone' => c('phone'),
         'Date of Birth' => c('dob'), 'Gender' => c('gender'), 'Course' => c('course'),
         'Address' => nl2br(c('address'))];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Registration Successful</title>
<link rel="stylesheet" href="style.css"></head>
<body><div class="box">
  <h2>Registration Details</h2>
  <p class="ok">Registration submitted successfully!</p>
  <table><?php foreach ($rows as $k => $v) echo "<tr><th>$k</th><td>$v</td></tr>"; ?></table>
  <p><a href="register.html">&laquo; Back to form</a></p>
</div></body></html>
