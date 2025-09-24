<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tugas 2 - PHP Dasar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
  <h2 class="text-center mb-4">Daftar Buah</h2>
  <div class="row g-3">
    <?php
     
      $buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Semangka", "Pepaya"];
      foreach ($buah as $b) {
        if ($b == "Jeruk") {
          $cardClass = "border-warning bg-warning-subtle";
          $titleClass = "text-warning";
        } else {
          $cardClass = "border-primary";
          $titleClass = "text-primary";
        }
    ?>
      <div class="col-md-4">
        <div class="card <?php echo $cardClass; ?>">
          <div class="card-body">
            <h5 class="card-title <?php echo $titleClass; ?>"><?php echo $b; ?></h5>
            <p class="card-text">Ini adalah buah <?php echo $b; ?></p>
          </div>
        </div>
      </div>
    <?php
      }
    ?>
  </div>
</div>

</body>
</html>