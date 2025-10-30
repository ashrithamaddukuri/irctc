<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>IRCTC Registration</title> 
    <style> 
        .content {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    height: 100%;
    width: 100%;
    padding: 20px;
    margin: 30px auto;
    text-align: center;
}
.form {
            text-align: center;
        }
        .form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
</style> 
</head> 
<body> 
<div class="header" style="display: flex; align-items: center; justify-content: center; gap: 20px; margin-top: 20px;">
    <img src="https://1000logos.net/wp-content/uploads/2022/02/IRCTC-logo.png" width="100px" alt="IRCTC Logo" class="logo">
    <h1>IRCTC Registration</h1>
</div>
    <div class="content"> 
    <form method="POST" enctype="multipart/form-data"> 
        <label>Email</label> <input type="email" name="mail" required> <br><br> 
        <label>Name</label> <input type="text" name="name" required> <br><br> 
        <label>Phone number</label> <input type="text" name="ph_no" required> <br><br> 
        <label>Adhaar Card</label> <input type="file" accept="application/pdf" name="pdf" > <br><br> 
        <label>Profile photo</label> <input type="file" accept="image/*" name="imgs" required> <br><br>  
        <input type="submit" name="sb"> 
    </form>  
</div>
<?php  
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $mail = $_POST['mail']; 
    $name = $_POST['name'];  
    $ph_no = $_POST['ph_no']; 
    $pdf=$_FILES['pdf']['name']; 
    $tmp_pdf=$_FILES['pdf']['tmp_name']; 
    $img = $_FILES['imgs']['name']; 
    $tmp_name = $_FILES['imgs']['tmp_name']; 
    // Check if the uploads directory exists, if not create it 
    if(!is_dir('uploads')) { 
        mkdir('uploads', 0755, true); 
    } 
    // Generate a unique name for the image to avoid conflicts (optional) 
    $uniqueName = uniqid() . '_' . $img; 
    $uniquePdf=uniqid().'_'.$pdf; 
    // Move the uploaded file to the "uploads" folder with a unique name 
    move_uploaded_file($tmp_name, "uploads/" . $uniqueName); 
    move_uploaded_file($tmp_pdf,"uploads/".$uniquePdf); 
    // Insert data into the database 
    $conn = new mysqli('localhost', 'root', '', 'newdb'); 
    if ($conn->connect_error) { 
        die('Connection Failed: ' . $conn->connect_error); 
    } else { 
        $stmt = $conn->prepare("INSERT INTO login_data (email, name,  ph_number, mage,pdf) VALUES (?, ?, ?, ?, ?)"); 
        $stmt->bind_param("sssss", $mail, $name,  $ph_no, $uniqueName,$uniquePdf); // Use $uniqueName 
        $stmt->execute(); 
        echo "Registration is success 
        fully completed...."; 
        $stmt->close(); 
        $conn->close(); 
 
        // Start a session and store data for later use 
        session_start(); 
        $_SESSION['mail'] = $mail; 
        $_SESSION['name'] = $name; 
        $_SESSION['ph_no'] = $ph_no; 
        $_SESSION['img'] = $uniqueName; // Store the unique name of the uploaded image 
        $_SESSION['pdf']=$uniquePdf;  
        header("Location: index1.php");  
        exit(); 
    } 
} 
?>