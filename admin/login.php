<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
ob_start();
if(!isset($_SESSION['system'])){
	$system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
	foreach($system as $k => $v){
		$_SESSION['system'][$k] = $v;
	}
}
ob_end_flush();
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?php echo $_SESSION['system']['name'] ?></title>

<?php include('./header.php'); ?>
<?php 
if(isset($_SESSION['login_id']))
header("location:index.php?page=home");

?>

</head>
<style>
	body, html {
		width: 100%;
		height: 100%;
		margin: 0;
		display: flex;
		justify-content: center;
		align-items: center;
		background: #f4f4f4;
		font-family: 'Arial', sans-serif;
	}

	#main {
		width: 100%;
		height: 100%;
		display: flex;
		justify-content: center;
		align-items: center;
		background: #ffffff;
	}

	#login-right {
		width: 100%;
		max-width: 400px;
		padding: 20px;
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
		background: #fff;
		border-radius: 10px;
	}

	#login-right .card {
		border: none;
		box-shadow: none;
	}

	.logo {
		margin-bottom: 20px;
		font-size: 3rem;
		color: #007bff;
		text-align: center;
	}

	.form-group {
		margin-bottom: 20px;
	}

	.form-group label {
		font-weight: bold;
		color: #333;
	}

	.form-control {
		border-radius: 5px;
		padding: 10px;
		border: 1px solid #ddd;
		width: 100%;
	}

	.btn-primary {
		background: #007bff;
		border: none;
		padding: 10px;
		border-radius: 5px;
		width: 100%;
		font-weight: bold;
	}

	.btn-primary:hover {
		background: #0056b3;
	}

</style>

<body>

  <main id="main">
	<div id="login-right">
		<div class="card">
			<div class="card-body">
				<div class="logo">Login</div>
				<form id="login-form">
					<div class="form-group">
						<label for="username" class="control-label">Username</label>
						<input type="text" id="username" name="username" class="form-control">
					</div>
					<div class="form-group">
						<label for="password" class="control-label">Password</label>
						<input type="password" id="password" name="password" class="form-control">
					</div>
					<button class="btn btn-primary">Login</button>
				</form>
			</div>
		</div>
	</div>
  </main>

</body>
<script>
	$('#login-form').submit(function(e){
		e.preventDefault();
		$('#login-form button').attr('disabled', true).html('Logging in...');
		if($(this).find('.alert-danger').length > 0)
			$(this).find('.alert-danger').remove();
		$.ajax({
			url: 'ajax.php?action=login',
			method: 'POST',
			data: $(this).serialize(),
			error: err => {
				console.log(err);
				$('#login-form button').removeAttr('disabled').html('Login');
			},
			success: function(resp) {
				if(resp == 1) {
					location.href = 'index.php?page=home';
				} else {
					$('#login-form').prepend('<div class="alert alert-danger">Username or password is incorrect.</div>');
					$('#login-form button').removeAttr('disabled').html('Login');
				}
			}
		})
	})
</script>	
</html>
