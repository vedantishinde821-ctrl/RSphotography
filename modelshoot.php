<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>Book your unforgettable memories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://images.pexels.com/photos/255379/pexels-photo-255379.jpeg?cs=srgb&dl=pexels-padrinan-255379.jpg&fm=jpg'); /* इथे तुमच्या background image चा URL द्या */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 40px;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9); /* थोडी transparency दिली आहे */
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #28a745;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <u><h2>Book your unforgettable memories</h2></u>
    <form action="book.php" method="POST">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone NO:</label>
        <input type="tel" id="phone" name="phone" required>

        <label for="message">Your Message:</label>
        <input type="text" id="message" name="message" required>

        <button type="submit">BOOK NOW</button>
    </form>
</div>

</body>
</html>
