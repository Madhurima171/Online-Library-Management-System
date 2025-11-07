<?php
  include "navbar.php";
  include "connection.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Feedback</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
    <style type="text/css">
      body
      {
        background-image: url("images/66.jpg");
      }
      .wrapper
      {
        padding: 10px;
        margin: -20px auto;
        width:900px;
        height: 600px;
        background-color: black;
        opacity: .8;
        color: white;
      }
      .form-control
      {
        height: 70px;
        width: 60%;
      }
      .scroll
      {
        width: 100%;
        height: 300px;
        overflow: auto;
      }

    </style>
</head>
<body>
  <div class="wrapper">
    <h4>If you have any suggesions or questions please comment below.</h4>
    <form style="" action="" method="post">
      <input class="form-control" type="text" name="comment" placeholder="Write something..."><br>  
      <input class="btn btn-default" type="submit" name="submit" value="Comment" style="width: 100px; height: 35px;">   
    </form>
  
<br><br>
  <div class="scroll">
    <?php
      if(isset($_POST['submit']))
      {
        // Sanitize the input
        $comment = mysqli_real_escape_string($db, $_POST['comment']); 
        // Use your original column name 'comment' and ensure proper quoting
        $sql="INSERT INTO `comments` (`id`, `comment`) VALUES (NULL, '$comment');"; // Assuming 'id' is AUTO_INCREMENT
        if(mysqli_query($db,$sql))
        {
          // Data inserted successfully, now refresh the display
        } else {
            echo "Error: " . mysqli_error($db); // Display error if query fails
        }
      }
      
      // This part will always display all comments
      $q="SELECT * FROM `comments` ORDER BY `id` DESC"; // Order by 'id' which is likely your primary key
      $res=mysqli_query($db,$q);

      if ($res) { // Check if query was successful
          echo "<table class='table table-bordered'>";
          while ($row=mysqli_fetch_assoc($res)) 
          {
            echo "<tr>";
              echo "<td>"; echo $row['comment']; echo "</td>"; // Display the content from the 'comment' column
            echo "</tr>";
          }
          echo "</table>"; // Close table tag
      } else {
          echo "Error retrieving comments: " . mysqli_error($db);
      }
    ?>
  </div>
  </div>
</body>
</html>