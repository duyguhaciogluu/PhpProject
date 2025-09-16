<!DOCTYPE html>
<html>
    <head>
    <title>WeeklySchedule</title>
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
    $query = "SELECT distinct e.sssn, e.courseCode, e.sectionId, e.yearr, e.semester,w.dayy, w.hourr FROM enrollment e,weeklyschedule w where w.courseCode=e.courseCode and w.sectionId = e.sectionId and sssn='$sssn'";
    $result = mysqli_query($conn, $query);
    $num = mysqli_num_rows($result);
    mysqli_close($conn);
    ?>

     <h4>Instructors of University</h4>
    <table border="2" cellspacing="2" cellpadding="2">
        <tr>
            <th>sssn</th>
            <th>Course Code</th>
            <th>Section ID</th>
            <th>Year</th>
            <th>Semester</th>
            <th>Day</th>
            <th>Hour</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $sssn = $row["sssn"];
            $courseCode = $row["courseCode"];
            $sectionId = $row["sectionId"];
            $year = $row["yearr"];
            $semester = $row["semester"];
            $dayy = $row["dayy"];
            $hourr = $row["hourr"];
            
            echo"<tr>"
            . "<td>$sssn</td>"
            . "<td>$courseCode</td>"
            . "<td>$sectionId</td>"
            . "<td>$year</td>"
            . "<td>$semester</td>"
            . "<td>$dayy</td>"
            . "<td>$hourr</td>"
            . "</tr>";
        }
        ?>

    </table>

    <P>
        <a href="HomePage.php">Return to main page</a>

</body>
</html>
