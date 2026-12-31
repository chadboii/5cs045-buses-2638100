<?php
require __DIR__ . '/connect.php';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<h1>Buses</h1>
<div class="scroll">
<table>
    <tr>
    	<th>bus_name</th>
        <th>seats</th>
        <th>city_id</th>
    </tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        
        <td><?= htmlspecialchars((string) ($row['bus_name']), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string) ($row['seats']), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string) ($row['city_name']), ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= (int) $row['seats'] ?></td>
        <td><?= (int) $row['city_id'] ?></td>
        
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php if (!$rows): ?><p>No records found.</p><?php endif; ?>
</main>
</body>
</html>
