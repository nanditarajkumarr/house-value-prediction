<?php
date_default_timezone_set("Asia/Kolkata");
$currentTime = date("Y-m-d H:i:s");
setcookie("last_visited", $currentTime, time() +
86400);
if (isset($_COOKIE["last_visited"])) {
 $lastVisited = $_COOKIE["last_visited"];
} else {
 $lastVisited = "This is your first visit!";
}
?>
<!DOCTYPE html>
<html>
<head><title>Last Visit</title></head>
<body style="font-family: Arial; textalign:center; margin-top: 50px;">
 <h1>Welcome to My Website</h1>
 <p> <?php
 if ($lastVisited === "This is your first visit!") {
 echo $lastVisited;
 } else {
 echo "Last visited on: <b>" . $lastVisited .
"</b>";
 }
 ?>
 </p>
</body>
</html>