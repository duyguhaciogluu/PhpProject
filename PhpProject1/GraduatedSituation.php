<!DOCTYPE html>
<html>
    <head>
    <title>Graduated Situation</title>
</head>
<body>
    <p>List of SSN of students<br>s1</br>s2<br>s3</br>s4<br>s5</br>s6<br></p>

    <p>Please write ssn</p>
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
    $query = "select ssn, studentname, gradorUgrad from student where ssn = '$ssn'";
    $result = mysqli_query($conn, $query);
    $num = mysqli_num_rows($result);
    mysqli_close($conn);
    ?>

    <h4>Instructors of University</h4>
    <table border="2" cellspacing="2" cellpadding="2">
        <tr>
            <th>SSN</th> 
            <th>Student Name</th> 
            <th>Graduated Situation</th>      
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $ssn = $row["ssn"];
            $studentname = $row["studentname"];
            $gradOrUgrad = $row["gradorUgrad"];
 
            echo"<tr>"
            . "<td>$ssn</td>"
            . "<td>$studentname</td>"
            . "<td>$gradOrUgrad</td>"
            . "</tr>";
        }
        ?>

    </table>

    <P>
        <a href="HomePage.php">Return to main page</a>

</body>
</html>
