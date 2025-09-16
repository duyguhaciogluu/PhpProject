<!DOCTYPE html>
<html>
    <head>
    <title>Grade Report</title>
</head>
<body>
    <p>List of SSSN of students<br>s1</br>s2<br>s3</br>s4<br>s5</br>s6<br></p>

    <p>Please write sssn</p>
    <form method="POST" action="">        
        <input type="text" name="sssn"> 
            <input type="submit"/> 
    </form>

    <?php
    #if(isset($ssn)){
    include 'connect.php';
    #$myValue = $_POST['myKey'] ?? 'default value';
    $sssn = $_POST['sssn'] ?? 'default value';
    #$query="select iname from instructor where ssn=$ssn";
    $query = "select courseCode, grade from enrollment where sssn = '$sssn'";
    $result = mysqli_query($conn, $query);
    $num = mysqli_num_rows($result);
    mysqli_close($conn);
    ?>

    <h4>Instructors of University</h4>
    <table border="2" cellspacing="2" cellpadding="2">
        <tr>
            <th>Course Code</th> 
            <th>Student Grade Report</th>     
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $coursecode = $row["courseCode"];
            $grade = $row["grade"];
 
            echo"<tr>"
            . "<td>$coursecode</td>"
            . "<td>null</td>"
            . "</tr>";
        }
        ?>

    </table>

    <P>
        <a href="HomePage.php">Return to main page</a>

</body>
</html>
