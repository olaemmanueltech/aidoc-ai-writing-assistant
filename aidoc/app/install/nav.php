<?php if (!isset($_GET['step'])) {
    header("Location:requirements.php?step=1");
    die();
}
?>
<div class="row">
    <form class="form-inline">
        <div class="form-group card-<?php if ($_GET['step'] >= 1) {
            echo 'primary';
        } else {
            echo 'primary';
        } ?> col-md-2"><label class="text-large text-bold text-<?php if ($_GET['step'] >= 1) {
                echo 'white';
            } else {
                echo 'white';
            } ?>">Requirements</label></div>
        <div class="form-group card-<?php if ($_GET['step'] >= 2) {
            echo 'primary';
        } else {
            echo 'white';
        } ?> col-md-2"><label class="text-large text-bold text-<?php if ($_GET['step'] >= 2) {
                echo 'white';
            } else {
                echo 'dark';
            } ?>">Database Setup</label></div>
        <div class="form-group card-<?php if ($_GET['step'] >= 3) {
            echo 'primary';
        } else {
            echo 'white';
        } ?> col-md-3"><label class="text-large text-bold text-<?php if ($_GET['step'] >= 3) {
                echo 'white';
            } else {
                echo 'dark';
            } ?>">Company Profile</label></div>
        <div class="form-group card-<?php if ($_GET['step'] >= 4) {
            echo 'primary';
        } else {
            echo 'white';
        } ?> col-md-3"><label class="text-large text-bold text-<?php if ($_GET['step'] >= 4) {
                echo 'white';
            } else {
                echo 'dark';
            } ?>">Your Profile</label></div>
        <div class="form-group card-<?php if ($_GET['step'] >= 5) {
            echo 'primary';
        } else {
            echo 'white';
        } ?> col-md-2"><label class="text-large text-bold text-<?php if ($_GET['step'] >= 5) {
                echo 'white';
            } else {
                echo 'dark';
            } ?>">Complete</label></div>
    </form>
</div>