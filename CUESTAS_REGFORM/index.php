<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <div class="form-container">
    <h2>Registration Form</h2>
    <form id="regForm" method="POST" action="Data.php">
      <label>First Name</label>
      <input type="text" id="fname" name="fname" required>

      <label>Middle Name (optional)</label>
      <input type="text" name="mname">

      <label>Family Name</label>
      <input type="text" name="lname" required>

      <label>Suffix (optional)</label>
      <input type="text" name="suffix">

      <label>Mobile Number</label>
      <input type="tel" name="mobile" pattern="[0-9]{11}" placeholder="e.g. 09123456789" required>

      <label>Section</label>
      <input type="text" name="section" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Technology</label>
      <select name="technology" required>
        <option value="">-- Select --</option>
        <option>Mechanical Engineering</option>
        <option>Electrical Engineering</option>
        <option>Electronics Engineering</option>
        <option>Computer Engineering</option>
      </select>

      <label>Batch</label>
      <select name="batch" required>
        <option value="">-- Select --</option>
        <option>33</option>
        <option>34</option>
        <option>35</option>
      </select>

      <label>School ID (20xx-xx-xxx)</label>
      <input type="text" name="schoolid" pattern="20[0-9]{2}-[0-9]{2}-[0-9]{3}" placeholder="2023-12-345" required>

      <button type="submit">Register</button>
    </form>
  </div>
  <script src="/assets/js/script.js"></script>
</body>
</html>