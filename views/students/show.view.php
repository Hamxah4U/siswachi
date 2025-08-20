<?php
require 'views/patialsStudent/header.php';
require 'views/patialsStudent/nav.php';
require 'model/Database.php'
?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- Service Start -->
<div class="container mt-5">
  <div class="card shadow-lg border-left-primary">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap">
      <h4 class="mb-0 text-white"><a href="/" class="text-white">Student Enrolment</a></h4>
      <h4 class="mb-0">
        <strong><a href="#" class="text-white text-decoration-underline">List of student</a></strong>
      </h4>
    </div>
    <div class="card-body">
      <table id="studentTable" class="table table-striped display responsive nowrap" style="width:100%">
        <thead>
          <tr>
            <th>#</th>
            <th>Fullname</th>
            <!-- <th>Gender</th> -->
            <th>Admission no.</th>
            <th>Passport</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = $db->conn->prepare('SELECT * FROM `students` ORDER BY `id` DESC');
          $sql->execute();
          $row = $sql->fetchAll(PDO::FETCH_ASSOC);
          $i = 1;
          foreach ($row as $student): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= $student['fullname'] ?></td>
              <!-- <td><?php // $student['name'] 
                        ?></td> -->
              <td><?= $student['regno'] ?></td>

              <td>
                <?php
                $passportFile = $student['passport']; 
                $uploadDir    = __DIR__ . "/../../model/students/uploads/"; 
                $uploadUrl    = "../../model/students/uploads/";          
                $defaultUrl   = "../../img/passport.jpg";

                if (!empty($passportFile) && file_exists($uploadDir . $passportFile)) {
                  $imagePath = $uploadUrl . $passportFile;
                } else {
                  $imagePath = $defaultUrl;
                }
                ?>

                <img
                  src="<?= $imagePath ?>"
                  alt="Passport"
                  class="img-thumbnail mb-2"
                  style="border-radius:50%; object-fit:cover;"
                  width="50">
              </td>
              <td>
                <a href="/edit-student?id=<?= $student['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require 'views/patialsStudent/footer.php' ?>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
  $(document).ready(function() {
    $('#studentTable').DataTable({
      responsive: true,
      pageLength: 10,
      autoWidth: false
    });
  });
</script>