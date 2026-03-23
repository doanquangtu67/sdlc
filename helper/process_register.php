<?php
session_start();

if (
    isset($_POST['uname']) &&
    isset($_POST['pass']) &&
    isset($_POST['pass2']) &&
    isset($_POST['role'])
) {
    include "../DB_connection.php";

    $uname = trim($_POST['uname']);
    $pass = $_POST['pass'];
    $pass2 = $_POST['pass2'];
    $role = $_POST['role'];

    // optional additional fields
    $ho = isset($_POST['ho']) ? trim($_POST['ho']) : '';
    $ten = isset($_POST['ten']) ? trim($_POST['ten']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $sdt = isset($_POST['sdt']) ? trim($_POST['sdt']) : '';
    $ns = isset($_POST['ns']) ? intval($_POST['ns']) : 0;
    $gt = isset($_POST['gt']) ? intval($_POST['gt']) : 0;

    // keep values in session for repopulating
    $_SESSION['un'] = $uname;
    $_SESSION['ho'] = $ho;
    $_SESSION['ten'] = $ten;
    $_SESSION['email'] = $email;
    $_SESSION['sdt'] = $sdt;
    $_SESSION['ns'] = $ns;
    $_SESSION['gt'] = $gt;
    $_SESSION['role'] = $role;

    // basic validation
    if (empty($uname) || empty($pass) || empty($pass2) || empty($role)) {
        header("Location: ../register.php?error=m");
        exit;
    }

    if ($pass !== $pass2) {
        header("Location: ../register.php?error=p");
        exit;
    }

    // check valid role
    if (!in_array($role, ['AD','GV','SV'])) {
        header("Location: ../register.php?error=r");
        exit;
    }

    // choose table based on role
    $table = '';
    $idCol = '';
    $prefix = '';
    if ($role == 'AD') {
        $table = 'admin';
        $idCol = 'maadmin';
        $prefix = 'AD-';
    } elseif ($role == 'GV') {
        $table = 'giangvien';
        $idCol = 'magiangvien';
        $prefix = 'GV-';
    } else {
        $table = 'sinhvien';
        $idCol = 'masinhvien';
        $prefix = 'SV-';
    }

    // check username uniqueness within the chosen table
    $stmt = $conn->prepare("SELECT tendangnhap FROM $table WHERE tendangnhap=?");
    $stmt->execute([$uname]);
    if ($stmt->rowCount() >= 1) {
        header("Location: ../register.php?error=u");
        exit;
    }

    // create new id
    $newId = $prefix . uniqid();
    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    // insert statement with all columns filled (use empty strings/defaults if fields missing)
    $sql = "INSERT INTO $table ($idCol, ho_tenlot, ten, tendangnhap, matkhau, email, sdt, namsinh, gioitinh)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    try {
        $stmt->execute([$newId, $ho, $ten, $uname, $hashed, $email, $sdt, $ns, $gt]);
        // successful registration
        // clear session values
        unset($_SESSION['un']); unset($_SESSION['ho']); unset($_SESSION['ten']);
        unset($_SESSION['email']); unset($_SESSION['sdt']); unset($_SESSION['ns']);
        unset($_SESSION['gt']); unset($_SESSION['role']);

        header("Location: ../login.php");
        exit;
    } catch (Exception $e) {
        // error during insert
        header("Location: ../register.php?error=err");
        exit;
    }
} else {
    header("Location: ../register.php?error=o");
    exit;
}
