<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng kí</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="imgs/icon.ico">
</head>

<body class="body-login">
    <div class="black-fill"><br /> <br />
        <div class="d-flex justify-content-center align-items-center flex-column">
            <form class="login" method="post" action="helper/process_register.php">

                <div class="text-center">
                    <img src="imgs/logo.png" width="100">
                </div>
                <h3>ĐĂNG KÍ TÀI KHOẢN</h3>
                <?php
                if (isset($_GET['error'])) { ?>
                    <div class="alert alert-danger" role="alert">
                        <?php
                        $err = '';
                        switch ($_GET['error']) {
                            case 'm':
                                $err = 'Các khung không được để trống';
                                break;
                            case 'p':
                                $err = 'Mật khẩu xác nhận không khớp';
                                break;
                            case 'u':
                                $err = 'Tên đăng nhập đã được sử dụng';
                                break;
                            case 'r':
                                $err = 'Quyền không hợp lệ';
                                break;
                            default:
                                $err = 'Đã có lỗi xảy ra';
                                break;
                        }
                        ?>
                        <?= $err ?>
                    </div>
                <?php } ?>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="ho" placeholder="" value="<?php
                        if (isset($_SESSION['ho'])) echo $_SESSION['ho'];
                    ?>" required>
                    <label class="form-label">Họ và tên lót <span style="color: red;">*</span></label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="ten" placeholder="" value="<?php
                        if (isset($_SESSION['ten'])) echo $_SESSION['ten'];
                    ?>" required>
                    <label class="form-label">Tên <span style="color: red;">*</span></label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="uname" placeholder="" value="<?php
                        if (isset($_SESSION['un'])) echo $_SESSION['un'];
                    ?>" required>
                    <label class="form-label">Tên đăng nhập <span style="color: red;">*</span></label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="pass" placeholder="" required>
                    <label class="form-label">Mật khẩu <span style="color: red;">*</span></label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="pass2" placeholder="" required>
                    <label class="form-label">Nhập lại mật khẩu <span style="color: red;">*</span></label>
                </div>

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="email" placeholder="" value="<?php
                        if (isset($_SESSION['email'])) echo $_SESSION['email'];
                    ?>" required>
                    <label class="form-label">Email <span style="color: red;">*</span></label>
                </div>

                <div class="form-floating mb-3">
                    <input type="tel" class="form-control" name="sdt" placeholder="" value="<?php
                        if (isset($_SESSION['sdt'])) echo $_SESSION['sdt'];
                    ?>" required>
                    <label class="form-label">Số điện thoại <span style="color: red;">*</span></label>
                </div>

                <div class="form-floating mb-3">
                    <input type="number" class="form-control" name="ns" placeholder="" value="<?php
                        if (isset($_SESSION['ns'])) echo $_SESSION['ns'];
                    ?>" required>
                    <label class="form-label">Năm sinh <span style="color: red;">*</span></label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Giới tính <span style="color: red;">*</span></label>
                    <select class="form-control" name="gt" required>
                        <option value="1" <?php if(isset($_SESSION['gt']) && $_SESSION['gt']==1) echo 'selected'; ?>>Nam</option>
                        <option value="0" <?php if(isset($_SESSION['gt']) && $_SESSION['gt']==0) echo 'selected'; ?>>Nữ</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Đăng kí với tư cách <span style="color: red;">*</span></label>
                    <select class="form-control" name="role" required>
                        <option value="SV" <?php if(isset($_SESSION['role']) && $_SESSION['role']=='SV') echo 'selected'; ?>>Sinh Viên</option>
                        <option value="GV" <?php if(isset($_SESSION['role']) && $_SESSION['role']=='GV') echo 'selected'; ?>>Giảng Viên</option>
                        <option value="AD" <?php if(isset($_SESSION['role']) && $_SESSION['role']=='AD') echo 'selected'; ?>>Quản lý</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Đăng kí</button>
                <a href="login.php" class="text-decoration-none">Đăng nhập</a>
                <a href="index.php" class="text-decoration-none">Về trang chủ</a>
            </form>

            <br /><br />
            <?php
            // clear session stored values
            unset($_SESSION['ho']); unset($_SESSION['ten']); unset($_SESSION['un']);
            unset($_SESSION['email']); unset($_SESSION['sdt']); unset($_SESSION['ns']); unset($_SESSION['gt']); unset($_SESSION['role']);
            include "footer.php"; ?>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>