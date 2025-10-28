<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Primer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="./style.css" />
</head>
<body class="d-flex justify-content-center align-items-center vh-100" style="background-color:#3f51b5;">

  <div class="card p-4 shadow" style="width: 360px;">
    <h1 class="text-center fw-bold mb-1" style="font-size: 2.5rem;">PRIMER<span style="color:#3f51b5;">.</span></h1>
    <p class="text-center text-muted mb-4">Sign in with your app id to continue.</p>

    <form>
      <div class="mb-3">
        <input type="text" class="form-control" placeholder="Username" />
      </div>
      <div class="mb-3">
        <input type="password" class="form-control" placeholder="Password" />
      </div>
      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="stayLoggedIn" />
        <label class="form-check-label" for="stayLoggedIn">Stayed logged in</label>
      </div>
      <button type="submit" class="btn w-100 custom-btn">Login</button>
    </form>

    <div class="d-flex justify-content-between mt-3">
      <a href="./Forgot_pass.php" class="text-decoration-none small">Forgot password?</a>
      <a href="./SignUp.php" class="text-decoration-none small">Create new account.</a>
    </div>
  </div>

</body>
</html>
