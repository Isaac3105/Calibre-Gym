<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap_pages.php';
$session = new Session();

    require_once(__DIR__ . '/../api/dbConnection.php');
    require_once(__DIR__ . '/../api/user.php');
    require_once(__DIR__ . '/../includes/config.php');
    require_once(__DIR__ . '/../templates/common.tpl.php');
    require_once(__DIR__ . '/../templates/index.tpl.php');

        $db = getDatabaseConnection();
    $user = null;
    $profilePicture = "";
    $userRole = "";
    if (isset($_SESSION["user_id"])) {
        $userId = $_SESSION["user_id"];
        $user = getUserById($db, $userId);
        $profilePicture = !empty($user["photo_path"]) ? USER_PHOTOS_WEB_DIR . ltrim($user["photo_path"], '/') : ltw_web_asset('images/profilePlaceholder.png');
        $userRole = $user["role"] ?? "";
    }

    drawHtmlHead('Calibre Gymnasium', ['css/pages/homepage.css'], 'en', static function (): void { ?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const popUp = document.getElementById("plan-pop-up");
        
        const planForms = document.querySelectorAll("#pricing form");

        planForms.forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                const formData = new FormData(this);

                fetch(this.action, {
                    method: this.method,
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        popUp.showModal();
                    } else {
                        console.error("Server error during submission.");
                    }
                })
                .catch(error => {
                    console.error("Fetch error:", error);
                });
            });
        });

        popUp.addEventListener('click', () => {
            popUp.close();
        });
    });
    </script>
<?php });
drawPageStart('', $profilePicture, $userRole);
?>

<?php drawHomepage(); ?>

<?php drawPageEnd(); ?>