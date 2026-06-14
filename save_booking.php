<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $destination = $_POST['country'];
    
    // Handle both single and multiple place selections
    if(isset($_POST['place'])){
        if(is_array($_POST['place'])){
            $places = implode(", ", $_POST['place']);
        } else {
            $places = $_POST['place'];
        }
    } else {
        $places = "";
    }
    
    $date = $_POST['date'];
    $people = $_POST['people'];
    $message = $places;

    // SAVE TO DATABASE
    $stmt = $conn->prepare("INSERT INTO bookings (name,email,phone,destination,date,people,message) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssss",$name,$email,$phone,$destination,$date,$people,$message);

    if($stmt->execute()){

        // WHATSAPP MESSAGE
        $msg = urlencode("Hello SmartZone Tanzania Safari,
Name: $name
Email: $email
Phone: $phone
Destination: $destination
Places: $places
Number of People: $people
Date: $date");

?>
<!DOCTYPE html>
<html>
<head>
<title>Booking Success</title>
<style>
body{
    font-family: Arial;
    text-align:center;
    padding-top:100px;
    background:#f4f4f4;
}
.container{
    max-width: 600px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}
.btn{
    padding:15px 25px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    font-size:18px;
    cursor:pointer;
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
}
.btn:hover{
    background: darkgreen;
}
</style>
</head>
<body>

<div class="container">
<h2>✅ Booking Successful!</h2>
<p>Your booking has been saved. Click below to complete the process via WhatsApp.</p>

<a href="https://api.whatsapp.com/send?phone=255777130529&text=<?php echo $msg; ?>" target="_blank" class="btn">
    Continue to WhatsApp
</a>

<p style="margin-top: 30px; color: #666; font-size: 14px;">
    If you have any questions, contact us at: <strong>+255 777 130 529</strong>
</p>
</div>

</body>
</html>

<?php
    } else {
        echo "ERROR: ".$stmt->error;
    }
} else {
    echo "Invalid request method";
}
?>
