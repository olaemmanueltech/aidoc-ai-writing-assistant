<?php $page = 'change_user_role'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'user_navigation.php'; ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/users/change_role/<?php echo $data['user']->user_id; ?>" method="post"
                  autocomplete="off" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('user_role'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="role_id" name="role_id"
                                        required>
                                    <option value=""></option>
                                    <?php foreach (roles() as $roles) { ?>
                                        <option value="<?php echo $roles->role_id; ?>" <?php if ($data['user']->role_id == $roles->role_id) {
                                            echo "selected";
                                        } ?>><?php echo $roles->role_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('change_role'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>