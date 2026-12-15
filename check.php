<?php
// Diagnostic page: https://aapkadomain/check.php kholein, result mujhe bhejein. Kaam ke baad DELETE kar dein.
header('Content-Type: text/html; charset=utf-8');
$rows = [];
function r($k, $v, $ok = null) { global $rows; $rows[] = [$k, $v, $ok]; }
function ms($t) { return round((microtime(true) - $t) * 1000) . ' ms'; }
r('PHP version', PHP_VERSION, version_compare(PHP_VERSION, '7.4', '>='));
r('pdo_mysql', extension_loaded('pdo_mysql') ? 'loaded' : 'MISSING', extension_loaded('pdo_mysql'));
r('HTTPS', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') ? 'yes' : 'NO (camera/GPS ke liye https chahiye)', !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off');
$cfg = __DIR__ . '/config.php';
if (!is_file($cfg)) { r('config.php', 'NAHI MILI - upload karein', false); }
else {
    $raw = file_get_contents($cfg);
    r('config.php BOM/space before <?php', (substr($raw, 0, 5) === '<?php') ? 'clean' : 'GALAT - file <?php se pehle kuch hai', substr($raw, 0, 5) === '<?php');
    require $cfg;
    r('DB_HOST', DB_HOST, !preg_match('/X{2,}|localhost/i', DB_HOST) || DB_HOST != 'sqlXXX.infinityfree.com');
    r('DB_NAME', DB_NAME, stripos(DB_NAME, 'XXXX') === false);
    r('DB_USER', DB_USER, stripos(DB_USER, 'XXXX') === false);
    r('DB_PASS', DB_PASS === 'your-vpanel-password' ? 'abhi placeholder hai - asli password daalein' : 'set (' . strlen(DB_PASS) . ' chars)', DB_PASS !== 'your-vpanel-password');
    $t = microtime(true);
    try {
        $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 10]);
        r('Database connect', 'OK (' . ms($t) . ')', true);
        $t = microtime(true);
        $tb = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        r('Tables', implode(', ', $tb) ?: 'KOI NAHI - setup.php chalayein (' . ms($t) . ')', count($tb) >= 4);
        if (in_array('users', $tb)) {
            $st = $db->prepare('SELECT pass,role FROM users WHERE username=?'); $st->execute([ADMIN_USER]); $u = $st->fetch(PDO::FETCH_ASSOC);
            if (!$u) r('Admin "' . ADMIN_USER . '"', 'NAHI HAI - setup.php chalayein', false);
            else { $t = microtime(true); $ok = password_verify(ADMIN_PASS, $u['pass']); r('Admin password match (config ke ADMIN_PASS se)', ($ok ? 'OK' : 'MISMATCH - setup.php dobara chalayein') . ' (' . ms($t) . ')', $ok); }
        }
    } catch (Throwable $e) { r('Database connect', 'FAIL: ' . $e->getMessage() . ' (' . ms($t) . ')', false); }
}
$t = microtime(true); password_hash('x', PASSWORD_DEFAULT); r('Password hashing speed (server CPU)', ms($t), (microtime(true) - $t) < 1);
@mkdir(__DIR__ . '/uploads', 0755, true);
r('uploads folder writable', is_writable(__DIR__ . '/uploads') ? 'yes' : 'NO', is_writable(__DIR__ . '/uploads'));
r('Total check time', ms($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true)), null);
?><!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Check</title><style>body{font:15px system-ui;margin:14px}td{padding:6px 8px;border-bottom:1px solid #ddd;vertical-align:top}.o{color:#0a7d2c}.f{color:#c00;font-weight:700}pre{background:#f3f3f3;padding:8px;white-space:pre-wrap;word-break:break-all}input,button{padding:8px;margin:3px 0;font:inherit}</style>
<h3>Server check</h3><table>
<?php foreach ($rows as $x) echo '<tr><td>' . ($x[2] === null ? '•' : ($x[2] ? '<span class=o>✔</span>' : '<span class=f>✖</span>')) . '</td><td>' . htmlspecialchars($x[0]) . '</td><td>' . htmlspecialchars($x[1]) . '</td></tr>'; ?>
</table>
<h3>Browser se API test</h3>
<button onclick="T('api.php?a=status')">1) Status test</button><br>
<input id=u placeholder="User ID"> <input id=p placeholder="Password"> <button onclick="T('api.php?a=login',{username:u.value.trim(),password:p.value})">2) Login test</button>
<pre id=o>Result yahan dikhega...</pre>
<script>
async function T(url,body){o.textContent='wait...';const s=performance.now();try{const r=await fetch(url,{method:body?'POST':'GET',headers:{'Content-Type':'application/json'},body:body?JSON.stringify(body):undefined});const t=await r.text();o.textContent='HTTP '+r.status+' | '+Math.round(performance.now()-s)+' ms | '+r.headers.get('content-type')+'\n\n'+t.slice(0,500)}catch(e){o.textContent='FETCH ERROR: '+e+' ('+Math.round(performance.now()-s)+' ms)'}}
</script>
