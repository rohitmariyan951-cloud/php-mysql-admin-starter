<?php
declare(strict_types=1);

$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    exit('Copy config.example.php to config.php and import schema.sql first.');
}

$cfg = require $configPath;
$pdo = new PDO($cfg['dsn'], $cfg['user'], $cfg['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Handle create / toggle / delete actions safely with prepared statements
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'General');
        $status = in_array($_POST['status'] ?? '', ['Active', 'Pending', 'Archived'], true)
            ? $_POST['status'] : 'Pending';
        if ($title !== '') {
            $stmt = $pdo->prepare('INSERT INTO records (title, category, status) VALUES (:t, :c, :s)');
            $stmt->execute([':t' => $title, ':c' => $category, ':s' => $status]);
        }
    } elseif ($action === 'delete' && ctype_digit($_POST['id'] ?? '')) {
        $stmt = $pdo->prepare('DELETE FROM records WHERE id = :id');
        $stmt->execute([':id' => (int) $_POST['id']]);
    }
    header('Location: index.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM records WHERE title LIKE :q OR category LIKE :q ORDER BY updated_at DESC');
    $stmt->execute([':q' => '%' . $search . '%']);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query('SELECT * FROM records ORDER BY updated_at DESC')->fetchAll();
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Modernized PHP + MySQL Admin Panel</title>
  <style>
    body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#f8fafc;color:#0f172a;padding:2rem 1rem}
    .wrap{max-width:920px;margin:0 auto}
    h1{margin:0 0 .25rem;font-size:1.55rem}
    .sub{margin:0 0 1.4rem;color:#64748b;font-size:.9rem}
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:1.1rem;margin-bottom:1rem}
    form.inline{display:flex;flex-wrap:wrap;gap:.6rem}
    input,select,button{padding:.52rem .75rem;border-radius:8px;border:1px solid #cbd5e1;font-size:.88rem}
    button{background:#2f7fd4;color:#fff;border:0;font-weight:600;cursor:pointer}
    button.del{background:#ef4444;padding:.35rem .65rem;font-size:.78rem}
    table{width:100%;border-collapse:collapse;font-size:.88rem}
    th,td{text-align:left;padding:.62rem .5rem;border-bottom:1px solid #e2e8f0}
    th{font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;color:#64748b}
    .badge{display:inline-block;padding:.18rem .55rem;border-radius:999px;font-size:.74rem;font-weight:600}
    .Active{background:#d1fae5;color:#065f46}.Pending{background:#fef3c7;color:#92400e}.Archived{background:#e2e8f0;color:#475569}
  </style>
</head>
<body>
  <div class="wrap">
    <h1>Admin Panel — Modernized PHP &amp; MySQL Starter</h1>
    <p class="sub">PDO prepared statements · XSS-escaped output · Clean responsive table</p>

    <div class="card">
      <form class="inline" method="post">
        <input type="hidden" name="action" value="create" />
        <input name="title" placeholder="New record title..." required style="flex:1 1 220px" />
        <input name="category" placeholder="Category" value="Content" />
        <select name="status"><option>Active</option><option selected>Pending</option><option>Archived</option></select>
        <button type="submit">Add Record</button>
      </form>
    </div>

    <div class="card">
      <form class="inline" method="get" style="margin-bottom:.8rem">
        <input name="q" value="<?= e($search) ?>" placeholder="Search title or category..." style="flex:1 1 200px" />
        <button type="submit" style="background:#0f172a">Filter</button>
      </form>
      <table>
        <thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= (int) $r['id'] ?></td>
              <td><?= e($r['title']) ?></td>
              <td><?= e($r['category']) ?></td>
              <td><span class="badge <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
              <td>
                <form method="post" style="margin:0">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="id" value="<?= (int) $r['id'] ?>" />
                  <button class="del" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
