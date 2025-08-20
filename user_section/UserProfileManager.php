<?php
class UserProfileManager
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getUserData($userId)
    {
        $stmt = $this->conn->prepare("SELECT u.*, c.* FROM users u LEFT JOIN customer c ON u.User_ID = c.User_ID WHERE u.User_ID = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateImage($userId, $imgPath)
    {
        $stmt = $this->conn->prepare("UPDATE customer SET Profile_Image = :img WHERE User_ID = :userId");
        $stmt->bindParam(':img', $imgPath);
        $stmt->bindParam(':userId', $userId);
        return $stmt->execute();
    }

    public function updateBasicInfo($userId, $data)
    {
        $stmt = $this->conn->prepare("SELECT Customer_ID FROM customer WHERE User_ID = :userId");
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        if ($stmt->fetch()) {
            $stmt = $this->conn->prepare("UPDATE customer SET First_Name = :firstName, Last_Name = :lastName, Email = :email, Phone = :phone, Location = :location WHERE User_ID = :userId");
        } else {
            $stmt = $this->conn->prepare("INSERT INTO customer (First_Name, Last_Name, Email, Phone, Location, User_ID) VALUES (:firstName, :lastName, :email, :phone, :location, :userId)");
        }
        $stmt->bindParam(':firstName', $data['first_name']);
        $stmt->bindParam(':lastName', $data['last_name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':location', $data['location']);
        $stmt->bindParam(':userId', $userId);
        return $stmt->execute();
    }

    public function updateBio($userId, $bio)
    {
        $stmt = $this->conn->prepare("UPDATE customer SET Bio = :bio WHERE User_ID = :userId");
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':userId', $userId);
        return $stmt->execute();
    }

    public function updatePersonalInfo($userId, $data)
    {
        $stmt = $this->conn->prepare("UPDATE customer SET Birth_Date = :birthDate, Gender = :gender, Preferred_Language = :language WHERE User_ID = :userId");
        $stmt->bindParam(':birthDate', $data['birth_date']);
        $stmt->bindParam(':gender', $data['gender']);
        $stmt->bindParam(':language', $data['preferred_language']);
        $stmt->bindParam(':userId', $userId);
        return $stmt->execute();
    }
}
