<?php
include("db.php");
 
$successMsg = "";
$errorMsg = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);
 
    if (!empty($name) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name','$email','$message')";
        if ($conn->query($sql) === TRUE) {
            $successMsg = "✅ Thank you! Your message has been sent successfully.";
        } else {
            $errorMsg = "❌ Error: " . $conn->error;
        }
    } else {
        $errorMsg = "⚠️ All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us - Rehan.Education</title>
<style>
body{margin:0;font-family:Arial,Helvetica,sans-serif;background:linear-gradient(135deg,#373B44,#4286f4);color:white;}
header{background:#111;padding:20px;text-align:center;position:sticky;top:0;}
header h1{margin:0;font-size:28px;color:#00ffcc;}
nav a{color:white;margin:0 15px;text-decoration:none;font-weight:bold;transition:0.3s;}
nav a:hover{color:#00ffcc;}
.container{padding:50px;max-width:700px;margin:auto;}
h2{font-size:32px;color:#00ffcc;margin-bottom:20px;text-align:center;}
form{background:#1a1a1a;padding:30px;border-radius:15px;box-shadow:0 5px 15px rgba(0,0,0,0.5);}
input,textarea{width:100%;padding:12px;margin:10px 0;border:none;border-radius:8px;font-size:15px;}
textarea{height:120px;resize:none;}
button{background:#00ffcc;color:#111;font-weight:bold;padding:12px 20px;border:none;border-radius:8px;cursor:pointer;transition:0.3s;}
button:hover{background:#00e6b8;}
.msg{margin:15px 0;padding:10px;border-radius:8px;}
.success{background:rgba(0,255,150,0.2);color:#00ffcc;}
.error{background:rgba(255,0,0,0.2);color:#ff8080;}
footer{text-align:center;padding:20px;background:#111;margin-top:50px;}
</style>
<script>
function goTo(page){ window.location.href = page; }
</script>
</head>
<body>
<header>
  <h1>Contact Us</h1>
  <nav>
    <a href="#" onclick="goTo('index.php')">Home</a>
    <a href="#" onclick="goTo('curriculum.php')">Curriculum</a>
    <a href="#" onclick="goTo('courses.php')">Courses</a>
    <a href="#" onclick="goTo('facilitators.php')">Facilitators</a>
    <a href="#" onclick="goTo('founder.php')">Founder’s Message</a>
    <a href="#" onclick="goTo('contact.php')">Contact</a>
  </nav>
</header>
 
<div class="container">
  <h2>Get in Touch</h2>
 
  <?php if($successMsg): ?>
    <div class="msg success"><?= $successMsg ?></div>
  <?php endif; ?>
 
  <?php if($errorMsg): ?>
    <div class="msg error"><?= $errorMsg ?></div>
  <?php endif; ?>
 
  <form method="POST" action="">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Write your message here..." required></textarea>
    <button type="submit">Send Message</button>
  </form>
 
  <div style="margin-top:30px;text-align:center;">
    <p><strong>📍 Address:</strong> Karachi, Pakistan</p>
    <p><strong>📞 Phone/WhatsApp:</strong> +44 7418 359852</p>
    <p><strong>✉️ Email:</strong> info@rehan.education</p>
  </div>
</div>
 
<footer>
  <p>🌐 Rehan.Education | Connect with us on Facebook, Instagram & Twitter/X</p>
</footer>
</body>
</html>
 
