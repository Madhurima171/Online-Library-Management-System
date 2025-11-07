<?php
  include "connection.php";
  include "navbar.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Approve Request</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style type="text/css">

    .srch
    {
      padding-left: 850px;

    }
    .form-control
    {
      width: 300px;
      height: 45px;
      background-color: black;
      color: white;
    }
    
       body {
      background-image: url("images/1111.jpg");
      background-repeat: no-repeat;
      background-size: cover; /* This will make the image cover the entire page */
      background-attachment: fixed; /* Optional: keeps the background fixed when scrolling */
      font-family: "Lato", sans-serif;
      transition: background-color .5s;
      margin: 0; /* Remove default body margin */
      padding: 0; /* Remove default body padding */
    }


.sidenav {
  height: 100%;
  margin-top: 50px;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #222;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: white;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
.img-circle
{
  margin-left: 20px;
}
.h:hover
{
  color:white;
  width: 300px;
  height: 50px;
  background-color: #00544c;
}
.container
{
  min-height: 600px; /* Changed height to min-height for better content handling */
  background-color: black;
  opacity: .8 ;
  color: white;
  padding: 20px; /* Added padding inside the container */
  margin-top: 20px; /* Added some top margin for spacing */
}

.Approve
{
  margin-left: 420px;
}


  </style>

</head>
<body>
<!--_________________sidenav_______________-->
  
  <div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>

        <div style="color: white; margin-left: 60px; font-size: 20px;">

                <?php
                if(isset($_SESSION['login_user']))

                {   echo "<img class='img-circle profile_img' height=120 width=120 src='images/".$_SESSION['pic']."'>";
                    echo "</br></br>";

                    echo "Welcome ".$_SESSION['login_user']; 
                }
                ?>
            </div><br><br>

 
  <div class="h"> <a href="books.php">Books</a></div>
  <div class="h"> <a href="request.php">Book Request</a></div>
  <div class="h"> <a href="issue_info.php">Issue Information</a></div>
</div>

<div id="main">
  
  <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; open</span>


  <script>
  function openNav() {
    document.getElementById("mySidenav").style.width = "300px";
    document.getElementById("main").style.marginLeft = "300px";
    document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
  }

  function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    document.getElementById("main").style.marginLeft= "0";
    document.body.style.backgroundColor = "white";
  }
  </script>
  <div class="container">
    <br><h3 style="text-align: center;">Approve Request</h3><br><br>
    
    <form class="Approve" action="" method="post">
        <!-- Changed placeholder to reflect all possible statuses -->
        <input class="form-control" type="text" name="approve" placeholder="Yes, No, or Pending" required=""><br>

        <input type="text" name="issue" placeholder="Issue Date yyyy-mm-dd (if 'Yes')" class="form-control"><br>

        <input type="text" name="return" placeholder="Return Date yyyy-mm-dd (if 'Yes')" class="form-control"><br>
        <button class="btn btn-default" type="submit" name="submit">Approve</button>
    </form>
  
  </div>
</div>

<?php
  if(isset($_POST['submit']))
  {
    $approve_status = $_POST['approve'];
    $issue_date = $_POST['issue'];
    $return_date = $_POST['return'];
    $username_to_update = $_SESSION['name'];
    $bid_to_update = $_SESSION['bid'];

    if ($approve_status == 'Yes') {
        if (empty($issue_date) || empty($return_date)) {
            echo "<script type='text/javascript'>alert('Issue Date and Return Date are required for approval.');</script>";
        } else {
            // Update issue_book table
            $stmt1 = mysqli_prepare($db, "UPDATE `issue_book` SET `approve` = ?, `issue` = ?, `return` = ? WHERE username=? AND bid=?;");
            mysqli_stmt_bind_param($stmt1, "ssssi", $approve_status, $issue_date, $return_date, $username_to_update, $bid_to_update);
            mysqli_stmt_execute($stmt1);

            // Update books quantity, checking if quantity is greater than 0
            $stmt2 = mysqli_prepare($db, "UPDATE books SET quantity = quantity - 1 WHERE bid = ? AND quantity > 0;");
            mysqli_stmt_bind_param($stmt2, "i", $bid_to_update);
            mysqli_stmt_execute($stmt2);

            // Check if quantity became 0 and update book status
            $stmt3 = mysqli_prepare($db, "SELECT quantity FROM books WHERE bid = ?;");
            mysqli_stmt_bind_param($stmt3, "i", $bid_to_update);
            mysqli_stmt_execute($stmt3);
            $res_quantity = mysqli_stmt_get_result($stmt3);

            if($row_quantity = mysqli_fetch_assoc($res_quantity))
            {
              if($row_quantity['quantity'] == 0)
              {
                $stmt4 = mysqli_prepare($db, "UPDATE books SET status='not-available' WHERE bid=?;");
                mysqli_stmt_bind_param($stmt4, "i", $bid_to_update);
                mysqli_stmt_execute($stmt4);
              }
            }
            ?>
              <script type="text/javascript">
                alert("Request approved successfully.");
                window.location="request.php"
              </script>
            <?php
        }
    } elseif ($approve_status == 'No') {
        // Update issue_book table
        $stmt1 = mysqli_prepare($db, "UPDATE `issue_book` SET `approve` = ?, `issue` = NULL, `return` = NULL WHERE username=? AND bid=?;");
        mysqli_stmt_bind_param($stmt1, "ssi", $approve_status, $username_to_update, $bid_to_update);
        mysqli_stmt_execute($stmt1);
        ?>
          <script type="text/javascript">
            alert("Request denied successfully.");
            window.location="request.php"
          </script>
        <?php
    } elseif ($approve_status == 'Pending') {
        // Update issue_book table
        $stmt1 = mysqli_prepare($db, "UPDATE `issue_book` SET `approve` = ?, `issue` = NULL, `return` = NULL WHERE username=? AND bid=?;");
        mysqli_stmt_bind_param($stmt1, "ssi", $approve_status, $username_to_update, $bid_to_update);
        mysqli_stmt_execute($stmt1);
        ?>
          <script type="text/javascript">
            alert("Request status set back to Pending.");
            window.location="request.php"
          </script>
        <?php
    } else {
        echo "<script type='text/javascript'>alert('Invalid approval status. Please use Yes, No, or Pending.');</script>";
    }
  }
?>
</body>
</html>