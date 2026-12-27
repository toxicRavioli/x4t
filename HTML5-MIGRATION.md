# HTML5 conversion

This branch is the in-progress HTML5 migration of the recovered x4t emulator.

## Current work

- The main chat route no longer embeds the Flash chat movie.
- A desktop-first HTML5 chat interface is added under `_pages/html5-chat.php`.
- The client uses the legacy server's existing WebSocket-compatible mobile transport and JSON packet representation; the server's XML command protocol remains in place.
- Chat messages and user names are rendered with DOM text nodes rather than injecting server-provided strings as HTML.
- The original PHP account/database layer is retained for compatibility.

## Deployment notes

The PHP site still requires the original MySQL schema and a supported PHP runtime with the required extensions. The separate `_server/server.php` process must be running and reachable on the configured chat port.

The legacy chat process speaks plain WebSocket over its configured TCP port; it does not terminate TLS itself. For an HTTPS website, put a WebSocket-aware TLS reverse proxy in front of that port and configure the client URL through the `X4T_WEBSOCKET_URL` constant in `_class/config.php` (for example, a `wss://chat.example.com/` endpoint). Do not expose the raw chat port publicly without firewalling and proxy controls.

## Not yet migrated

This is not a complete conversion yet. Trading, Doodle, legacy power previews, and remaining Flash-dependent interactions still need HTML5 replacements. The original server also needs protocol and security testing before public use. The upstream README explicitly warns that this recovered emulator is unsafe to expose publicly without security expertise.

## Compatibility

The project uses a legacy PHP/MySQL design and an old custom socket server. Test this branch in an isolated environment with a disposable database before using any real accounts or balances.
