<?php
if( !isset( $_POST['page'] )){
	echo "<script>window.location='index.php'</script>";
	exit;
}

session_start();
require_once("connect_db/dbconnect.php");

////////////////////
//validating input//
////////////////////

function validate_input($data){
	global $conn;
	$data = trim($data);
	$data = stripcslashes($data);
	$data = htmlspecialchars($data);
	$data = mysqli_real_escape_string($conn, $data);
	return $data;
}/*end validation*/
 

$page = $_POST['page'];

if ($page == "login") {
 $username  = Validate_input($_POST["username"]);
 $password  = md5(Validate_input($_POST["password"]));

 $check_user = mysqli_query($conn, "select * from user where username = '$username' and password = '$password'");
 if (mysqli_num_rows($check_user) > 0) {
 	$rows = mysqli_fetch_assoc($check_user);
     $_SESSION['username'] = $rows['username'];

     echo 'success';

//     echo "<script>window.location='dashboard.php'</script>";
 }else{
 	echo '<div class="alert alert-danger">Incorrect Username/Password</div>';
 }
}/**end */


	/***************************************/
/***************add user***************/
	/***************************************/

	if($page == "add_user"){

		$studentId = strtoupper(validate_input($_POST["studentId"]));
		$surname = strtoupper(validate_input($_POST["surname"]));
		$othername = validate_input($_POST["othername"]);
        $name = $surname.' '.$othername;
		$email = validate_input($_POST["email"]);
		$gender = validate_input($_POST["gender"]);
		$contact = validate_input($_POST["contact"]);
        $level = validate_input($_POST["level"]);
		$password = md5($studentId);
        
		/**********************check if user exist************************/
		$checkuser = mysqli_query($conn, "select * from `user` where username = '$studentId'");
		if(mysqli_num_rows($checkuser) > 0){
			echo 'exist';
			exit;
		}/****end check******/

		$queryStudent = mysqli_query($conn, "insert into `student` values('$studentId','$name','$gender','$email','$contact','$level', NOW())");

		if($queryStudent){
            mysqli_query($conn, "insert into `user` values('','$studentId','$password',0)");
            $_SESSION['username'] = $studentId;
			echo 'success';
		}else{
			echo 'failed';
		}

		
	}/*end*/


	/***************************************/
/***************get users***************/
	/***************************************/

	if($page == "get_users"){

        $student_id = $_SESSION['username'];

		$getUserQuery = mysqli_query($conn, "select * from student where student_id = '$student_id'");
		
		if(mysqli_num_rows($getUserQuery)>0){
            $user = mysqli_fetch_assoc($getUserQuery);
//           echo $user['name'];
           echo json_encode($user);
		}

		
	}/*end*/

/***************************************/
/***************get security questions***************/
/***************************************/

if($page == "get_secquest"){

    $getSecQuestQuery = mysqli_query($conn, "select * from sec_question ");

    if(mysqli_num_rows($getSecQuestQuery)>0){
       while ( $row = mysqli_fetch_assoc($getSecQuestQuery)){

            echo '<option value="'.$row['id'].'">'.$row['quest'].'</option>';
       }
    }

}/*end*/

/***************************************/
/***************add security questions***************/
/***************************************/

if($page == "add_secquest"){
    $ques1 = validate_input($_POST["ques1"]);
    $ans1 = validate_input($_POST["ans1"]);
    $ans1 = password_hash($ans1, PASSWORD_BCRYPT);

    $ques2 = validate_input($_POST["ques2"]);
    $ans2 = validate_input($_POST["ans2"]);
    $ans2 = password_hash($ans2, PASSWORD_BCRYPT);

    $ques3 = validate_input($_POST["ques3"]);
    $ans3 = validate_input($_POST["ans3"]);
    $ans3 = password_hash($ans3, PASSWORD_BCRYPT);

    $student_id = $_SESSION['username'];


    $addSecQuest = mysqli_query($conn, "insert into `sec_answer` values('','$ques1','$ans1','$student_id'),('','$ques2','$ans2','$student_id'),('','$ques3','$ans3','$student_id')");

    if($addSecQuest){
        echo 'success';
    }else{
        echo 'failed';
    }

}/*end*/



/***************************************/
/***************security questions answer***************/
/***************************************/

if($page == "secquest"){

    $ans1 = validate_input($_POST["ansA1"]);
    $ans2 = validate_input($_POST["ansA2"]);
    $ans3 = validate_input($_POST["ansA3"]);

    $student_id = $_SESSION['username'];


    $selSecQuest = mysqli_query($conn, "select * from sec_answer where `user` = '$student_id'");

    $correctAnswers = [];
    if(mysqli_num_rows($selSecQuest)>0){
        while ( $row = mysqli_fetch_assoc($selSecQuest)){
            $correctAnswers[$row['sec_quest']] = $row['answer'];
        }

    }

    $allAnswersCorrect = true;


    if (!password_verify($ans1, $correctAnswers[1])) {
        $allAnswersCorrect = false;
    }
    if (!password_verify($ans2, $correctAnswers[2])) {
        $allAnswersCorrect = false;
    }
    if (!password_verify($ans3, $correctAnswers[3])) {
        $allAnswersCorrect = false;
    }

    if ($allAnswersCorrect) {
        echo "success";
        // Redirect or continue the session
    } else {
        echo "incorrect";
    }

}/*end*/

/***************************************/
/***************add graphical pass***************/
/***************************************/

if($page == "add_grppass"){
    $patternval = validate_input($_POST["patternval"]);
    $patternval = password_hash($patternval, PASSWORD_BCRYPT);

    $student_id = $_SESSION['username'];


    $addSecPat = mysqli_query($conn, "insert into `sec_grppass` values('','$patternval','$student_id')");

    if($addSecPat){
        mysqli_query($conn, "update `user` set s_status = '1' where username = '$student_id'");
        unset($_SESSION['username']);
        echo "success";
    }else{
        echo 'failed';
    }

}/*end*/


if($page == "grppass"){
    $patternval = validate_input($_POST["patternval"]);

    $student_id = $_SESSION['username'];

    $selSecQuest = mysqli_query($conn, "select * from sec_grppass where `user` = '$student_id'");
    $allAnswersCorrect = true;

    if(mysqli_num_rows($selSecQuest)>0){
        $row = mysqli_fetch_assoc($selSecQuest);

    }

    if (!password_verify($patternval, $row['grppat'])) {
        $allAnswersCorrect = false;
    }
    if ($allAnswersCorrect) {
        echo "success";
        // Redirect or continue the session
    } else {
        echo "incorrect";
    }

}/*end*/




?>