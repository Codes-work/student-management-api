<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: PUT,POST,DELETE,GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "config.php";
$con = mysqli_connect($Host, $Username, $Password, $Database);

if($con){

   if ($_SERVER['REQUEST_METHOD'] === 'GET') {
      $students = [];

      if (isset($_GET['id'])) {
         $id = filter_var($_GET['id'],FILTER_VALIDATE_INT);
         if($id !== false && $id > 0){
            $sql = "SELECT * FROM students WHERE id = ?";
            $stmt = mysqli_prepare($con, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if(mysqli_num_rows($result) === 0){
               http_response_code(404);
               $response = [
               'message' => "student not found"
               ];
               echo json_encode($response);
               exit;
            }
         }
         else{
            http_response_code(400);
            $response = [
               'message' => "Invalid Student id"
               ];
            echo json_encode($response);
            exit;   
         }
         
      } else {
         $sql = "SELECT * FROM students";
         $result = mysqli_query($con, $sql);
      }

      if ($result) {
         while ($row = mysqli_fetch_assoc($result)) {
               $students[] = $row;
         }
         http_response_code(200);
         $json = json_encode($students);
         echo $json;
      }
   } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $input = file_get_contents("php://input");
      $data = json_decode($input, true);

      if (isset($data['Name']) && trim($data['Name']) != '') {
         $sql_insert = "INSERT INTO students (Name) VALUES (?)";
         $stmt = mysqli_prepare($con, $sql_insert);
         mysqli_stmt_bind_param($stmt, "s", $data['Name']);
         $success = mysqli_stmt_execute($stmt);
         if ($success) {
            http_response_code(201);
            $response = [
               'id'=>mysqli_insert_id($con),
               'Name'=>$data['Name']
               ];

            echo json_encode($response);
         } else {
               http_response_code(500);
               $response = [
                  'message' => "Failed to add student"
               ];

               echo json_encode($response);
         }
      } else {
         http_response_code(400);
         $response = [
               'message' => "Student Name is required"
         ];

         echo json_encode($response);
      }
   } else if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

      if (isset($_GET['id'])) {
         $id = filter_var($_GET['id'],FILTER_VALIDATE_INT);
         if($id !== false && $id > 0){
            $input = file_get_contents("php://input");
            $data = json_decode($input, true);

               if (isset($data['Name']) && trim($data['Name']) != '') {
                  $sql_select = "SELECT * FROM students WHERE id = ?";
                  $stmt_select = mysqli_prepare($con,$sql_select);
                  mysqli_stmt_bind_param($stmt_select,"i",$id);
                  mysqli_stmt_execute($stmt_select);
                  $result = mysqli_stmt_get_result($stmt_select);
                  if(mysqli_num_rows($result) === 0){
                     http_response_code(404);
                     $response = ['message' => "Student missing"];
                     echo json_encode($response);
                     exit;
                  }
                  $sql_update = "UPDATE students SET Name = ? WHERE id = ?";
                  $stmt = mysqli_prepare($con, $sql_update);
                  mysqli_stmt_bind_param($stmt, "si", $data['Name'], $id);
                  $success = mysqli_stmt_execute($stmt);
                 
                  if ($success) {
                     http_response_code(200);
                     $response = ['message' => "update query executed succesfully"];
                     echo json_encode($response);
                  } else {
                     http_response_code(500);
                     $response = ['message' => "update query failed to execute"];
                     echo json_encode($response);
                  }
            }  else {
                  http_response_code(400);
                  $response = ['message' => "student Name is required"];
                  echo json_encode($response);
                  exit;
            }
         }
         else{
            http_response_code(400);
            $response = ['message'=> "Invalid student id"];
            echo json_encode($response);
            exit;
         }
         
      } else {
         http_response_code(400);
         $response = ['message' => "student id is required"];
         echo json_encode($response);
      }
   } else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

      if (isset($_GET['id'])) {
         $id = filter_var($_GET['id'],FILTER_VALIDATE_INT);
         if($id !== false && $id > 0){
            $sql_delete = "DELETE FROM students WHERE id = ?";
            $stmt = mysqli_prepare($con, $sql_delete);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $success = mysqli_stmt_execute($stmt);
            if (!$success) {
                  http_response_code(500);
                  $response = ['message' => "delete query failed to execute"];
                  echo json_encode($response);
                  exit;
            }
            else if(mysqli_stmt_affected_rows($stmt) === 0){
               http_response_code(404);
               $response = ['message' => "Student is missing"];
               echo json_encode($response);
               exit;
            }
             else {
                  http_response_code(200);
                  $response = ['message' => "delete query executed succesfully"];
                  echo json_encode($response);
            }
         }
         else{
            http_response_code(400);
            $response = ['message' => "Invalid student id"];
            echo json_encode($response);
         }
      } else {
         http_response_code(400);
         $response = ['message' => "student id is required"];
         echo json_encode($response);
      }
   }


}

else{
   http_response_code(500);
   $response = ['message' => " DB Connection Failed"];
         echo json_encode($response);
}

?>

