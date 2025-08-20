<?php
class HomeSection
{
    private $conn;
    private $userId;
    public function __construct($conn, $userId)
    {
        $this->conn = $conn;
        $this->userId = $userId;
    }
    public function render()
    {
        ob_start();
        $conn = $this->conn;
        require_once __DIR__ . '/Product.php';
        $productManager = new Product($conn);
        // Fetch user name for dynamic greeting
        $displayName = 'Guest';
        if ($this->userId) {
            $stmt = $conn->prepare("SELECT First_Name FROM customer WHERE User_ID = :userId");
            $stmt->bindParam(':userId', $this->userId);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && !empty($row['First_Name'])) {
                $displayName = $row['First_Name'];
            } elseif (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
                $displayName = $_SESSION['username'];
            }
        }
        // Fetch products using Product class
        $products = $productManager->getAll();
        // Fetch tables dynamically from table_info (use Image_Path from DB)
        $rooms = [];
        $stmt = $conn->query("SELECT Table_ID, Capacity, Status, Image_Path FROM table_info ORDER BY Table_ID");
        $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
        <link rel="stylesheet" href="../assets/css/home.css">
        <section class="hero-section" aria-label="Welcome">
            <h1>Welcome, <?= htmlspecialchars($displayName) ?>!</h1>
            <p>
                <?= $displayName !== 'Guest' ? "We're glad to see you back at Mini Hotel & Restaurant." : "Welcome to Mini Hotel & Restaurant. Enjoy a cozy stay and delicious food!" ?>
                <br>Discover our best sellers, reserve a room, or order your favorite dishes below.
            </p>
        </section>
        <div class="products-container">
            <?php foreach ($products as $product): ?>
                <div class="menu-card">
                    <div class="product-image">
                        <img src="<?= !empty($product['Image_Path']) ? ('../' . htmlspecialchars($product['Image_Path'])) : '../assets/images/best seller.png' ?>" alt="<?= htmlspecialchars($product['Dish_Name']) ?>">
                    </div>
                    <div class="product-details">
                        <div class="product-name"> <?= htmlspecialchars($product['Dish_Name']) ?> </div>
                        <div class="product-category"> <?= htmlspecialchars($product['Category']) ?> </div>
                        <div class="price-container">
                            <span class="current-price">&#8369;<?= number_format($product['Price'], 2) ?></span>
                        </div>
                        <button class="add-to-cart-button menu-btn" aria-label="Add to cart">
                            <ion-icon name="cart-outline"></ion-icon> Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="room-types-grid">
            <?php foreach ($rooms as $room): ?>
                <div class="room-card">
                    <div class="room-image-col">
                        <img src="<?= !empty($room['Image_Path']) ? ('../' . htmlspecialchars($room['Image_Path'])) : '../assets/images/room interior.jpg' ?>" alt="<?= 'Table for ' . (int)$room['Capacity'] ?>" class="room-image">
                    </div>
                    <div class="room-details-col">
                        <div class="room-title"> <?= 'Table for ' . (int)$room['Capacity'] ?> </div>
                        <div class="room-capacity">Capacity: <?= (int)$room['Capacity'] ?> people</div>
                        <div class="room-availability <?= strtolower($room['Status']) ?>">
                            <?= htmlspecialchars($room['Status']) ?>
                        </div>
                        <button class="reserve-button menu-btn" aria-label="Reserve Room" <?= strtolower($room['Status']) !== 'available' ? 'disabled' : '' ?>>
                            <ion-icon name="calendar-outline"></ion-icon> Reserve
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
<?php
        return ob_get_clean();
    }
}
