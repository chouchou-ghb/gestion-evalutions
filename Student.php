<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
</head>
<body>
    <h1>Student Information</h1>
    <p>Please enter your academic Information.</p>
    <form action="specialization.php" 
    method="POST">
      <label>Full Name:</label> 
      <input type="texte"
      name="fullname" placeholder="Enter your name">
      <br></br>
      <label>University:</label>
      <input type="text" 
      name="fulluniversity" placeholder="Enter your university">
      <br></br>
      <label>Current Specialisation:</label>
      <input type="text" name="Current_Specialisation"
      placeholder=" Your current field">
      <br></br>
<label>Academic Average:</label>
<input type="number" 
name="average" step="0.01" min="0"
max="20" 
placeholder="Enter your academic average">
<br></br>
<label>Prefered Specialization:</label>
<input type="text"
name="prefered specialization"
placeholder="Your prefered specialization" required>
<br></br>
    <button type="submit">Next</button>

</form>   
</body>
</html>