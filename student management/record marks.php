<?php include 'connection.php'?>
<?php include  'header.php'?>
<?php include 'sidebar.php'?>

<?php
//error checking
error_reporting(E_ALL);
ini_set('display_errors', 1);

//variables
$name = $score = $courseName = $course_ID = $message = "";
$nameErr = $scoreErr = $courseNameERR = "";

//form validation
function test_input($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

//form required
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name =$_POST['name'] ?? '';
    $score =$_POST['score'] ?? '';
    $course_ID =$_POST['course_ID'] ?? '';

    //check if name has been entered
    if(empty($_POST['name'])){
        $nameErr = 'PLEASE ENTER NAME!';
    } else{
        $name = test_input($name);
    }

    //check if score is entered
    if(empty($_POST['score'])){
        $scoreErr = 'PLEASE ENTER SCORE!';
    } else{
        $score = test_input($score);
    }

    //check if course name is entered
    if(empty($_POST['course_ID'])){
        $courseNameErr = 'PLEASE ENTER COURSE!';
    } else{
        $courseName = test_input($course_ID);
    }

    // Look up student_ID from student name
    $stmt2 = $conn->prepare("SELECT ID FROM students WHERE name = ?");
    $stmt2->bind_param("s", $name);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

  if($result2->num_rows > 0){
    $row = $result2->fetch_assoc();
    $student_ID = $row['ID'];
    } else {
    $nameErr = "Student not found!";
    }
    //if no errrs submit form
    if($_SERVER["REQUEST_METHOD"] == 'POST'  && empty($nameErr) && empty($scoreErr) && empty($courseNameErr)){

    $course_ID = $_POST['course_ID'];

    //mysql query part
    //query to prevent sql injection
    $stmt = $conn->prepare("INSERT INTO marks(score, student_ID, course_ID) VALUES(?, ?, ?)");
    $stmt->bind_param("sii", $score, $student_ID, $course_ID);

    //execute and check result
    if($stmt->execute()){
        $message = "Added successfully!"; 
    } else{
        $message = "Error: " . $stmt->error;
    }
}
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
    
    <div class="textbox1">

      <?php if(!empty($message)){ ?>
      <p class="success"><?php echo $message; ?></p>
      <?php } ?>
        <form action="record marks.php" method="post" class="textbox1-form">
        <label for="name">Student name:</label>
        <input type="text" placeholder="ENTER Name" name="name" value="<?php echo $name;?>"><br><br>
        <?php echo $nameErr;?><br><br>

        
        <label for="score">Score:</label>
        <input type="text" placeholder="Enter score" name="score" value="<?php echo $score;?>"><br><br>
        <?php echo $scoreErr;?><br><br>

        <label for="course">Course:</label>
        <?php
        $sql = "SELECT ID, courseName FROM course";
        $result = mysqli_query($conn, $sql);
        ?>
        <select name="course_ID" required>
            <option value="">Select course</option>
            <?php while ($row = mysqli_fetch_assoc($result)){?>
                <option value="<?php echo $row['ID']; ?>">
                    <?php echo $row['courseName']; ?>
                </option>
                <?php }?> 
        </select><br><br>


        <button type="submit">SUBMIT</button>
        </form>
    </div>
</body>
</html>