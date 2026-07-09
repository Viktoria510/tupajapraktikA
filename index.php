<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularz</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <h1>Formularz</h1>
    <form action="register.php" method="POST" class="form-container">
        
        <label for="fullname">Full Name</label>
        <input type="text" name="fullname" id="fullname">

        <label for="student_id">Student ID</label>
        <input type="text" name="student_id" id="student_id">

        <label for="email">Email</label>
        <input type="email" name="email" id="email">

        <label for="phone">Phone</label>
        <input type="tel" name="phone" id="phone">

        <label for="dob">Date of Birth</label>
        <input type="date" name="dob" id="dob">

        <label>Gender</label>
        <span class="radio-row">
            <input type="radio" name="gender" id="male" value="male">
            <label for="male">Male</label>
            <input type="radio" name="gender" id="female" value="female">
            <label for="female">Female</label>
        </span>

        <label for="department">Department</label>
        <select name="department" id="department">
            <option value="cs">Computer Science</option>
            <option value="it">Information Technology</option>
        </select>

        <label for="semester">Semester</label>
        <select name="semester" id="semester">
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
        </select>

        <label for="address">Address</label>
        <textarea name="address" id="address" rows="4"></textarea>

        <label for="password">Password</label>
        <input type="password" name="password" id="password">

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password">

        <button type="submit">Submit</button>
    </form>

</body>
</html>