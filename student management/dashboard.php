<?php
include 'connection.php';
?>

<?php
$query = "SELECT 
            students.name AS student_name,
            course.courseName AS course,
            marks.score,
            marks.ID AS mark_ID
          FROM marks
          JOIN students ON marks.student_id = students.ID
          JOIN course ON marks.course_id = course.ID";

$result = mysqli_query($conn, $query);
if(!$result){
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT MANAGEMENT SYSTEM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php';?>
<div class="container">
    <?php include 'sidebar.php';?>
    <div class="main-content">
        <table class="student-table">
            <tr>
                <th>NAME</th>
                <th>COURSE</th>
                <th>SCORE</th>
                <th>ACTION</th>
            </tr>
            <?php
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <td><?php echo $row['student_name'];?></td>
                        <td><?php echo $row['course'];?></td>
                        <td><?php echo $row['score'];?></td>

                        <td>
                            <a href="edit mark.php?id=<?php echo $row['mark_ID'];?>">Edit</a> |
                            <a href="delete mark.php?id=<?php echo $row['mark_ID'];?>">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            }else{
                echo "</tr><td colspan='4'>No records found</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>