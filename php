<?php
$sql = mysqli_query($conn,"
SELECT posts.*,users.fullname,users.photo
FROM posts
JOIN users ON users.id=posts.user_id
ORDER BY posts.id DESC
");

while($row=mysqli_fetch_assoc($sql))
{
?>
<div class="post">
    <img src="uploads/<?php echo $row['photo']; ?>" alt="">
    <h4><?php echo $row['fullname']; ?></h4>
    <p><?php echo $row['content']; ?></p>
    <a href="">Like</a>
    <a href="">Comment</a>
</div>
<?php } ?>

<?php 

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "socialbook";

$conn =mysqli_connect($host,$user,$pass,$dbname);

if(!$conn) {
    die("Connexion échouée");
}

?>

<?php
session_start();
include 'db.php';

if(isset($_POST['publish'])) {

    $user_id = $_SESSION['user_id'];
    $content = mysqli_real_escape_string(
        $conn,
        $_POST['content']
    );

    mysqli_query($conn,"
    INSERT INTO posts(user_id,content)
    VALUES('$user_id','$content')
    ")

    <a href="confirm_request.php? id=<?=$request['id']?>"
    class="confirm-btn">
    Confirm
    </a>

    <a href="delete_request.php? id=<?=$request['id']?>"
    class="delete-btn">
    Delete
    </a>
}
?>

<?php 
$message = htmlspecialchars($_POST['message'], ENT_QUOTES,'UTF-8');
?>

<?php 
$motdepasse = password_hash($_POST['password'], PASSWORD_DEFAULT);
?>

<?php 
if(password_verify($password, $hash)) {
    echo "Connexion réussie";
}
?>

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

if($_POST['csrf_token'] !== $_SESSION['csrf_token']){
    die("Accès refusé");
}

header("X-Frame-Options:DENY");
header("X-Content-Type-Options:nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Content-Security-Policy: default-src 'self'");

if(empty($_SERVER['HTTPS'])){
    header('Location: https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
    exit;
}

if($tentatives > 5) {
    die("Compte temporairement bloqué.");
}

session_set_cookie_params(['httponly' => true, 'secure' => true, 'samesite' => 'Strict'
]);
session_start();

$extensions = ['jpg','jpeg','jng','gif'];

$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

if(!in_array($ext, $extensions)){
    die("Fichier non autorisé");
}
