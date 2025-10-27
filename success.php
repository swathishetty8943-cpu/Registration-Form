<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $gender = htmlspecialchars($_POST['gender']);
    $dob = htmlspecialchars($_POST['dob']);
    $course = htmlspecialchars($_POST['course']);

    echo "
    <body style='font-family:Poppins, sans-serif; background:linear-gradient(135deg,#a1c4fd,#c2e9fb); display:flex; justify-content:center; align-items:center; height:100vh;'>
        <div style='background:white; padding:25px 30px; border-radius:10px; width:360px; box-shadow:0 4px 20px rgba(0,0,0,0.1);'>
            <h2 style='text-align:center; color:#333;'>Registration Successful 🎉</h2>
            <hr style='margin:10px 0; border:none; border-top:2px solid #eee;'>
            <p><strong>Full Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Gender:</strong> $gender</p>
            <p><strong>Date of Birth:</strong> $dob</p>
            <p><strong>Course:</strong> $course</p>
            <div style='text-align:center; margin-top:15px;'>
                <a href='index.html' style='text-decoration:none; background:linear-gradient(90deg,#89f7fe,#66a6ff); color:white; padding:8px 12px; border-radius:6px;'>Go Back</a>
            </div>
        </div>
    </body>
    ";
} else {
    echo "<p style='color:red;'>Invalid Access</p>";
}
?>
