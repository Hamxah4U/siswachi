
<?php
require '../Database.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $success = [];
  $errors = [];

  $id            = intval($_POST['id']);
  $fullname      = trim($_POST['fullname']);
  $age           = intval($_POST['age']);
  $class_id      = intval($_POST['class']);
  $lga_id        = intval($_POST['lga']);
  $school_id     = intval($_POST['school']);
  $mentor_id     = intval($_POST['mentor']);
  $regno         = trim($_POST['regno']);
  $cohort_id     = intval($_POST['cohort']);
  $address       = trim($_POST['address']);
  $phone         = trim($_POST['phone']);

  if(empty($fullname)){
    $errors['fullname'] = 'Required!';
  }

  if(empty($age)){
    $errors['age'] = 'Required!';
  }

  if(empty($class_id)){
    $errors['class'] = 'Required!';
  }

  if(empty($lga_id)){
    $errors['lga'] = 'Required!';
  }

  if(empty($school_id)){
    $errors['school'] = 'Required!';
  }

  if(empty($mentor_id)){
    $errors['mentor'] = 'Required!';
  }

  if(empty($regno)){
    $errors['regno'] = 'Required!';
  }

  // 1. Fetch existing student record (to get current passport path)
  $stmt = $db->conn->prepare("SELECT passport FROM students WHERE id = ?");
  $stmt->execute([$id]);
  $student = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$student) {
    die("Student not found.");
  }

  // 2. Handle file upload
  $passportName = $student['passport']; // Keep old image by default
  if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

    // Generate unique file name
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid('img_', true) . '.' . strtolower($ext);
    $uploadDir = '../../model/students/uploads/';
    $uploadPath = $uploadDir . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {

      // Delete old passport if exists & not default image
      if (!empty($passportName) && file_exists($uploadDir . $passportName)) {
        unlink($uploadDir . $passportName);
      }

      // Save new passport name
      $passportName = $newFileName;
    } else {
      die("Failed to upload new passport.");
    }
  }

  if(empty($errors)){

  }

  // 3. Update student record
  if(empty($errors)){
    $updateSQL = "UPDATE students 
    SET fullname = :fullname,
        age = :age,
        class_id = :class_id,
        lga_id = :lga_id,
        school_id = :school_id,
        mentor_id = :mentor_id,
        regno = :regno,
        cohort_id = :cohort_id,
        address = :address,
        phone = :phone,
        
        passport = :passport
    WHERE id = :id";

    $stmt = $db->conn->prepare($updateSQL);
    $success = $stmt->execute([
      ':fullname'   => $fullname,
      ':age'        => $age,
      ':class_id'   => $class_id,
      ':lga_id'     => $lga_id,
      ':school_id'  => $school_id,
      ':mentor_id'  => $mentor_id,
      ':regno'      => $regno,
      ':cohort_id'  => $cohort_id,
      ':address'    => $address,
      ':phone'      => $phone,
      ':passport'   => $passportName,
      ':id'         => $id
    ]);
  }


//   if (empty($errors)) {
//   $stmt = $db->conn->prepare("UPDATE `student_tbl` SET Passphort='$fileName', Email='$email',Phone='$phone',`Address`='$address',DOB='$dob', `Class`='$class',Term='$term',`Session`='$stdsession', Gender='$gender',OtherName='$mname', FirstName = '$fname', Surname='$sname' WHERE stu_ID='$stdID' ");
//   $result = $stmt->execute();
//   if ($result) {
//     $success['message'] = 'Record updated successfully!';
//   }
// }
// Student record updated successfully
if (count($errors) > 0) {
  echo json_encode([
    'status' => false,
    'errors' => $errors
  ]);
} else {
  echo json_encode([
    'status' => true,
    'success' => $success
  ]);
}
}
?>

<?php
// require '../Database.php';



/* if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $stdID = $_POST['stdID'];
    $sname = $_POST['sname'];
    $mname = $_POST['mname'];
    $fname = $_POST['fname'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $term = $_POST['term'];
    $stdsession = $_POST['stdsession'];
    $class = $_POST['class'];
    $address = $_POST['address'];
    $featuredImage = $_FILES['image'];
    $dob = $_POST['dob'];
    $errors = [];
    $success = [];

    if(empty(trim($sname))){
      $errors['sname'] = 'Required!';
    }

    if(empty($fname)){
      $errors['fname'] = 'Required!';
    }

    if (!empty($featuredImage['name'])) {
      $targetDir = __DIR__ . '/uploads/';
      $fileType = strtolower(pathinfo($featuredImage['name'], PATHINFO_EXTENSION));
      $fileName = uniqid('img_', true) . '.' . $fileType;
      $targetFilePath = $targetDir . $fileName;
  
      $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
      if (!in_array($fileType, $allowedTypes)) {
          $errors['image'] = 'Only JPG, JPEG, PNG, and GIF files are allowed!';
      } else {
          // Fetch the existing image from the database
          $stmt = $db->conn->prepare("SELECT Passphort FROM student_tbl WHERE stu_ID = ?");
          $stmt->execute([$stdID]);
          $row = $stmt->fetch(PDO::FETCH_ASSOC);
  
          // Check if there is an existing image
          if (!empty($row['Passphort'])) {
              $existingFilePath = $targetDir . $row['Passphort'];
              if (file_exists($existingFilePath)) {
                  // Delete the existing file
                  unlink($existingFilePath);
              }
          }
  
          // Upload the new file
          if (!move_uploaded_file($featuredImage['tmp_name'], $targetFilePath)) {
              $errors['image'] = 'Failed to upload the image!';
          }
      }
  } else {
      // Retain the existing image if no new image is provided
      $stmt = $db->conn->prepare("SELECT Passphort FROM student_tbl WHERE stu_ID = ?");
      $stmt->execute([$stdID]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      $fileName = $row['Passphort'];
  } */


/* if (!empty($featuredImage['name'])) {
      $targetDir = __DIR__ . '/uploads/';
      $fileType = strtolower(pathinfo($featuredImage['name'], PATHINFO_EXTENSION));
      $fileName = uniqid('img_', true) . '.' . $fileType;
      $targetFilePath = $targetDir . $fileName;

      $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
      if (!in_array($fileType, $allowedTypes)) {
          $errors['image'] = 'Only JPG, JPEG, PNG, and GIF files are allowed!';
      } elseif (!move_uploaded_file($featuredImage['tmp_name'], $targetFilePath)) {
          $errors['image'] = 'Failed to upload the image!';
      }
    } else {
      $stmt = $db->conn->prepare("SELECT Passphort FROM student_tbl WHERE stu_ID = ?");
      $stmt->execute([$stdID]);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);
      $fileName = $row['Passphort'];
    } */

/* if (empty($errors)) {
  $stmt = $db->conn->prepare("UPDATE `student_tbl` SET Passphort='$fileName', Email='$email',Phone='$phone',`Address`='$address',DOB='$dob', `Class`='$class',Term='$term',`Session`='$stdsession', Gender='$gender',OtherName='$mname', FirstName = '$fname', Surname='$sname' WHERE stu_ID='$stdID' ");
  $result = $stmt->execute();
  if ($result) {
    $success['message'] = 'Record updated successfully!';
  }
}

if (count($errors) > 0) {
  echo json_encode([
    'status' => false,
    'errors' => $errors
  ]);
} else {
  echo json_encode([
    'status' => true,
    'success' => $success
  ]);
} */


?>