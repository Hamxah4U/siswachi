<?php
require '../Database.php';

$lga = $_POST['lga'] ?? null;
$school = $_POST['school'] ?? null;
$mentor = $_POST['mentor'] ?? null;

if ($lga && $school && $mentor) {

    // 1. LGA code (ID padded to 2 digits)
    $lgaCode = str_pad($lga, 2, '0', STR_PAD_LEFT);

    // 2. School sequence within the LGA
    $stmtSchool = $db->conn->prepare("
        SELECT id
        FROM schools
        WHERE lga_id = ?
        ORDER BY id
    ");
    $stmtSchool->execute([$lga]);
    $schools = $stmtSchool->fetchAll(PDO::FETCH_COLUMN);

    $schoolIndex = array_search($school, $schools); // zero-based index
    $schoolCode = str_pad(($schoolIndex !== false ? $schoolIndex + 1 : 1), 2, '0', STR_PAD_LEFT);

    // 3. Mentor sequence within the School
    $stmtMentor = $db->conn->prepare("
        SELECT id
        FROM users
        WHERE school_id = ?
        ORDER BY id
    ");
    $stmtMentor->execute([$school]);
    $mentors = $stmtMentor->fetchAll(PDO::FETCH_COLUMN);

    $mentorIndex = array_search($mentor, $mentors); // zero-based index
    $mentorCode = str_pad(($mentorIndex !== false ? $mentorIndex + 1 : 1), 2, '0', STR_PAD_LEFT);

    // 4. Student global count
    $stmtStudent = $db->conn->query("SELECT COUNT(*) AS total FROM students");
    $studentCount = $stmtStudent->fetch(PDO::FETCH_ASSOC)['total'] + 1;
    $studentCode = str_pad($studentCount, 8, '0', STR_PAD_LEFT);

    // Final RegNo format: LGA/School/Mentor/Student
    echo "{$lgaCode}/{$schoolCode}/{$mentorCode}/{$studentCode}";
}

?>


<?php
// require '../Database.php';

// $lga = $_POST['lga'] ?? null;
// $school = $_POST['school'] ?? null;
// $mentor = $_POST['mentor'] ?? null;

// if ($lga && $school && $mentor) {

//     // Get the sequential number for this school within the LGA
//     $stmtSchool = $db->conn->prepare("SELECT ROW_NUMBER() OVER (ORDER BY id) AS school_number
//                                       FROM schools WHERE lga_id = ?");
//     $stmtSchool->execute([$lga]);
//     $schoolsList = $stmtSchool->fetchAll(PDO::FETCH_ASSOC);

//     // Find this school's sequence number
//     $schoolSeq = null;
//     foreach ($schoolsList as $index => $row) {
//         if ($index + 1 == $school) { // if school IDs are not sequential, adjust logic
//             $schoolSeq = $row['school_number'];
//             break;
//         }
//     }

//     // Get the sequential number for this mentor within the school
//     $stmtMentor = $db->conn->prepare("SELECT ROW_NUMBER() OVER (ORDER BY id) AS mentor_number
//                                       FROM users WHERE school_id = ?");
//     $stmtMentor->execute([$school]);
//     $mentorsList = $stmtMentor->fetchAll(PDO::FETCH_ASSOC);

//     // Find this mentor's sequence number
//     $mentorSeq = null;
//     foreach ($mentorsList as $index => $row) {
//         if ($index + 1 == $mentor) {
//             $mentorSeq = $row['mentor_number'];
//             break;
//         }
//     }

//     // Get student count for this mentor
//     $stmtStudent = $db->conn->prepare("SELECT COUNT(*) AS total FROM students WHERE mentor_id = ?");
//     $stmtStudent->execute([$mentor]);
//     $studentCount = $stmtStudent->fetch(PDO::FETCH_ASSOC)['total'] + 1;

//     // Format all parts
//     $lgaCode = str_pad($lga, 2, '0', STR_PAD_LEFT);
//     $schoolCode = str_pad($schoolSeq ?? 1, 2, '0', STR_PAD_LEFT);
//     $mentorCode = str_pad($mentorSeq ?? 1, 2, '0', STR_PAD_LEFT);
//     $studentCode = str_pad($studentCount, 8, '0', STR_PAD_LEFT);

//     echo "{$lgaCode}/{$schoolCode}/{$mentorCode}/{$studentCode}";
// }
?>
