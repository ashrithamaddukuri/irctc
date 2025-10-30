<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IRCTC Modern UI</title>  
    <style>
	body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background: white;
    color: navy;
}
.nav-links a {
    color: navy;
    margin: 0 10px;
    font-weight: bold;
}
.nav-links .login-btn {
    background: navy;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
}
.hero {
    position: relative;
    background: url('https://www.freepnglogos.com/uploads/train-png/train-png-clipart-best-web-clipart-4.png') no-repeat center center;
    background-size: cover; 
    height: 100vh; 
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.hero::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.3); 
}
.container {
    background: rgba(255, 255, 255, 0.8);
    width: 500px; 
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    position: relative;
    z-index: 1; 
}
.container h2 {
    color: navy;
    font-size: 22px;
    margin-bottom: 15px;
}
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 10px;
    text-align: left;
}
td {
    padding: 5px;
}
input, select {
    width: 100%;
    padding: 8px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
    outline: none;
}
.options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: start;
    margin: 10px 0;
}
.button-container {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}
.button {
    background-color: orange;
    border: none;
    padding: 10px 15px;
    font-size: 14px;
    font-weight: bold;
    color: white;
    cursor: pointer;
    border-radius: 5px;
}
.customer-info {
    background: rgba(255, 255, 255, 0.8);
    padding: 10px;
    border: 2px solid navy;
    border-radius: 8px;
    margin-top: 15px;
    font-size: 14px;
    text-align: center;
}
.customer-info p {
    margin: 5px 0;
}
.customer-info a {
    color: blue;
    text-decoration: none;
    font-weight: bold;
}
.customer-info .warning {
    color: red;
    font-weight: bold;
}
.services {
    text-align: center;
    padding: 30px 20px;
}
.service-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}
.service-item {
    text-align: center;
}
</style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <header>
    <div class="navbar">
        <img src="https://1000logos.net/wp-content/uploads/2022/02/IRCTC-logo.png" width='100px' alt="IRCTC Logo" class="logo">
        <div class="nav-links">
            <a href="ticket.php">Tickets</a>
            <a href="#">CHARTS / VACANCY</a>
            <a href="#">TRAINS</a>
            <a href="#">HOTELS</a>
            <a href="#">FLIGHTS</a>
            <a href="profile.php">Profile</a>
        </div>
    </div>
</header>
<section class="hero">
    <div class="container">
        <h2>BOOK TRAIN TICKET</h2>
        <form method="POST" enctype="multipart/form-data">
            <table><tr>
                    <td><input type="text" name="from" placeholder="From" required></td>
                    <td><input type="text" name="to" placeholder="To" required></td></tr>
                <tr><td><input type="date" name="date" required></td>
                    <td><select name="opt" required><option value="All Classes">All Classes</option>
                            <option value="General">General</option>
                            <option value="AC">AC</option>
                            <option value="Sleeper">Sleeper</option></select></td>
                </tr>
            </table>
            <div class="options">
                <label><input type="checkbox" name="pwd_concession"> Person With Disability Concession</label>
                <label><input type="checkbox" name="flexible_date"> Flexible With Date</label>
                <label><input type="checkbox" name="available_berth"> Train with Available Berth</label>
                <label><input type="checkbox" name="railway_pass"> Railway Pass Concession</label>
            </div>
            <div class="button-container">
                <button type="submit" name="submit" class="button">Search</button>
                <button type="button" class="button">Easy Booking on AskDISHA</button>
            </div>
        </form>
        <div class="customer-info">
            <p>Customers can use the enhanced interface for their IRCTC-related queries!!</p>
            <p><a href="https://equery.irctc.co.in" target="_blank">https://equery.irctc.co.in</a></p>
            <p><strong>Customer Care Numbers:</strong> 14646 / 08044647999 / 08035734999</p>
            <p class="warning"><strong>BEWARE OF FRAUDSTERS:</strong> Always download the official IRCTC Rail Connect App from the Google Play Store or Apple App Store only.</p>
        </div>
    </div>
</section>
<section class="services">
    <h2>Have you not found the right one?</h2>
    <p>Find a service suitable for you here.</p>
    <div class="service-container">
        <div class="service-item">
            <img src="https://icon-library.com/images/flights-icon/flights-icon-7.jpg" width='80px' height='80px' alt="Flights">
            <p>FLIGHTS</p>
        </div>
        <div class="service-item">
            <img src="https://cdn.dribbble.com/users/4031439/screenshots/10789004/media/4b07136e303947c2f2075b5b1995cf20.jpg" width='80px' height='80px' alt="Hotels">
            <p>HOTELS</p>
        </div>
        <div class="service-item">
            <img src="https://i.pinimg.com/originals/98/44/8d/98448d3953e95f8e6d6d9ebd43d28cc5.png" width='80px' height='80px' alt="E-Catering">
            <p>E-CATERING</p>
        </div>
        <div class="service-item">
            <img src="https://static.vecteezy.com/system/resources/previews/022/052/454/original/travel-bus-logo-template-with-white-background-suitable-for-your-design-need-logo-illustration-animation-etc-free-vector.jpg" width='80px' height='80px' alt="Bus">
            <p>BUS</p>
        </div>
        <div class="service-item">
            <img src="https://static.vecteezy.com/system/resources/previews/014/275/744/original/summer-holidays-design-labels-badges-emblem-illustration-vector.jpg" width='80px' height='80px' alt="Holiday Packages">
            <p>HOLIDAY PACKAGES</p>
        </div>
        <div class="service-item">
            <img src="https://static.vecteezy.com/system/resources/previews/018/859/280/original/train-rail-logo-symbol-flat-color-illustration-locomotive-vector.jpg" width='80px' height='80px' alt="Tourist Train">
            <p>TOURIST TRAIN</p>
        </div>
    </div>
</section>
<?php
if (isset($_POST['submit'])) {
    $email = $_SESSION['mail'];
    $from = $_POST['from'];
    $to = $_POST['to'];
    $date = $_POST['date'];
    $opt = $_POST['opt'];
    $conn = new mysqli('localhost', 'root', '', 'newdb');
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("INSERT INTO booking_data (mail, `from`, `to`, dat, opt) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $email, $from, $to, $date, $opt);
        $stmt->execute();
        echo "<script>alert('Booking Successfully Completed');</script>";
        $stmt->close();
        $conn->close();
        $_SESSION['from'] = $from; 
        $_SESSION['to'] = $to; 
        $_SESSION['date'] = $date; 
        $_SESSION['opt'] = $opt;
    }
}
?>
</body>
</html>
