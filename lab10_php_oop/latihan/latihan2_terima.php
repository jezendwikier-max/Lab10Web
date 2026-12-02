<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../form_input.php");
    exit;
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6">
<?php foreach ($_POST as $key => $value):
    if ($key === "pass") $value = "(disembunyikan)";
    if (is_array($value)) $value = implode(", ", array_filter($value, "is_string"));
?>
<tr><th><?= e($key) ?></th><td><?= nl2br(e($value)) ?></td></tr>
<?php endforeach; ?>
</table>
<p><a href="../form_input.php">Kembali</a></p>
</body>
</html>
