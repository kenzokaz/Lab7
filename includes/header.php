<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>MyPets</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <link rel="stylesheet" href="../css/bootstrap.css" />

  <link rel="stylesheet" href="../css/style.css" />
</head>

<body data-bs-theme="dark">

<header class="container mb-5">

  <div class="d-flex justify-content-end mt-3">

    <button class="btn btn-secondary me-2"
            data-bs-theme-value="dark">
      Dark
    </button>

    <button class="btn btn-light"
            data-bs-theme-value="light">
      Light
    </button>

  </div>

  <div class="mt-4">
    <h1 class="display-4 fw-bold animals-header">Animals</h1>
  </div>

  <div class="row mt-4">

    <div class="col-md-4">
      <input
        type="text"
        class="form-control"
        placeholder="Search animals..."
      />
    </div>

    <div class="col-md-8">
      <nav class="nav justify-content-md-end mt-3 mt-md-0">

        <a class="nav-link custom-hover-blue me-2 rounded-3 px-3"
           href="../index.php">
          Adaptations
        </a>

        <a class="nav-link custom-hover-blue me-2 rounded-3 px-3 active"
           href="../php/behavior.php">
          Behavior
        </a>

        <a class="nav-link custom-hover-blue me-2 rounded-3 px-3"
           href="#">
          Conservation
        </a>

        <a class="nav-link custom-hover-blue rounded-3 px-3"
           href="#">
          Diversity
        </a>

      </nav>
    </div>

  </div>

</header>