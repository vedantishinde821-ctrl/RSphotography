<?php
// Database connection details
$servername = "localhost";
$username = "root"; // तुमचा डेटाबेस वापरकर्तानाव
$password = ""; // तुमचा पासवर्ड
$dbname = "vedanti"; // तुमचा डेटाबेस नाव

// MySQL कनेक्शन स्थापित करा
$conn = new mysqli($servername, $username, $password, $dbname);

// कनेक्शन तपासा
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// फॉर्म सबमिट झाला आहे का ते तपासा
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // फॉर्म पासून डेटा प्राप्त करा आणि सुरक्षित बनवा
    $rating = isset($_POST['rating']) ? $conn->real_escape_string($_POST['rating']) : null;
    $feedback = isset($_POST['feedback']) ? $conn->real_escape_string($_POST['feedback']) : null;

    // जर दोन्ही फील्ड भरले असतील तर
    if ($rating && $feedback) {
        // SQL क्वेरी तयार करा
        $sql = "INSERT INTO feedback (rating, feedback) VALUES ('$rating', '$feedback')";

        // SQL क्वेरी रन करा आणि तपासा
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green; text-align: center;'>Feedback successfully submitted!</p>";
        } else {
            echo "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Please provide both rating and feedback.</p>";
    }
}

// कनेक्शन बंद करा
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Star Rating Feedback</title>
    <style>
        body {
            background-image: url('https://img.freepik.com/premium-photo/soft-light-pink-background-with-faint-white-shape-center_1174990-190419.jpg'); /* इथे तुझा image चा path दे */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 90vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            padding: 3rem;
        }
        .stars input {
            display: none;
        }
        .stars label {
            font-size: 4rem;
            color: grey;
            cursor: pointer;
            transition: color 0.2s;
        }
        .stars input:checked ~ label,
        .stars label:hover,
        .stars label:hover ~ label {
            color: gold;
        }
    </style>
</head>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About | Rohan Shinde Photography</title>
  <style>
    body {
      font-family: 'Helvetica Neue', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f0f0f0;
      color: #333;
    }
    header {
      background: #333;
      color: white;
      padding: 15px;
      text-align: center;
    }
    nav ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    nav ul li {
      display: inline;
      margin: 0 15px;
    }
    nav a {
      color: white;
      text-decoration: none;
    }
    .header-banner {
      background-image: url('your-banner-image.jpg');
      background-size: cover;
      background-position: center;
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.6);
    }
    .header-banner h1 {
      font-size: 4em;
    }
    .image-section {
      text-align: center;
      margin: 20px 0;
    }
    .image-section img {
      width: 200%;
      max-width: 1300px;
      height: 700px;
      border-radius: 10px;
    }
    .about-container {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .about-container h1 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #000;
    }
    .about-container p {
      font-size: 1.1em;
      line-height: 1.6;
    }
  </style>
</head>
<body>

  <header>
    <h1>Photography Portfolio</h1>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="Gallary.php">Gallery</a></li>
        <li><a href="About us.php">About</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="register.php">Registration</a></li>
        <li><a href="login.php"></a></li>
        <li><a href="Feedback.php">Feedback</a></li>
      </ul>
    </nav>
  </header>
<body>
<br>
<br>
<h1 style="color: black; text-align: center;">Rate your experience</h1>


<form action="Feedback.php" method="POST">
    <div class="stars">
        <input type="radio" id="star5" name="rating" value="5" />
        <label for="star5">&#9733;</label>

        <input type="radio" id="star4" name="rating" value="4" />
        <label for="star4">&#9733;</label>

        <input type="radio" id="star3" name="rating" value="3" />
        <label for="star3">&#9733;</label>

        <input type="radio" id="star2" name="rating" value="2" />
        <label for="star2">&#9733;</label>

        <input type="radio" id="star1" name="rating" value="1" />
        <label for="star1">&#9733;</label>
    </div>
    <br>
  <div style="text-align: center;">
    <textarea name="feedback" rows="7" cols="70" placeholder="Your Message" style="margin-top: 20px;"></textarea>
    <br><br>
    <b><button type="submit" style="padding: 10px 20px; font-size: 20px;">Submit</button></b>
  </div>
</form>

</body>
</html>
