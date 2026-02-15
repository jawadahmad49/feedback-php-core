    <?php include('inc/header.php');
    include('config/database.php');
    ?>
    <?php
    $name = $email = $body = '';
    if (!empty($_GET['edit_id'])) {
      $edit = $_GET['edit_id'];
      $sql = "SELECT * FROM feedback WHERE id = '$edit'";
      $result = mysqli_query($conn, $sql);
      $editData = mysqli_fetch_assoc($result);
      $name = $editData["name"];
      $email = $editData["email"];
      $body = $editData["body"];
    }

    $nameErr = $EmailErr = $bodyErr = '';
    if (isset($_POST['submit'])) {
      // Validating Name
      if (empty($_POST['name'])) {
        $nameErr = 'Name is required!';
      } else {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      }
      if (empty($_POST['email'])) {
        $emailErr = 'Email is Required!';
      } else {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
      }

      if (empty($_POST['body'])) {
        $bodyErr = 'Please Enter Feedback';
      } else {
        $body = filter_input(INPUT_POST, 'body', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      }
      if (empty($nameErr) && empty($emailErr) && empty($bodyErr)) {
        if (!empty($_POST['edit_id'])) {
           $edit = (int) $_POST['edit_id'];
          $sql = "UPDATE feedback SET name = '$name', email='$email', body='$body' WHERE id=$edit";
        } else {
          // Posting to database
          $sql = "INSERT INTO feedback (name, email,body) VALUES ('$name', '$email', '$body')";
        }
        if (mysqli_query($conn, $sql)) {
          // Success
          header('Location:feedback.php');
        } else {
          echo "Error:" . mysqli_error($conn);
        }
      }
    }
    ?>
    <img src="/feedback/img/logo.png" class="w-25 mb-3" alt="">
    <h2>Feedback</h2>
    <p class="lead text-center">Leave feedback for Traversy Media</p>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="mt-4 w-75">
      <?php if (!empty($_GET['edit_id'])): ?>
        <input type="hidden" name="edit_id" value="<?php echo $edit; ?>">
      <?php endif; ?>
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control <?php echo !$nameErr ?: 'is-invalid'; ?>" id="name" name="name" value="<?php echo $name; ?>" placeholder="Enter your name">
        <div class="invalid-feedback"><?php echo $nameErr; ?></div>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control <?php echo !$emailErr ?: 'is-invalid'; ?>" id="email" name="email" value="<?php echo $email; ?>" placeholder="Enter your email">
        <div class="invalid-feedback"><?php echo $emailErr; ?></div>
      </div>
      <div class="mb-3">
        <label for="body" class="form-label">Feedback</label>
        <textarea class="form-control <?php echo !$bodyErr ?: 'is-invalid'; ?>" id="body" name="body" placeholder="Enter your feedback"><?php echo $body; ?></textarea>
        <div class="invalid-feedback"><?php echo $bodyErr; ?></div>
      </div>
      <div class="mb-3">
        <input type="submit" name="submit" value="Send" class="btn btn-dark w-100">
      </div>
    </form>

    <?php require_once('inc/footer.php') ?>