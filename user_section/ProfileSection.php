<?php
require_once __DIR__ . '/UserProfileManager.php';
require_once __DIR__ . '/Product.php';
class ProfileSection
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
        $userId = $this->userId;
        $username = isset($_SESSION["username"]) ? $_SESSION["username"] : "User";
        $initial = strtoupper(substr($username, 0, 1));
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $successMsg = '';
        $errorMsg = '';
        if (isset($_SESSION['profile_success'])) {
            $successMsg = $_SESSION['profile_success'];
            unset($_SESSION['profile_success']);
        }
        if (isset($_SESSION['profile_error'])) {
            $errorMsg = $_SESSION['profile_error'];
            unset($_SESSION['profile_error']);
        }
        $showBioModal = false;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo '<pre style="background:#fff;color:#000;">POST: ';
            print_r($_POST);
            echo '</pre>';
            echo '<pre style="background:#fff;color:#000;">USER_ID: ';
            var_dump($userId);
            echo '</pre>';
        }
        $profileManager = new UserProfileManager($conn);
        // --- Handle POST: Image Upload ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_image' && isset($_FILES['profile_image'])) {
            // If called via AJAX endpoint in sections/profile.php, it will return JSON and exit before rendering
            $uploadsDir = '../uploads/profile/';
            if (!file_exists($uploadsDir)) {
                mkdir($uploadsDir, 0755, true);
            }
            $targetFile = $uploadsDir . $userId . '.jpg';
            $imageFileType = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $check = getimagesize($_FILES['profile_image']['tmp_name']);
            if ($check === false) {
                $errorMsg = 'File is not an image.';
            } elseif ($_FILES['profile_image']['size'] > 5000000) {
                $errorMsg = 'Sorry, your file is too large.';
            } elseif (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                $errorMsg = 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.';
            } else {
                $tmpFile = $_FILES['profile_image']['tmp_name'];
                if ($imageFileType !== 'jpg' && $imageFileType !== 'jpeg') {
                    $image = null;
                    if ($imageFileType === 'png') {
                        $image = imagecreatefrompng($tmpFile);
                    } elseif ($imageFileType === 'gif') {
                        $image = imagecreatefromgif($tmpFile);
                    }
                    if ($image) {
                        imagejpeg($image, $targetFile, 90);
                        imagedestroy($image);
                    } else {
                        $errorMsg = 'Image conversion failed.';
                    }
                } else {
                    move_uploaded_file($tmpFile, $targetFile);
                }
                if (!$errorMsg) {
                    if (!$profileManager->updateImage($userId, $targetFile)) {
                        $errorMsg = 'DB Error: Could not update image.';
                    } else {
                        $successMsg = 'Profile image updated successfully!';
                    }
                }
            }
        }
        // --- Handle POST: Basic Info Update ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_basic_info') {
            $data = [
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'location' => trim($_POST['location'])
            ];
            if (!$profileManager->updateBasicInfo($userId, $data)) {
                $errorMsg = 'DB Error: Could not update basic info.';
            } else {
                $successMsg = 'Profile information updated successfully!';
            }
        }
        // --- Handle POST: Bio Update ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_bio') {
            $bio = trim($_POST['bio']);
            if (!$profileManager->updateBio($userId, $bio)) {
                $errorMsg = 'DB Error: Could not update bio.';
                $_SESSION['profile_error'] = $errorMsg;
                $showBioModal = true;
            } else {
                $successMsg = 'Bio updated successfully!';
                $_SESSION['profile_success'] = $successMsg;
                $userData['Bio'] = $bio;
            }
        }
        // --- Handle POST: Personal Info Update ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_personal_info') {
            $data = [
                'birth_date' => $_POST['birth_date'] ?: null,
                'gender' => $_POST['gender'] ?? null,
                'preferred_language' => $_POST['preferred_language'] ?? 'English'
            ];
            if (!$profileManager->updatePersonalInfo($userId, $data)) {
                $errorMsg = 'DB Error: Could not update personal info.';
            } else {
                $successMsg = 'Personal information updated successfully!';
            }
        }
        // --- Fetch latest user data after any update ---
        $userData = $profileManager->getUserData($userId);
        $hasCustomerRecord = ($userData && $userData['Customer_ID'] !== null);
        $profileImagePath = '../uploads/profile/' . $userId . '.jpg';
        $defaultImage = false;
        if (!file_exists($profileImagePath)) {
            $profileImagePath = '../uploads/profile/default.png';
            $defaultImage = true;
        }
        $avatarImage = null;
        if (!empty($userData['Profile_Image']) && file_exists($userData['Profile_Image'])) {
            $avatarImage = $userData['Profile_Image'];
        } elseif (file_exists($profileImagePath) && !$defaultImage) {
            $avatarImage = $profileImagePath;
        } else {
            $avatarImage = '../uploads/profile/default.png';
        }
?>
        <link rel="stylesheet" href="../assets/css/profile.css">
        <?php if ($successMsg): ?><div class="alert alert-success" style="margin: 16px; font-size: 1.1em;"> <?= htmlspecialchars($successMsg) ?> </div><?php endif; ?>
        <?php if ($errorMsg): ?><div class="alert alert-error" style="margin: 16px; font-size: 1.1em;"> <?= htmlspecialchars($errorMsg) ?> </div><?php endif; ?>
        <div class="main-content profile-main-content">
            <div class="profile-content">
                <!-- Left Column -->
                <div class="left-column">
                    <div class="menu-card profile-main">
                        <div class="profile-avatar" style="<?= $avatarImage ? "background-image: url('{$avatarImage}?v=" . time() . "')" : 'background-color: #F28F16;' ?>">
                            <?php if ($avatarImage === '../uploads/profile/default.png'): ?>
                                <span class="profile-initial" style="font-size:2em;color:#fff;font-weight:bold;background:rgba(3,115,63,0.7);border-radius:50%;width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                    <?= $initial ?>
                                </span>
                            <?php endif; ?>
                            <div class="edit-icon" onclick="openImageUploadModal()" aria-label="Edit profile image">
                                <ion-icon name="create-outline"></ion-icon>
                            </div>
                        </div>
                        <h2 class="profile-user-name">
                            <?= !empty($userData['First_Name']) ? $userData['First_Name'] . ' ' . $userData['Last_Name'] : $username ?>
                        </h2>
                        <div class="profile-role-badge">
                            <?= $username ?>
                        </div>
                        <!-- Show success/error message above the form if present -->
                        <?php if (!empty($successMsg)): ?>
                            <div class="alert alert-success" style="margin: 8px 0; font-size: 1em;"> <?= htmlspecialchars($successMsg) ?> </div>
                        <?php endif; ?>
                        <?php if (!empty($errorMsg)): ?>
                            <div class="alert alert-error" style="margin: 8px 0; font-size: 1em;"> <?= htmlspecialchars($errorMsg) ?> </div>
                        <?php endif; ?>
                        <!-- Bio display (not editable here) -->
                        <div style="color: #03733F; min-height: 32px; margin-bottom: 8px;">
                            <?php if (!empty($userData['Bio'])): ?>
                                <?= nl2br(htmlspecialchars($userData['Bio'])) ?>
                            <?php else: ?>
                                <span style="color: #888;">Bio - Describe Yourself</span>
                            <?php endif; ?>
                        </div>
                        <div style="margin: 16px 0;">
                            <button class="menu-btn btn-outline" style="margin-right: 8px;" type="button">+ Add Orders</button>
                            <button class="menu-btn" onclick="openEditBioModal()" type="button" aria-label="Edit bio">
                                <ion-icon name="create-outline"></ion-icon> Edit bio
                            </button>
                        </div>
                        <div class="profile-social">
                            <div class="social-icon"><ion-icon name="logo-facebook"></ion-icon></div>
                            <div class="social-icon"><ion-icon name="logo-twitter"></ion-icon></div>
                            <div class="social-icon"><ion-icon name="logo-instagram"></ion-icon></div>
                            <div class="social-icon"><ion-icon name="logo-linkedin"></ion-icon></div>
                        </div>
                    </div>
                    <div class="menu-card">
                        <div class="card-header">
                            <h3>Basic Information</h3>
                            <span onclick="openEditBasicInfoModal()" style="cursor:pointer;" aria-label="Edit basic info"><ion-icon name="create-outline"></ion-icon></span>
                        </div>
                        <div class="card-body">
                            <div class="info-group">
                                <div class="info-label">Full Name</div>
                                <div class="info-value">
                                    <?= !empty($userData['First_Name']) ? $userData['First_Name'] . ' ' . $userData['Last_Name'] : 'Not set' ?>
                                </div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Email Address</div>
                                <div class="info-value"><?= $userData['Email'] ?? 'Not set' ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Phone Number</div>
                                <div class="info-value"><?= $userData['Phone'] ?? 'Not set' ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Location</div>
                                <div class="info-value"><?= $userData['Location'] ?? 'Not set' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="menu-card">
                        <div class="card-header">
                            <h3>Personal Information</h3>
                            <span onclick="openEditPersonalInfoModal()" style="cursor:pointer;" aria-label="Edit personal info"><ion-icon name="create-outline"></ion-icon></span>
                        </div>
                        <div class="card-body">
                            <div class="info-group">
                                <div class="info-label">Birth Date</div>
                                <div class="info-value"><?= $userData['Birth_Date'] ?? 'Not set' ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Gender</div>
                                <div class="info-value"><?= $userData['Gender'] ?? 'Not set' ?></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Preferred Language</div>
                                <div class="info-value"><?= $userData['Preferred_Language'] ?? 'English' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Column -->
                <div class="right-column">
                    <div class="menu-card">
                        <div class="card-header">
                            <h3>Upcoming Reservations</h3>
                            <button class="menu-btn btn-outline" style="padding: 5px 10px; font-size: 12px;">View All</button>
                        </div>
                        <div class="card-body">
                            <p>No upcoming reservations found.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modals -->
        <div id="imageUploadModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="close-btn" onclick="closeImageUploadModal()">&times;</span>
                <div class="modal-header">
                    <h2>Update Profile Picture</h2>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_image">
                        <div class="form-group">
                            <label for="profile_image">Choose Image</label>
                            <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*" required>
                            <small style="display: block; margin-top: 5px; color: #666;">Max file size: 5MB. Supported formats: JPG, JPEG, PNG, GIF</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline" onclick="closeImageUploadModal()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="editBioModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="close-btn" onclick="closeEditBioModal()">&times;</span>
                <div class="modal-header">
                    <h2>Edit Bio</h2>
                </div>
                <div class="modal-body">
                    <!-- Show success/error message in the modal if present -->
                    <?php if (!empty($successMsg)): ?>
                        <div class="alert alert-success" style="margin: 8px 0; font-size: 1em;"> <?= htmlspecialchars($successMsg) ?> </div>
                    <?php endif; ?>
                    <?php if (!empty($errorMsg)): ?>
                        <div class="alert alert-error" style="margin: 8px 0; font-size: 1em;"> <?= htmlspecialchars($errorMsg) ?> </div>
                    <?php endif; ?>
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_bio">
                        <div class="form-group">
                            <label for="bio">Bio - Describe Yourself</label>
                            <textarea name="bio" id="bio" class="form-control" rows="5" maxlength="1000" style="resize:vertical;"><?= htmlspecialchars($userData['Bio'] ?? '') ?></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline" onclick="closeEditBioModal()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="basicInfoModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="close-btn" onclick="closeBasicInfoModal()">&times;</span>
                <div class="modal-header">
                    <h2>Edit Basic Information</h2>
                </div>
                <div class="modal-body">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_basic_info">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" value="<?= $userData['First_Name'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" value="<?= $userData['Last_Name'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= $userData['Email'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" name="phone" id="phone" class="form-control" value="<?= $userData['Phone'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" name="location" id="location" class="form-control" value="<?= $userData['Location'] ?? '' ?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline" onclick="closeBasicInfoModal()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="personalInfoModal" class="modal" style="display:none;">
            <div class="modal-content">
                <span class="close-btn" onclick="closePersonalInfoModal()">&times;</span>
                <div class="modal-header">
                    <h2>Edit Personal Information</h2>
                </div>
                <div class="modal-body">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="update_personal_info">
                        <div class="form-group">
                            <label for="birth_date">Birth Date</label>
                            <input type="date" name="birth_date" id="birth_date" class="form-control" value="<?= $userData['Birth_Date'] ?? '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select name="gender" id="gender" class="form-control">
                                <option value="">Select Gender</option>
                                <option value="Male" <?= ($userData['Gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= ($userData['Gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                                <option value="Other" <?= ($userData['Gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                                <option value="Prefer not to say" <?= ($userData['Gender'] ?? '') === 'Prefer not to say' ? 'selected' : '' ?>>Prefer not to say</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="preferred_language">Preferred Language</label>
                            <select name="preferred_language" id="preferred_language" class="form-control">
                                <option value="English" <?= ($userData['Preferred_Language'] ?? 'English') === 'English' ? 'selected' : '' ?>>English</option>
                                <option value="Spanish" <?= ($userData['Preferred_Language'] ?? '') === 'Spanish' ? 'selected' : '' ?>>Spanish</option>
                                <option value="French" <?= ($userData['Preferred_Language'] ?? '') === 'French' ? 'selected' : '' ?>>French</option>
                                <option value="German" <?= ($userData['Preferred_Language'] ?? '') === 'German' ? 'selected' : '' ?>>German</option>
                                <option value="Chinese" <?= ($userData['Preferred_Language'] ?? '') === 'Chinese' ? 'selected' : '' ?>>Chinese</option>
                                <option value="Japanese" <?= ($userData['Preferred_Language'] ?? '') === 'Japanese' ? 'selected' : '' ?>>Japanese</option>
                                <option value="Arabic" <?= ($userData['Preferred_Language'] ?? '') === 'Arabic' ? 'selected' : '' ?>>Arabic</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline" onclick="closePersonalInfoModal()">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
            // Upgrade forms to AJAX calls against sections/profile.php
            (function(){
                const basicForm = document.querySelector('#basicInfoModal form');
                if (basicForm) {
                    basicForm.addEventListener('submit', function(e){
                        e.preventDefault();
                        const fd = new FormData(basicForm);
                        fetch('../sections/profile.php', { method: 'POST', body: fd })
                          .then(r => r.json())
                          .then(data => {
                              if (data.success) { location.reload(); }
                              else alert(data.error || 'Failed to update info');
                          });
                    });
                }

                const personalForm = document.querySelector('#personalInfoModal form');
                if (personalForm) {
                    personalForm.addEventListener('submit', function(e){
                        e.preventDefault();
                        const fd = new FormData(personalForm);
                        fetch('../sections/profile.php', { method: 'POST', body: fd })
                          .then(r => r.json())
                          .then(data => {
                              if (data.success) { location.reload(); }
                              else alert(data.error || 'Failed to update info');
                          });
                    });
                }

                const bioForm = document.querySelector('#editBioModal form');
                if (bioForm) {
                    bioForm.addEventListener('submit', function(e){
                        e.preventDefault();
                        const fd = new FormData(bioForm);
                        fetch('../sections/profile.php', { method: 'POST', body: fd })
                          .then(r => r.json())
                          .then(data => {
                              if (data.success) { location.reload(); }
                              else alert(data.error || 'Failed to update bio');
                          });
                    });
                }

                // Image upload modal form
                const imageForm = document.querySelector('#imageUploadModal form');
                if (imageForm) {
                    imageForm.addEventListener('submit', function(e){
                        e.preventDefault();
                        const fd = new FormData(imageForm);
                        fetch('../sections/profile.php', { method: 'POST', body: fd })
                          .then(r => r.json())
                          .then(data => {
                              if (data.success) { location.reload(); }
                              else alert(data.error || 'Failed to upload image');
                          });
                    });
                }
            })();
            function openImageUploadModal() {
                document.getElementById('imageUploadModal').style.display = 'block';
            }

            function closeImageUploadModal() {
                document.getElementById('imageUploadModal').style.display = 'none';
            }

            function openEditBioModal() {
                document.getElementById('editBioModal').style.display = 'block';
            }

            function closeEditBioModal() {
                document.getElementById('editBioModal').style.display = 'none';
            }

            function openEditBasicInfoModal() {
                document.getElementById('basicInfoModal').style.display = 'block';
            }

            function closeBasicInfoModal() {
                document.getElementById('basicInfoModal').style.display = 'none';
            }

            function openEditPersonalInfoModal() {
                document.getElementById('personalInfoModal').style.display = 'block';
            }

            function closePersonalInfoModal() {
                document.getElementById('personalInfoModal').style.display = 'none';
            }
        </script>
        <?php if ($showBioModal): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    openEditBioModal();
                });
            </script>
        <?php endif; ?>
        <?php if (!empty($successMsg) || !empty($errorMsg)): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    <?php if (!empty($successMsg)): ?>
                        console.log('<?= addslashes($successMsg) ?>');
                    <?php endif; ?>
                    <?php if (!empty($errorMsg)): ?>
                        console.log('<?= addslashes($errorMsg) ?>');
                    <?php endif; ?>
                });
            </script>
        <?php endif; ?>
<?php
        return ob_get_clean();
    }
}
