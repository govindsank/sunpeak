<?php
session_start();
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">SunPeak Solar</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="userhome.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="vote.php">new Project</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="result.php">View Result</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-danger" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container mt-5">
    <div class="text-center">
      <h1 class="mb-3">Welcome, <span class="text-primary"><?php echo htmlspecialchars($username); ?></span> 👋</h1>
      <p class="lead"></p>
    </div>

    <div class="row mt-4">
      <div class="col-md-3">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">New Project</h5>
            <p class="card-text">Enter Details of New Project.</p>
            <a href="become_candidate.php" class="btn btn-primary">Submit</a>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Update Project</h5>
            <p class="card-text">Update Existing Project of Company.</p>
            <a href="vote.php" class="btn btn-success">Submit</a>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">View projects</h5>
            <p class="card-text">View All projects of Company.</p>
            <a href="profile.php" class="btn btn-warning">Edit Submit</a>
          </div>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">View Employees</h5>
            <p class="card-text">View Details of the account Holders.</p>
            <a href="result.php" class="btn btn-info">Submit</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="text-center mt-5 p-4 bg-light shadow-sm fixed-bottom">
    <p class="mb-0">&copy; 2026 Business management System. All Rights Reserved.</p>
</footer>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
