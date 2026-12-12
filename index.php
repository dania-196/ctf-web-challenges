<?php
/**
 * Homework 1 — Cookie Trust Issues (Web, 75 pts, Easy-Medium)
 * Authorization is decided ENTIRELY by a client-side cookie the server trusts blindly.
 */
$FLAG = "ahu{cli3nt_s1de_trust_is_broken}";

if (!isset($_COOKIE['role'])) {
    setcookie('role', 'student', time() + 3600, '/');
    $role = 'student';
} else {
    $role = $_COOKIE['role'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Portal — AHU Systems</title>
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
  main{display:flex;align-items:center;justify-content:center;padding:60px 20px;}
  .card{background:var(--panel);border:1px solid var(--border);border-radius:12px;padding:32px;max-width:420px;width:100%;}
  .badges{display:flex;gap:8px;margin-bottom:16px;}
  .badge{font-size:11px;padding:3px 10px;border-radius:999px;border:1px solid var(--border);color:var(--muted);}
  .badge.cat{color:var(--accent);border-color:var(--accent);}
  h2{color:var(--text);margin-top:0;}
  .flag{background:#0e141c;border:1px solid var(--accent);color:var(--accent);padding:12px;border-radius:8px;font-family:monospace;margin-top:16px;}
  .locked{color:var(--muted);font-size:14px;}
</style>
</head>
<body>
  <header class="nav">
    <div class="brand">AHU<span>Systems</span></div>
    <nav><a href="#">Dashboard</a><a href="#">Docs</a><a href="#">Support</a></nav>
  </header>
  <main>
    <div class="card">
      <div class="badges">
        <span class="badge cat">Web</span>
        <span class="badge">Easy-Medium</span>
        <span class="badge">75 pts</span>
      </div>
      <h2>Student Portal</h2>
      <p style="color:var(--muted);">Your role: <b><?= htmlspecialchars($role) ?></b></p>
      <?php if ($role === 'admin'): ?>
        <div class="flag"><?= $FLAG ?></div>
      <?php else: ?>
        <p class="locked">Admin-only content is hidden from regular students.</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
