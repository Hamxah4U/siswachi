<?php
require 'views/patialsStudent/header.php';
require 'views/patialsStudent/nav.php';
require 'model/Database.php'
?>

<!-- Service Start -->
<div class="container mt-5">
  <!-- <img src="../../img/siswachilogo_2.png" alt="" srcset="" width="100%"> -->
  
  <div class="card shadow-lg border-left-primary">
     <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap">
      <h4 class="mb-0">Student Enrolment</h4>
      <h4 class="mb-0">
        <strong><a href="/list-of-student" class="text-white text-decoration-underline">List of student</a></strong>
      </h4>
  </div>
    <div class="card-body">
      <form id="studentForm" method="POST" enctype="multipart/form-data">
        <input type="text" name="cohort" id="cohort" value="1" hidden>
        <div class="form-group">
          <label for="firstName">Fullname <span class="text-danger"></span></label>
          <input type="text" class="form-control" name="fullname" id="fullname" placeholder="Enter full name">
          <small class="text-danger" id="error_fullname"></small>
        </div>

        <input type="hidden" name="gender" id="gender" value="2">

        <div class="form-group">
          <label for="matricNumber">Age<span class="text-danger"></span></label>
          <select name="age" id="age" class="form-control">
            <option value=""></option>
            <?php
            $age = 10;
            while ($age <= 20): ?>
              <option value="<?= $age ?>"><?= $age ?> years</option>
            <?php $age++;
            endwhile ?>
          </select>
        </div>

        <div class="form-group">
          <label for="matricNumber">Current class<span class="text-danger"></span></label>
          <select name="class" id="class" class="form-control">
            <option value=""></option>
            <?php
            $sql = $db->conn->prepare("SELECT * FROM `classes`");
            $sql->execute();
            $genders = $sql->fetchAll(PDO::FETCH_ASSOC);
            foreach ($genders as $gender): ?>
              <option value="<?= $gender['id'] ?>"><?= $gender['name'] ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="form-group">
          <label for="matricNumber">LGA<span class="text-danger"></span></label>
          <select name="lga" id="lga" class="form-control">
            <option value="">-- Select LGA --</option>
            <?php
            $lgas = $db->conn->query("SELECT * FROM lgas")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($lgas as $lga) {
              echo "<option value='{$lga['id']}'>{$lga['name']}</option>";
            }
            ?>
          </select>
          <small class="text-danger" id="error_lga"></small>
        </div>

        <div class="form-group">
          <label for="matricNumber">School<span class="text-danger"></span></label>
          <select name="school" id="school" class="form-control">
            <option value=""></option>
          </select>
          <small class="text-danger" id="error_school"></small>
        </div>

        <div class="form-group">
          <label for="matricNumber">Mentor<span class="text-danger"></span></label>
          <select name="mentor" id="mentor" class="form-control">
            <option value=""></option>
          </select>
          <small class="text-danger" id="error_mentor"></small>
        </div>

        <div class="form-group">
          <label for="matricNumber">Student Admission no.<span class="text-danger"></span></label>
         <input type="text" name="regno" id="regno" class="form-control" readonly>
        </div>

         <!-- <div class="form-group">
          <label for="cohort">Cohort <span class="text-danger"></span></label>
          <select name="cohort" id="cohort" class="form-control">
            <option value=""></option>
            <?php
              /* $sql = $db->conn->prepare('SELECT * FROM `cohort`');
              $sql->execute();
              $rows = $sql->fetchAll(PDO::FETCH_ASSOC);
              foreach($rows as $cohort): */?>
              <option value="<?php // $cohort['id'] ?>"><?php //$cohort['name'] ?></option>
            <?php //endforeach ?>
          </select>
          <small class="text-danger" id="error_cohort"></small>
        </div> -->

        <div class="form-group">
          <label for="email">Address <span class="text-danger"></span></label>
          <textarea name="address" id="address" class="form-control"></textarea>
        </div>

        <div class="form-group">
          <label for="email">Parent phone <span class="text-danger"></span></label>
          <input type="number" class="form-control" name="phone" id="phone" placeholder="Enter parent phone number">
        </div>

        <div class="form-group">
          <label><strong>Student Photo</strong></label>
          <div class="row align-items-center">
            <!-- Camera Preview Area -->
            <div class="col-md-6 text-center">
              <video id="camera" style="display: none; width: 150px; height: auto; border: 1px solid #ccc; border-radius: 10px;" autoplay></video>
              <button id="capture" type="button" class="btn btn-sm btn-secondary mt-2" style="display: none;">Capture</button>
            </div>

            <!-- Preview & Upload Area -->
            <div class="col-md-6 text-center">
              <img id="previewImg" src="../../img/passport.jpg" alt="Preview" class="img-thumbnail mb-2" style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;">
              <div>
                <label for="camera-icon" style="cursor: pointer;">
                  <i class="fas fa-camera fa-2x text-primary" id="camera-icon" title="Open Camera"></i>
                </label>
                <input type="file" id="camera-input" name="image" accept="image/*" capture="environment" style="display: none;">
              </div>
              <small class="text-danger" id="image"></small>
            </div>
          </div>
        </div>

        <!-- Camera Preview Area -->
        <div class="col-md-6 text-center">
          <video id="camera" style="display: none; width: 150px; height: auto; border: 1px solid #ccc; border-radius: 10px;" autoplay></video>
          
          <!-- Buttons row -->
          <div class="mt-2" style="display: flex; gap: 5px; justify-content: center;">
            <button id="capture" type="button" class="btn btn-sm btn-secondary" style="display: none;">Capture</button>
            <button id="switch-camera" type="button" class="btn btn-sm btn-info" style="display: none;">Switch Camera</button>
          </div>
        </div>

        <div class="form-group">
          <button type="submit" class="btn btn-primary btn-block">Register Student</button>
        </div>              
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="autoShowModal____" tabindex="-1" aria-labelledby="autoShowModalLabel" aria-hidden="true">
  <div class="modal-dialog" style="padding:20px;margin-top:30px">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white d-flex justify-content-between align-items-center flex-wrap">
          <h5 class="modal-title" id="autoShowModalLabel">SISWACHI</h5>
         <button type="button" class="btn text-white p-0 border-0 bg-transparent" 
                data-bs-dismiss="modal" aria-label="Close" style="font-size: 1.5rem;">
            <i class="icofont-close-line-circled"></i>
        </button>
        </div>
        <div class="modal-body" style="font-size: 14.5px">
            <strong>Student's Enrolment Form:</strong>
            <br>
            <i class="icofont-dotted-left" style="color: #f12525"></i>A syndicate in supporting women and children  initiative<br>
            <i class="icofont-dotted-left" style="color: #f12525"></i>Bauchi state ministry of education<br>
            <i class="icofont-dotted-left" style="color: #f12525"></i>Adolescent girls initiatives for learning <br>            
          </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

<?php require 'views/patialsStudent/footer.php' ?>

<script>
  window.addEventListener('load', function () {
    var myModal = new bootstrap.Modal(document.getElementById('autoShowModal'));
    myModal.show();
  });
</script>

<script>
  $(document).ready(function() {

    // LGA → Schools
    $('#lga').on('change', function() {
      const lgaId = $(this).val();

      $('#school').html('<option value="">-- Loading Schools --</option>');
      $('#mentor').html('<option value="">-- Select Mentor --</option>');
      $('#regno').val('');

      if (lgaId) {
        $.ajax({
          url: '/model/ajax/getSchools.php',
          type: 'POST',
          data: {
            lga_id: lgaId
          },
          success: function(response) {
            const schools = JSON.parse(response);
            let options = '<option value="">-- Select School --</option>';
            schools.forEach(school => {
              options += `<option value="${school.id}">${school.name}</option>`;
            });
            $('#school').html(options);
          },
          error: function() {
            alert('Failed to fetch schools.');
          }
        });
      } else {
        $('#school').html('<option value="">-- Select School --</option>');
      }
    });

    // School → Mentors
    $('#school').on('change', function() {
      const schoolId = $(this).val();

      $('#mentor').html('<option value="">-- Loading Mentors --</option>');
      $('#regno').val('');

      if (schoolId) {
        $.ajax({
          url: '/model/ajax/getMentors.php',
          type: 'POST',
          data: {
            school_id: schoolId
          },
          success: function(response) {
            const mentors = JSON.parse(response);
            let options = '<option value="">-- Select Mentor --</option>';
            mentors.forEach(mentor => {
              // options += `<option value="${mentor.id}">${mentor.fullname}</option>`;
              options += `<option value="${mentor.mentor_id}">${mentor.fullname}</option>`;
            });
            $('#mentor').html(options);
          },
          error: function() {
            alert('Failed to fetch mentors.');
          }
        });
      } else {
        $('#mentor').html('<option value="">-- Select Mentor --</option>');
      }
    });

    // Mentor → Generate RegNo
    $('#mentor').on('change', function() {
      const lga = $('#lga').val();
      const school = $('#school').val();
      const mentor = $(this).val();

      $('#regno').val('-- Loading RegNo --');

      if (lga && school && mentor) {
        $.ajax({
          url: '/model/ajax/generateRegNo.php',
          type: 'POST',
          data: {
            lga: lga,
            school: school,
            mentor: mentor
          },
          success: function(response) {
            $('#regno').val(response);
          },
          error: function() {
            alert('Failed to generate registration number.');
            $('#regno').val('');
          }
        });
      } else {
        $('#regno').val('');
      }
    });

  });
</script>

<script>

  let stream = null;
  let useFrontCamera = false;

  $(document).ready(function () {

    // Open camera
    $("#camera-icon").click(function () {
      openCamera();
    });

    // Switch camera button
    $("#switch-camera").click(function () {
      useFrontCamera = !useFrontCamera;
      openCamera();
    });

    function openCamera() {
      if (stream) {
        stream.getTracks().forEach(track => track.stop()); // Stop existing camera
      }
      const constraints = {
        video: {
          facingMode: useFrontCamera ? "user" : "environment"
        }
      };
      navigator.mediaDevices.getUserMedia(constraints)
        .then(function (camStream) {
          stream = camStream;
          $("#camera")[0].srcObject = stream;
          $("#camera").show();
          $("#capture").show();
          $("#switch-camera").show();
        })
        .catch(function (err) {
          console.error("Camera access denied: " + err);
          alert("Please allow camera access.");
        });
    }

    // Capture image
    $("#capture").click(function () {
      var video = $("#camera")[0];
      var canvas = document.createElement("canvas");
      canvas.width = 150;
      canvas.height = 150;
      var context = canvas.getContext("2d");
      context.drawImage(video, 0, 0, canvas.width, canvas.height);

      var dataURL = canvas.toDataURL("image/png");
      $("#previewImg").attr("src", dataURL);

      // Convert to file
      var blob = dataURLToBlob(dataURL);
      var file = new File([blob], "captured_image.png", { type: "image/png" });

      var dataTransfer = new DataTransfer();
      dataTransfer.items.add(file);
      $("#camera-input")[0].files = dataTransfer.files;

      // Stop the camera
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
      }
      $("#camera").hide();
      $("#capture").hide();
      $("#switch-camera").hide();
    });

    // Helper: base64 → Blob
    function dataURLToBlob(dataURL) {
      var parts = dataURL.split(';base64,');
      var contentType = parts[0].split(':')[1];
      var raw = window.atob(parts[1]);
      var rawLength = raw.length;
      var uInt8Array = new Uint8Array(rawLength);
      for (var i = 0; i < rawLength; ++i) {
        uInt8Array[i] = raw.charCodeAt(i);
      }
      return new Blob([uInt8Array], { type: contentType });
    }

  });

  $("#studentForm").submit(function (event) {
      event.preventDefault();
      $('small.text-danger').text('');

      var formData = new FormData(this);
      $.ajax({
        url: "model/students/create.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
          if (response.status) {
            Swal.fire({
              icon: 'success',
              title: 'Student Registered',
              text: 'The student information has been submitted successfully!',
              confirmButtonColor: '#3085d6'
            });
            $("#studentForm")[0].reset();
            $("#previewImg").attr("src", "../../img/img__nopic_avatar6.jpg");
          } else if (response.errors) {
            for (const key in response.errors) {
              $(`#error_${key}`).text(response.errors[key]);
            }
          } else {
            alert("Unexpected error occurred.");
          }
        },
        error: function (err) {
          console.error(err);
          alert("AJAX request failed.");
        }
      });
    });

 /*  let stream = null; 
  $(document).ready(function () {

    // Open camera
    $("#camera-icon").click(function () {
      navigator.mediaDevices.getUserMedia({ video: true })
        .then(function (camStream) {
          stream = camStream;
          $("#camera")[0].srcObject = stream;
          $("#camera").show();
          $("#capture").show();
        })
        .catch(function (err) {
          console.error("Camera access denied: " + err);
          alert("Please allow camera access.");
        });
    });

    // Capture image
    $("#capture").click(function () {
      var video = $("#camera")[0];
      var canvas = document.createElement("canvas");
      canvas.width = 150;
      canvas.height = 150;
      var context = canvas.getContext("2d");
      context.drawImage(video, 0, 0, canvas.width, canvas.height);

      var dataURL = canvas.toDataURL("image/png");
      $("#previewImg").attr("src", dataURL);

      // Convert to file
      var blob = dataURLToBlob(dataURL);
      var file = new File([blob], "captured_image.png", { type: "image/png" });

      var dataTransfer = new DataTransfer();
      dataTransfer.items.add(file);
      $("#camera-input")[0].files = dataTransfer.files;

      // Stop the camera
      if (stream) {
        stream.getTracks().forEach(track => track.stop());
      }
      $("#camera").hide();
      $("#capture").hide();
    });

    // Form submission
    $("#studentForm").submit(function (event) {
      event.preventDefault();
      $('small.text-danger').text('');

      var formData = new FormData(this);
      $.ajax({
        url: "model/students/create.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
          if (response.status) {
            Swal.fire({
              icon: 'success',
              title: 'Student Registered',
              text: 'The student information has been submitted successfully!',
              confirmButtonColor: '#3085d6'
            });
            $("#studentForm")[0].reset();
            $("#previewImg").attr("src", "../../img/img__nopic_avatar6.jpg");
          } else if (response.errors) {
            for (const key in response.errors) {
              $(`#error_${key}`).text(response.errors[key]);
            }
          } else {
            alert("Unexpected error occurred.");
          }
        },
        error: function (err) {
          console.error(err);
          alert("AJAX request failed.");
        }
      });
    });

    // Helper to convert base64 to Blob
    function dataURLToBlob(dataURL) {
      var parts = dataURL.split(';base64,');
      var contentType = parts[0].split(':')[1];
      var raw = window.atob(parts[1]);
      var rawLength = raw.length;
      var uInt8Array = new Uint8Array(rawLength);
      for (var i = 0; i < rawLength; ++i) {
        uInt8Array[i] = raw.charCodeAt(i);
      }
      return new Blob([uInt8Array], { type: contentType });
    }

  }); */
</script>