<?php require_once('inc/header.php');
$sql = "SELECT * FROM feedback";
$result = mysqli_query($conn, $sql);
$feedback = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
    <h2>Feedback</h2>
    <?php if(empty($feedback)): ?>
      <p class="lead mt-3">There is no feedback.</p>
   <?php endif;?>
   <?php  foreach($feedback as $f):?>
    <div class="card my-3 w-75">

      <a href="delete.php?id=<?php echo $f['id'];?>" class="text-danger float-end" onclick="return confirm('Delete this feedback?')"><i class="fa fa-trash"></i></a>
      <a href="index.php?edit_id=<?php echo $f['id']; ?>" class="text-primary float-end" ><i class="fa fa-pencil bigger-130"></i></a>
     <div class="card-body text-center">
      <?php echo $f['body']; ?>
     </div>
     <div class="text-secondary mt-2 text-center">By <?php echo $f['name'];?>       On <?php echo date('h:i:s A', strtotime($f['date'])); ?> </div>

   </div>
   <?php endforeach; ?>

   <?php require_once('inc/footer.php') ?>