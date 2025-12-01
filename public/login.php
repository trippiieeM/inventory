<?php
session_start();
include(__DIR__.'/../config/db.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u=trim($_POST['username']);
    $p=trim($_POST['password']);
    $res=mysqli_query($conn,"SELECT * FROM users WHERE username='$u'");
    if($res && mysqli_num_rows($res)==1){
        $user=mysqli_fetch_assoc($res);
        if(password_verify($p,$user['password'])){
            $_SESSION['user']=$user;
            header('Location: dashboard.php'); exit;
        } else { $error='Invalid credentials'; }
    } else { $error='Invalid credentials'; }
}
?>
<div class="row justify-content-center mt-5">
<div class="col-md-5">
<div class="card p-4">
<h3 class="card-title mb-3">Login</h3>
<?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
<form method="POST">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required autocomplete="new-password">
<button class="btn btn-primary w-100">Login</button>
</form>
<p class="mt-3 text-muted">Default admin: <strong>admin</strong> / <strong>Admin@123</strong></p>
</div>
</div>
</div>