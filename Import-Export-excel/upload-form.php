<?php
if (isset($_SESSION['status'])) {
    echo "<h5 class='text-success'>" . $_SESSION['status'] . "</h5>";
    unset($_SESSION["status"]);
}
?>
<style>
    .container-excel {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .upload_form {
        display: flex;
        gap: 10px
    }

    .upload_form .mb-3 {
        margin-bottom: 15px;
    }

    .form-control {
        width: 100%;
        padding: 6px 2px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
    }
</style>
<form action="code.php" method="POST" enctype="multipart/form-data" class="upload_form">

    <div class="">
        <input class="form-control form-control-sm" id="formFileSm" type="file" name="import_file" required>
    </div>
    <div class="mb-3">
        <button type="submit" name="import_file_btn" class="btn btn-primary">Shkarko nga Excel</button>
    </div>
</form>