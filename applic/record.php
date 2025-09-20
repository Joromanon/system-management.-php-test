
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RECORD MANANGEMENT SYSTEM </title>
</head>
<body>
    <form action="record.php" method="POST">
        <h1>Employee's Data:</h1><br>
                <label>Full Name:</label><br>
                <input type="text" name="Name"><br>
                <label>Contact:</label><br>
                <input type="number" name="Contact"><br>
                <label>Nationality:</label><br>
                <input type="text" name="Nationality"><br>
                <label>District:</label><br>
                <input type=<input type="text" name="District"><br>
                <label>Position:</label><br>
                <input type="text" name="Position"><br>
                <label>Department:</label><br>
                  <input type="text" name="Department"><br>       
                <label>Salary:</label><br>
                <input type="number" name="Salary"><br>
                <label>Password:</label><br>
                  <input type="password" name="Password"><br>
                <button type="submit">Register Employee</button>
    </form>
    
</body>
</html>


<?php

$db_server= "localhost";
$db_user= "root";
$db_password= "";
$db_name = "Employeedb";
$conn= "";

$conn = mysqli_connect($db_server, $db_user, $db_password, $db_name);
if($conn){
    echo"you are connected successfully"  . "<br>";
}
else{
    echo "you are not connected";
}


$name= $_POST["Name"];
$contact= $_POST["Contact"];
$nationality= $_POST["Nationality"];
$district= $_POST["District"];
$position= $_POST["Position"];
$department= $_POST["Department"];
$salary= $_POST["Salary"];
$password= $_POST["Password"];
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql= "INSERT INTO employees ( Name, Contact, Nationality, District, Position, Department, Salary, Password) 
VALUES ('$name', '$contact', '$nationality', '$district', '$position', '$department', '$salary', '$hash')";
if ($sql) {
    echo "Employee registered Successfully" . "<br>";}
    mysqli_query($conn, $sql);
    $sql = "SELECT id, Name, Nationality, District, Position, Department, Salary, Password, Date FROM employees";
    $results = mysqli_query($conn, $sql);
    if (mysqli_num_rows($results) > 0) {
        $row = mysqli_fetch_assoc($results);
echo $row ["id"]. "<br>";
echo $row ["Name"]. "<br>";
echo $row ["Nationality"]. "<br>";
echo $row ["District"]. "<br>";
echo $row ["Position"]. "<br>";
echo $row ["Department"]. "<br>";
echo $row ["Salary"]. "<br>";
echo $row ["Password"]. "<br>";
echo $row ["Date"]. "<br>";
    }
else {
        echo "No results found.";
}

$sql = "UPDATE employees SET District = 'Kampala ' WHERE id=1 ";
    if ($conn->query($sql) ==TRUE) {
        echo "Data updated succesfully.". "<br>";
    }
    else {
        echo "Error in updating data. ".$conn->error;
    }

    $sql = "DELETE FROM employees WHERE id=31 ";
    if ($conn->query($sql) ==TRUE) {
        echo "Data deleted succesfully.". "<br>";
    }
    else {
        echo "Error in deleting data. ".$conn->error;
    }

    $stmt = $conn->prepare("INSERT INTO employees(Name, Contact, Nationality, District , Position, Department, Salary, Password) 
    VALUES (?,?,?,?,?,?,?,?,?) ");
    $stmt->bind_param("Mr",$name,$contact, $nationality,$district, $position, $department, $salary, $password);
    $name= "Natukunda James";
    $district= "Kanungu";
    $nationality= "Kenyan";
    $contact= "777774344";
    $position= "Delivary manager";
    $department= "store";
$salary= "40000";
$password= "manss";
    $stmt->execute();

    if($conn->error){
        echo "Error:" .$conn->error;
    }
mysqli_close($conn);
?>
