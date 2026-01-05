<html>
<body bgcolor="pink"><center>
<h2>STUDENT DETAILS</h2>
<form action="" method="post" onsubmit="return fun()">
NAME:<input type="text" name="name" placeholder="ENTER NAME" id="name"><br><br>
ROLLNO:<input type="number" name="rollno"id="rollno"><br><br>
DOB:<input type="date" name="dob"id="dob"><br><br>
phone number:<input type="tel" name="phone"id="phone"><br><br>
Gender:
<input type="radio" name="gender" id="female" value="female">Female
<input type="radio" name="gender" id="male" value="Male">Male
<br><br>
Email : <input type="text" id="email" name="email"><br><br>
password:<input type="password" name="password" id="password"><br><br>
Course:
<select id="course">
<option value="bca">BCA</option>
<option value="mca">MCA</option>
</select>
<br><br>
Address:<textarea name="address" id="address"></textarea><br><br>
<input type="submit" name="submit" value="SUBMIT">
</form>
<script>
function fun()
{
let name=document.getElementById('name').value;
let email=document.getElementById('email').value;
let rollno=document.getElementById('rollno').value;
let dob=document.getElementById('dob').value;
let phone=document.getElementById('phone').value;
let gender1=document.getElementById('female').value;
let gender2=document.getElementById('male').value;
let password=document.getElementById('password').value;
let course=document.getElementById('course').value;
let address=document.getElementById('address').value;

if(!name || !rollno || !dob || !phone || !password || !address)
{
alert("ALL FIELD ARE REQUIRED");
return false;
}
const emailPattern=/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
if(!emailPattern.test(email))
{
alert("please enter a validate email address");
return false;
}
const phonePattern=/^[0-9]{10}$/;
if(!phonePattern.test(phone))
{
alert("please enter valid phone");
return false;
}
if(password.length<6)
{
alert("password must be at least 6 characters long");
return false;
}
else
{
alert("registration successfully!");
return true;
}
}
</script>
<?php
$conn = mysqli_connect("localhost", "root", "", "mca");

if (!$conn) {
    die("Connection failed!! " . mysqli_connect_error());
}

echo "Connected Successfully!";

/*$sql="create table form(name VARCHAR(30) PRIMARY KEY,
email VARCHAR(20) NOT NULL,
phone VARCHAR(12) NOT NULL)";
if(mysqli_query($conn,$sql))
{
echo "table created"; }
else 
{
echo "table not created".mysqli_error($conn);
}*/ 
if(isset($_POST['submit']))
{
    $name=$_POST["name"];
    $email=$_POST["email"];
    $phone=$_POST["phone"];


}
?>
</body>
</html>