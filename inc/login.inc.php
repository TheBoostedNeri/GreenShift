<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

$googleClientId = trim((string) (getenv('GOOGLE_CLIENT_ID') ?: (defined('GOOGLE_CLIENT_ID') ? GOOGLE_CLIENT_ID : '')));
$discordClientId = trim((string) (getenv('DISCORD_CLIENT_ID') ?: (defined('DISCORD_CLIENT_ID') ? DISCORD_CLIENT_ID : '')));
$discordClientSecret = trim((string) (getenv('DISCORD_CLIENT_SECRET') ?: (defined('DISCORD_CLIENT_SECRET') ? DISCORD_CLIENT_SECRET : '')));
$discordRedirectUri = trim((string) (getenv('DISCORD_REDIRECT_URI') ?: (defined('DISCORD_REDIRECT_URI') ? DISCORD_REDIRECT_URI : '')));
$discordReady = $discordClientId !== '' && $discordClientSecret !== '' && $discordRedirectUri !== '';
$googleError = trim((string) ($_GET['google_error'] ?? ''));
$discordError = trim((string) ($_GET['discord_error'] ?? ''));
?>

<link rel="stylesheet" href="../css/stylesheet.css">

<div class="auth-container card">
    <h2 class="auth-title">Login</h2>

    <?php if (!empty($_SESSION['login_error'])): ?>
        <div class="auth-error">
            <?= htmlspecialchars($_SESSION['login_error']); ?>
        </div>
        <?php unset($_SESSION['login_error']); ?>
    <?php endif; ?>
    <?php if ($googleError !== ''): ?>
        <div class="auth-error">
            <?= htmlspecialchars($googleError); ?>
        </div>
    <?php endif; ?>
    <?php if ($discordError !== ''): ?>
        <div class="auth-error">
            <?= htmlspecialchars($discordError); ?>
        </div>
    <?php endif; ?>

    <form action="php/login.php" method="POST" class="auth-form" autocomplete="off" >

        <div class="form-group">
            <label for="role">Select Role</label>
            <select name="role" id="role" required>
                <option value="admin">Admin</option>
                <option value="instructor">Instructor</option>
                <option value="student">Student</option>
            </select>
        </div>

        <div class="form-group">
            <label for="identifier">Email</label>
            <input type="email" name="identifier" id="identifier" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="auth-btn">Login</button>
    </form>

    <?php if ($googleClientId !== ''): ?>
        <div class="auth-divider"><span>or continue with Google</span></div>
        <div class="google-signin-shell">
            <div id="googleSignInButton" class="google-signin-wrapper"></div>
        </div>
    <?php else: ?>
        <p class="auth-hint">Google Sign-In is not configured. Set <code>GOOGLE_CLIENT_ID</code> on the server.</p>
    <?php endif; ?>

    <?php if ($discordReady): ?>
        <div class="auth-divider"><span>or continue with Discord</span></div>
        <div class="discord-signin-shell">
            <button type="button" id="discordSignInButton" class="discord-signin-btn" aria-label="Continue with Discord">
                <span class="discord-signin-logo" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20.317 4.369A19.791 19.791 0 0016.885 3c-.149.268-.314.627-.43.908a18.27 18.27 0 00-8.91 0 9.76 9.76 0 00-.438-.908 19.736 19.736 0 00-3.432 1.37C1.533 7.545.89 10.64 1.18 13.694a19.9 19.9 0 006.041 3.07c.49-.668.928-1.373 1.305-2.11-.718-.27-1.404-.608-2.047-1.006.171-.125.338-.256.5-.39a13.997 13.997 0 0012.042 0c.163.134.33.265.5.39a10.09 10.09 0 01-2.052 1.007c.377.736.815 1.441 1.305 2.11a19.86 19.86 0 006.04-3.07c.364-3.522-.623-6.59-3.497-9.325zM9.545 12.635c-.987 0-1.8-.905-1.8-2.02 0-1.116.796-2.02 1.8-2.02 1.012 0 1.816.913 1.8 2.02 0 1.115-.796 2.02-1.8 2.02zm4.91 0c-.987 0-1.8-.905-1.8-2.02 0-1.116.796-2.02 1.8-2.02 1.012 0 1.816.913 1.8 2.02 0 1.115-.796 2.02-1.8 2.02z"/>
                    </svg>
                </span>
                <span>Continue with Discord</span>
            </button>
        </div>
    <?php else: ?>
        <p class="auth-hint">Discord Sign-In is not configured. Set <code>DISCORD_CLIENT_ID</code>, <code>DISCORD_CLIENT_SECRET</code>, and <code>DISCORD_REDIRECT_URI</code>.</p>
    <?php endif; ?>

</div>

<?php if ($googleClientId !== ''): ?>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        (function () {
            const roleEl = document.getElementById('role');
            const redirectUrl = "index.php?page=login";
            const googleButtonEl = document.getElementById("googleSignInButton");

            function handleGoogleCredential(response) {
                const selectedRole = roleEl ? roleEl.value : "";

                fetch("php/google_signin.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    credentials: "same-origin",
                    body: JSON.stringify({
                        credential: response.credential,
                        role: selectedRole
                    })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.success && data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    const message = data && data.message ? data.message : "Google sign-in failed.";
                    window.location.href = redirectUrl + "&google_error=" + encodeURIComponent(message);
                })
                .catch(function () {
                    window.location.href = redirectUrl + "&google_error=" + encodeURIComponent("Google sign-in failed.");
                });
            }

            function currentGoogleTheme() {
                const isDark = document.documentElement.getAttribute("data-theme") === "dark";
                return isDark ? "filled_black" : "outline";
            }

            function renderGoogleButton() {
                if (!googleButtonEl || !window.google || !window.google.accounts || !window.google.accounts.id) {
                    return;
                }

                googleButtonEl.innerHTML = "";
                window.google.accounts.id.renderButton(
                    googleButtonEl,
                    {
                        theme: currentGoogleTheme(),
                        size: "large",
                        shape: "pill",
                        text: "continue_with",
                        logo_alignment: "left",
                        width: 340
                    }
                );
            }

            window.addEventListener("load", function () {
                if (!window.google || !window.google.accounts || !window.google.accounts.id) {
                    return;
                }

                window.google.accounts.id.initialize({
                    client_id: "<?= htmlspecialchars($googleClientId, ENT_QUOTES, 'UTF-8') ?>",
                    callback: handleGoogleCredential,
                    auto_select: false
                });

                renderGoogleButton();

                const observer = new MutationObserver(function () {
                    renderGoogleButton();
                });

                observer.observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ["data-theme"]
                });
            });
        })();
    </script>
<?php endif; ?>

<?php if ($discordReady): ?>
    <script>
        (function () {
            const roleEl = document.getElementById("role");
            const discordBtn = document.getElementById("discordSignInButton");
            const redirectUrl = "index.php?page=login";

            function startDiscordLogin() {
                const selectedRole = roleEl ? roleEl.value : "";
                if (!selectedRole) {
                    window.location.href = redirectUrl + "&discord_error=" + encodeURIComponent("Please select a role first.");
                    return;
                }

                window.location.href = "php/discord_start.php?role=" + encodeURIComponent(selectedRole);
            }

            if (discordBtn) {
                discordBtn.addEventListener("click", startDiscordLogin);
            }
        })();
    </script>
<?php endif; ?>
