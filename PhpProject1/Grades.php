<!DOCTYPE html>
<html>
    <head>
    <title>Project Names</title>
</head>
<body>
    <p>List of the course codes<br>INDE2156</br>COMP2222
        <br>COMP1111</br>MATH2103></p>
    <p>List of the exams<br>MIDTERM1</br>MIDTERM</br>MIDTERM2
        <br>MIDTERM3</br>INCLASSASS></p>

    <p>Please write the course code</p>
    <form method="POST" action="">        
        <input type="text" name="courseCode"> 

    <p>Please write the examname</p>
    <form method="POST" action="">        
        <input type="text" name="examname"> 
            <input type="submit"/>
    </form>
     

    <?php
    #if(isset($ssn)){
    include 'connect.php';
    #$myValue = $_POST['myKey'] ?? 'default value';
    $coursecode = $_POST['courseCode'] ?? 'default value';
     $examname = $_POST['examname'] ?? 'default value';
     $pointsEarned = $_POST['pointsEarned'] ?? 'default value';
     

    #$query="select iname from instructor where ssn=$ssn";
    $query = "select sum(pointsEarned),courseCode,examname from studenttakingexam NATURAL JOIN gradesperquestion where courseCode='$coursecode' and examname='$examname' and pointsEarned='$pointsEarned'";
    $result = mysqli_query($conn, $query);
    $num = mysqli_num_rows($result);
    mysqli_close($conn);
    ?>

     <h4>Instructors of University</h4>
    <table border="2" cellspacing="2" cellpadding="2">
        <tr>
            <th>Course Code</th>
             <th>Exam Name</th>
             <th>Grades</th>
            
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $coursecode = $row["courseCode"];
            $examname = $row["examname"];
            $grades = $row["sum(pointsEarned)"];
            

            echo"<tr>"
            . "<td>$coursecode</td>"
                . "<td>$examname</td>"
                    . "<td>$grades</td>"
                    
            . "</tr>";
        }
        ?>

    </table>

    <P>
        <a href="HomePage.php">Return to main page</a>

</body>
</html>