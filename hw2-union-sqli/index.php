<?php
/**
 * index.php — Homework 2: Union Select Shop (Web, 250 pts, Medium-Hard)
 * Product search vulnerable to UNION-based SQL Injection (raw string concatenation,
 * no prepared statement — intentional for this challenge).
 */
$pdo = require __DIR__ . '/db.php';

$search = $_GET['q'] ?? '';
$results = [];
$error = null;

if ($search !== '') {
    $query = "SELECT id, name, price FROM products WHERE name LIKE '%$search%'";
    $stmt = $pdo->query($query);
    if ($stmt === false) {
        $error = 'SQL error: ' . implode(' | ', $pdo->errorInfo());
    } else {
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AHU Shop — Product Search</title>
<style>
  :root{--bg:#0b0f14;--panel:#121823;--border:#1f2a37;--text:#e6edf3;--muted:#8b98a5;--accent:#19e0c9;}
  *{box-sizing:border-box;}
  body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);
       font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,sans-serif;}
  header.nav{display:flex;align-items:center;justify-content:space-between;
       padding:16px 32px;border-bottom:1px solid var(--border);background:#0e141c;}
  .brand{font-weight:800;letter-spacing:.5px;color:var(--text);}
  .brand span{color:var(--accent);}
  header.nav nav a{color:var(--muted);text-decoration:none;margin-left:24px;font-size:13px;}
  main{max-width:640px;margin:0 auto;padding:60px 20px;}
  .badges{display:flex;gap:8px;margin-bottom:16px;}
  .badge{font-size:11px;padding:3px 10px;border-radius:999px;border:1px solid var(--border);color:var(--muted);}
  .badge.cat{color:var(--accent);border-color:var(--accent);}
  h2{color:var(--text);}
  form{display:flex;gap:8px;margin-bottom:24px;}
  input{flex:1;padding:10px 12px;border-radius:8px;border:1px solid var(--border);background:#0e141c;color:var(--text);}
  button{padding:10px 18px;border:none;border-radius:8px;background:var(--accent);color:#031815;font-weight:700;cursor:pointer;}
  .row{display:flex;justify-content:space-between;padding:12px;border:1px solid var(--border);border-radius:8px;margin-bottom:8px;background:var(--panel);}
  .err{background:#2a1418;border:1px solid #5a1f28;color:#ff9aa6;padding:10px 12px;border-radius:8px;font-size:12.5px;margin-bottom:16px;font-family:monospace;word-break:break-word;}
</style>
</head>
<body>
  <header class="nav">
    <div class="brand">AHU<span>Shop</span></div>
    <nav><a href="#">Catalog</a><a href="#">Cart</a><a href="#">Support</a></nav>
  </header>
  <main>
    <div class="badges">
      <span class="badge cat">Web</span>
      <span class="badge">Medium-Hard</span>
      <span class="badge">250 pts</span>
    </div>
    <h2>Search Products</h2>
    <form method="get">
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search for a product...">
      <button type="submit">Search</button>
    </form>
    <?php if ($error): ?>
      <div class="err"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($search !== ''): ?>
      <?php if (empty($results)): ?>
        <p style="color:var(--muted);">No products found.</p>
      <?php else: ?>
        <?php foreach ($results as $r): ?>
          <div class="row"><span><?= htmlspecialchars($r['name']) ?></span><span><?= htmlspecialchars($r['price']) ?></span></div>
        <?php endforeach; ?>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</body>
</html>
