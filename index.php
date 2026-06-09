<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    $showNavbar = true;
}

include __DIR__ . '/Private/ConnectionGreenshift.php';

include __DIR__ . '/inc/notifications/notifications.logic.inc.php';

$page = $_GET['page'] ?? 'general/homepage';

$page = ltrim($page, '/');
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greenshift</title>
    <link rel="icon" href="img/greenshift-logo.png">
    <script>
        (function () {
            var root = document.documentElement;
            var theme = "light";

            try {
                var storedTheme = localStorage.getItem("theme");
                if (storedTheme === "light" || storedTheme === "dark") {
                    theme = storedTheme;
                } else if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
                    theme = "dark";
                }
            } catch (e) {
                theme = "light";
            }

            root.setAttribute("data-theme", theme);
            root.style.colorScheme = theme;
        })();
    </script>
    <link rel="stylesheet" href="css/stylesheet.css">
</head>
<body>

<?php include __DIR__ . '/inc/notifications/notifications.view.inc.php'; ?>

<button id="theme-toggle-global"
        class="theme-toggle-global"
        type="button"
        aria-label="Toggle dark mode"
        aria-pressed="false">
    Dark mode
</button>

<?php
$file = __DIR__ . '/inc/' . $page . '.inc.php';

if (!file_exists($file)) {
    die('Page not found');
}

include $file;

if ($showNavbar) {
    include __DIR__ . '/inc/navbar.inc.php';
}
?>

<?php include __DIR__ . '/inc/notifications/notifications.js.inc.php'; ?>

<script>
    (function () {
        var root = document.documentElement;
        var button = document.getElementById("theme-toggle-global");
        var prefersDarkQuery = window.matchMedia ? window.matchMedia("(prefers-color-scheme: dark)") : null;

        function getStoredTheme() {
            try {
                var value = localStorage.getItem("theme");
                return value === "light" || value === "dark" ? value : null;
            } catch (e) {
                return null;
            }
        }

        function applyTheme(theme) {
            root.setAttribute("data-theme", theme);
            root.style.colorScheme = theme;

            if (!button) {
                return;
            }

            var isDark = theme === "dark";
            button.setAttribute("aria-pressed", isDark ? "true" : "false");
            button.textContent = isDark ? "Light mode" : "Dark mode";
        }

        applyTheme(getStoredTheme() || (prefersDarkQuery && prefersDarkQuery.matches ? "dark" : "light"));

        if (button) {
            button.addEventListener("click", function () {
                var nextTheme = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
                try {
                    localStorage.setItem("theme", nextTheme);
                } catch (e) {
                    // Ignore storage failures (private mode/restrictions)
                }
                applyTheme(nextTheme);
            });
        }

        if (prefersDarkQuery) {
            var handleSystemThemeChange = function (event) {
                if (getStoredTheme()) {
                    return;
                }
                applyTheme(event.matches ? "dark" : "light");
            };

            if (typeof prefersDarkQuery.addEventListener === "function") {
                prefersDarkQuery.addEventListener("change", handleSystemThemeChange);
            } else if (typeof prefersDarkQuery.addListener === "function") {
                prefersDarkQuery.addListener(handleSystemThemeChange);
            }
        }
    })();
</script>

<script src="https://apis.google.com/js/platform.js" async defer></script>

</body>
</html>
