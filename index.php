
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <link rel="stylesheet" href="css/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</head>

<body>

<div class="container">

    <h1>Student Registration Form</h1>
    <p>Enter your details to register</p>

    <form action="display.php" method="POST" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="name" id="name" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" id="phone"
               pattern="[0-9]{10}" maxlength="10" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" id="dob" required>

        <label>Gender</label>
        <select name="gender" id="gender" required>
            <option value="">Select Gender</option>
            <option value="Female">Female</option>
            <option value="Male">Male</option>
            <option value="Other">Other</option>
        </select>

        <label>Select Course</label>
        <select name="course" id="course" required>
            <option value="">Select Course</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Science">Information Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
        </select>

        <label>Address</label>
        <textarea name="address" id="address" required></textarea>

        <button type="submit">Submit Registration</button>

    </form>

</div>

</body>
</html>
