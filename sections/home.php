            <?php
            require_once '../config/databaseConnector.php';
            require_once '../user_section/HomeSection.php';
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $userId = $_SESSION['user_id'] ?? null;
            $homeSection = new HomeSection($conn, $userId);
            echo $homeSection->render();
