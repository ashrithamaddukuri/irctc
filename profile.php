<?php 
session_start(); 
if (!isset($_SESSION['mail'])) {  
    header("Location: index.php"); 
    exit(); 
} 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
</head> 
<body> 
<div style="text-align: center;">  
    <h3>Profile:</h3> 
        <p><strong>Email:</strong> <?php echo $_SESSION['mail']; ?></p> 
        <p><strong>Name:</strong> <?php echo $_SESSION['name']; ?></p> 
        <p><strong>Phone Number:</strong> <?php echo $_SESSION['ph_no']; ?></p> 
    <h3>uploaded pdf link</h3> 
    <?php 
$pdf="uploads/".$_SESSION['pdf']; 
if (file_exists($pdf)) { 
    echo "<a href='$pdf' target='_blank'>Adhaar Card</a>"; 
} else { 
    echo "<p>pdf file not found!</p>"; 
} 
?> 
    <h3>Uploaded Image:</h3> 
<?php
$imagePath = "uploads/" . $_SESSION['img'];  
if (file_exists($imagePath))  {
echo "<img src='$imagePath' alt='Uploaded Image' width='200px'>"; 
} else { 
echo "<p>Image file not found!</p>"; 
} 
?>  
</div>
</body> 
</html>