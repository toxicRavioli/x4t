<?php
// HTML5 chat shell. The existing PHP socket server and packet protocol are retained.
if (!isset($config->complete)) { return include $pages['setup']; }
if (!$core->auth || empty($core->user)) { return include $pages['profile']; }
if (empty($chat) || empty($chat[0]['id'])) { return include $pages['home']; }

$user = $core->user;
$owned = $mysql->fetch_array('select up.powerid, up.count, p.section, p.subid from userpowers up join powers p on p.id=up.powerid where up.userid=:uid;', array('uid' => $user['id']));
$powerTotals = array();
foreach ($owned as $power) {
    $section = 'p' . ((int) substr($power['section'], 1) + 4);
    if (!isset($powerTotals[$section])) $powerTotals[$section] = 0;
    $powerTotals[$section] += (int) $power['subid'] * max(1, (int) $power['count']);
}
$socketHost = isset($config->info['connect_ip']) ? $config->info['connect_ip'] : $config->info['server_ip'];
$socketPort = isset($config->info['server_pt']) ? $config->info['server_pt'] : $config->info['server_pt'];
$socketScheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'wss://' : 'ws://';
$payload = array(
    'socketUrl' => $socketScheme . $socketHost . ':' . (int) $socketPort . '/',
    'chatId' => (int) $chat[0]['id'],
    'room' => (string) $chat[0]['name'],
    'user' => array(
        'id' => (int) $user['id'],
        'username' => (string) $user['username'],
        'nickname' => (string) $user['username'],
        'avatar' => (string) $user['avatar'],
        'url' => (string) $user['url'],
        'k' => (string) $user['k']
    ),
    'powers' => $powerTotals
);
?>
<link rel="stylesheet" href="/cache/css/html5-chat.css">
<section class="x4t-app" data-x4t-chat>
  <header class="x4t-head"><div><div class="x4t-brand">x4t</div><div class="x4t-room">Room: <?php echo htmlspecialchars($chat[0]['name'], ENT_QUOTES, 'UTF-8'); ?></div></div><div class="x4t-status" data-state="offline">Starting…</div></header>
  <div class="x4t-layout">
    <main class="x4t-main">
      <nav class="x4t-tabs" aria-label="Chat conversations"></nav>
      <div class="x4t-messages" aria-live="polite"></div>
      <form class="x4t-compose"><input class="x4t-input" type="text" maxlength="500" autocomplete="off" placeholder="Write a message…" aria-label="Message"><button type="submit">Send</button></form>
    </main>
    <aside class="x4t-users"><h3>People <span class="x4t-count">0 online</span></h3><div class="x4t-users-list"></div></aside>
  </div>
</section>
<script type="application/json" id="x4t-chat-config"><?php echo json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?></script>
<script src="/cache/js/html5-chat.js" defer></script>
