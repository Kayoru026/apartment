<?php
session_start(); // Start the session at the top
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Apartment</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="../logologin.png" />
	<link rel="stylesheet" type="text/css" href="temlog/vendor/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">

	<!-- sweet alert js & css -->
	<script src="https://code.jquery.com/jquery-3.6.4.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	
	<style>
		body {
			font-family: 'Prompt';
		}

		h3,
		h4,
		h5,
		h6,
		p,
		label,
		select {
			font-family: 'Prompt';
		}

		.container-login100 {
			background: linear-gradient(-135deg, #5a5857, #2d2c2b);
		}

		.login100-form-btn {
			color: #fff;
			background: #2d2c2b;
		}
	</style>

</head>

<body>

<!-- Login 8 - Bootstrap Brain Component -->
<section class="bg-light p-3 p-md-4 p-xl-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-xxl-11">
        <div class="card border-light-subtle shadow-sm">
          <div class="row g-0">
            <div class="col-12 col-md-6">
              <img class="img-fluid rounded-start w-100 h-100" loading="" src="../logologin.png" alt="">
            </div>
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
              <div class="col-12 col-lg-11 col-xl-10">
                <div class="card-body p-3 p-md-4 p-xl-5">
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-5">
                        <div class="text-center mb-4">
                          <a href="#!">
                            <img src="s" alt="">
                          </a>
                        </div>
                        <h4 class="text-center">ยินดีต้อนรับสู่ระบบจัดการหอพัก</h4>
                      </div>
                    </div>
                  </div>
                  
                  <form action="script/logincheck.php" method="post">
                    <div class="row gy-3 overflow-hidden">
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="text" class="form-control" name="admin_name" id="admin_name" placeholder="username" required>
                          <label for="text" class="form-label">Username</label>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="admin_password" id="admin_password" value="" placeholder="Password" required>
                          <label for="password" class="form-label">Password</label>
                        </div>
                      </div>
                      
                      <div class="col-12">
                        <div class="d-grid">
                          <button class="btn btn-dark btn-lg" type="submit">เข้าสู่ระบบ</button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
	if (isset($_SESSION['admin_loginch'])) {
		if ($_SESSION['admin_loginch'] == "error") {
	?>
			<script>
				$(document).ready(function() {
					Swal.fire({
						title: 'กรอกข้อมูลผิด',
						text: 'โปรดกรอกข้อมูลให้ถูกต้อง!',
						icon: 'error',
						timer: 2000,
						allowOutsideClick: false,
						showConfirmButton: false,
						confirmButtonText: 'ตกลง'
					});
				});
			</script>
		<?php
		} elseif ($_SESSION['admin_loginch'] == "logout") {
		?>
			<script>
				$(document).ready(function() {
					Swal.fire({
						title: 'ออกจากระบบ',
						text: 'เรียบร้อย!',
						icon: 'success',
						timer: 2000,
						allowOutsideClick: false,
						showConfirmButton: false,
						confirmButtonText: 'ตกลง'
					});
				});
			</script>
	<?php
		}
		unset($_SESSION['admin_loginch']); // Corrected to use unset() for the session variable
	}
	?>


	<script src="temlog/vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="temlog/vendor/bootstrap/js/popper.js"></script>
	<script src="temlog/vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="temlog/vendor/select2/select2.min.js"></script>
	<script src="temlog/vendor/tilt/tilt.jquery.min.js"></script>
	<script>
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
	<script src="temlog/js/main.js"></script>

</body>

</html>