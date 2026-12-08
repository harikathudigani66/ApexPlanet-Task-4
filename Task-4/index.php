<?php
include 'db.php';

// ROLE - Simple Demo
$role = $_GET['role'] ?? 'editor';

// ADD POST - PREPARED + VALIDATION
if(isset($_POST['add'])){
  $title = trim($_POST['title']);
  $content = trim($_POST['content']);

  if($title == "" || $content == ""){
    $msg = "Please fill all fields!";
  } else if(strlen($title) < 3){
    $msg = "Title must be at least 3 characters!";
  } else {
    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();
    $msg = "Post Added Securely!";
  }
}

// DELETE - ONLY ADMIN
if(isset($_GET['delete'])){
  if($role == 'admin'){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
  } else {
    $msg = "Only Admin can delete!";
  }
}

// SEARCH + PAGINATION - PREPARED
$search = $_GET['search'] ?? '';
$search_like = "%$search%";
$limit = 5;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

$stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY id DESC LIMIT ?, ?");
$stmt->bind_param("ssii", $search_like, $search_like, $start, $limit);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Task 4 - Secure Blog</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Secure Blog - Task 4</h1>
<p>Current Role: <b><?php echo $role; ?></b> | 
<a href="?role=admin">Login as Admin</a> | 
<a href="?role=editor">Login as Editor</a></p>

<?php if(isset($msg)) echo "<p style='color:red'>$msg</p>"; ?>

<form method="GET">
  <input type="text" name="search" placeholder="Search posts..." value="<?php echo htmlspecialchars($search); ?>">
  <input type="hidden" name="role" value="<?php echo $role; ?>">
  <button type="submit">Search</button>
</form>
<br>

<form method="POST" onsubmit="return validateForm()">
  <input type="text" name="title" id="title" placeholder="Post Title" required minlength="3">
  <textarea name="content" id="content" placeholder="Post Content" required></textarea>
  <button type="submit" name="add">Add Post</button>
</form>
<hr>

<?php while($row = $result->fetch_assoc()){ ?>
  <div class="post">
    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
    <p><?php echo htmlspecialchars($row['content']); ?></p>
    <?php if($role == 'admin'){ ?>
      <a href="?delete=<?php echo $row['id']; ?>&role=admin" onclick="return confirm('Delete?')">Delete</a>
    <?php } else { ?>
      <small>Only Admin can delete</small>
    <?php } ?>
  </div>
<?php } ?>

</div>
<script>
function validateForm(){
  let t = document.getElementById("title").value;
  let c = document.getElementById("content").value;
  if(t.length < 3){ alert("Title must be 3+ characters"); return false; }
  if(c == ""){ alert("Content cannot be empty"); return false; }
  return true;
}
</script>
</body>
</html>