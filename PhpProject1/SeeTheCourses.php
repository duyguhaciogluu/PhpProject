<!DOCTYPE html>
<html>
    <head>
    <title>All Courses</title>
</head>
<body>
    <p>List of SSN and the name of instructor<br>i1=Emine Ekin</br>i2=Caglar Aksezer
   <br>i3=Ozlem Inanc</br>i4=Elif Suyuk Makakli
   <br>i5=Banu Inanc Uyan Dur</br>i6=Olcay Yildiz
   <br>i7=instructor7</br>i8=instructor8
   <br>i9=Şirin Özlem</br></p>
    
    
<form method="POST" action="">        
<input type="text" name="ssn"> 
    <input type="submit"/> 
</form>
        
    <?php   
    #if(isset($ssn)){
    include 'connect.php';
    #$myValue = $_POST['myKey'] ?? 'default value';
    $ssn = $_POST['ssn'] ?? 'default value';
    #$query="select iname from instructor where ssn=$ssn";
    $query = "SELECT c.courseCode,c.courseName FROM instructor i,sectionn s, course c WHERE c.courseCode=s.courseCode and s.issn=i.ssn and ssn='$ssn' ";
    $result = mysqli_query($conn, $query);
    $num = mysqli_num_rows($result);
    mysqli_close($conn);?>
        
        <h4>Instructors of University</h4>
    <table border="2" cellspacing="2" cellpadding="2">
        <tr>
            <th>Course Code</th>
            <th>Course name</th>
        </tr>
        
   <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $courseCode = $row["courseCode"];
            $courseName = $row["courseName"];
       
            echo"<tr>"
            . "<td>$courseCode</td>"
            . "<td>$courseName</td>"
            . "</tr>";
        }
        ?>

    </table>

    <P>
        <a href="HomePage.php">Return to main page</a>

        </body>
        </html>
