<?php
   require '../Database.php';
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      $errors = [];
      $success = [];

      $fullname = $_POST['fullname'];
      $gender = $_POST['gender'];
      $age = $_POST['age'];   
      $class = $_POST['class'];
      $lga = $_POST['lga'];
      $school = $_POST['school'];
      $mentor = $_POST['mentor'];
      $regno = $_POST['regno'];
      $cohort = $_POST['cohort'];
      $address = $_POST['address'];
      $phone = $_POST['phone'];

      if(empty(trim($fullname))){
        $errors['fullname'] = 'Fullname is required!';
      }

      if(empty($regno)){
        $errors['regno'] = 'Required';
      }

      if(empty($lga)){
        $errors['lga'] = 'Local government is required';
      }

      if(empty($school)){
        $errors['school'] = 'School is required';
      }

      if(empty($mentor)){
        $errors['mentor'] = 'School mentor is required';
      }

      if(empty($cohort)){
        $errors['cohort'] = 'Required';
      }

      if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . '/uploads/';
        $fileType = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $fileName = uniqid('img_', true) . '.' . $fileType;
        $targetFilePath = $targetDir . $fileName;

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($fileType, $allowedTypes)) {
            $errors['image'] = 'Only JPG, JPEG, PNG, and GIF files are allowed!';
        } elseif (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $errors['image'] = 'Failed to upload the image!';
        }
      } /* else {
        $errors['image'] = 'Image is required!';
      } */


      if(empty($errors)){
        session_start();
        $stmt = $db->conn->prepare('INSERT INTO students(fullname,age,class_id,lga_id,gender_id,school_id,mentor_id,regno,cohort_id,`address`,phone,passport) VALUES (:fullname,:age,:class,:lga,:gender,:school,:mentor,:regno,:cohort,:address,:phone,:passport)');
        $stmt->bindParam(':fullname', $fullname, PDO::PARAM_STR);
        $stmt->bindParam(':age', $age, PDO::PARAM_STR);
        $stmt->bindParam(':class', $class, PDO::PARAM_STR);
        $stmt->bindParam(':lga', $lga, PDO::PARAM_STR);
        $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
        $stmt->bindParam(':school', $school, PDO::PARAM_STR);
        $stmt->bindParam(':mentor', $mentor, PDO::PARAM_STR);
        $stmt->bindParam(':regno', $regno, PDO::PARAM_STR);
        $stmt->bindParam(':cohort', $cohort, PDO::PARAM_STR);
        $stmt->bindParam(':address', $address, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':passport', $fileName);

        $result = $stmt->execute();
        if($result){
          $success['message'] = 'Form submitted successfully!';
        }
      }

      if(count($errors) > 0){
        echo json_encode([
          'status' => false,
          'errors' => $errors,
        ]);
      }else{
        echo json_encode([
          'status' => true,
          'success' => $success
        ]);
      }

    } 
?>