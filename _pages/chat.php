<?php
if (!isset($config->complete)) {
    return include $pages['setup'];
}

// The HTML5 client uses the existing server's WebSocket-compatible mobile protocol.
return include $pages['html5-chat'];
?>
