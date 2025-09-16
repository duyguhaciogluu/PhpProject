<!DOCTYPE html>
<html>
    <head>
    <title>Advisor Of Student</title>
</head>
<body>
    <p>List of StudentId of students<br>st1</br>st2<br>st3</br>st4<br>mscomp1</br>mscomp2<br></p>

    <p>Please write Student Id</p>
    <form method="POST" action="">        
        <input type="text" name="studentid"> 
            <input type="submit"/> 
    </form>

    <?php
    #if(isset($ssn)){
    include 'connect.php';
    #$myValue = $_POST['myKey'] ?? 'default value';$ad
    $advisorSsn = $_POST['advisorSsn'] ?? 'default value';
    $sid = $_POST['studentid'] ?? 'default value';
    #$query="select iname from instructor where ssn=$ssn";
    $query = "select studentid, studentname, iname from student, instructor i where i.ssn = '$advisorSsn' and studentid = '$sid'";
    $result = mysqli_query($conn, $query);
    $num = mysqli_num_rows($result);
    mysqli_close($conn);
    ?>

    <h4>Instructors of University</h4>
    <table border="2" cellspacing="2" cellpadding="2">
        <tr>
            <th>Student Id</th> 
            <th>Student Name</th>   
            <th>Instructor Name</th>  
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $sid = $row["studentid"];
            $studentname = $row["studentname"];
            $instructorname = $row["iname"];
 
            echo"<tr>"
            . "<td>$sid</td>"
            . "<td>$studentname</td>"
            . "<td>$instructorname</td>"
            . "</tr>";
        }
        ?>

    </table>

    <P>
        <a href="HomePage.php">Return to main page</a>

</body>
</html>
