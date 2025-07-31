<?php include 'includes/db.php'; 

    
        try{
            $pdo = new PDO ('mysql:host = localhost;dbname=electromart','root','');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            die("Database Connection failed: ".$e->getMessage());
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
            $name = $_POST['FullName'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $phone = $_POST['phone'];
            $address = $_POST['address'];
            
            $zip = $_POST['zipCode'];

        }

        try {
            $stmt = $pdo->prepare("INSERT INTO electromart (name, email, password, phone, address, zip) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $password, $phone, $address, $zip]);
            
            $_SESSION['success'] = "Registration successful! Please login.";
            header("Location: login.html");
            exit();
        } catch (PDOException $e) {
            $_SESSION['error'] = "Registration failed: " . $e->getMessage();
        }
    

?>

