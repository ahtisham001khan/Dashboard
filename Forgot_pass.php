<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Forgot Password - Primer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./style.css" />
</head>
<body class="d-flex justify-content-center align-items-center vh-100" style="background-color:#3f51b5;">

  <div class="card p-4 shadow" style="width: 360px;">
    <h1 class="text-center fw-bold mb-1" style="font-size: 2.5rem;">PRIMER<span style="color:#3f51b5;">.</span></h1>
    <p class="text-center text-muted mb-4">Enter your email to reset your password.</p>

    <form>
      <div class="mb-3">
        <input type="email" class="form-control" placeholder="Email Address" required />
      </div>
      <button type="submit" class="btn w-100 custom-btn">Send Reset Link</button>
    </form>

    <div class="d-flex justify-content-center mt-3">
      <a href="./SignIn.php" class="text-decoration-none small">Back to Login</a>
    </div>
  </div>

</body>
</html>
