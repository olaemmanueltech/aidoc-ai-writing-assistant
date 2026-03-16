<?php $page = 'import_new_users'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<div class="col-md-12">
    <div class="main-card mb-3 card">
        <form action="<?php echo URLROOT; ?>/users/import" method="post" autocomplete="off"
              enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header"><?php echo label('import_users'); ?></div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label class="control-label"><?php echo label('select_csv_file'); ?> <span
                                                class="symbol required"></span></label>
                                    <input type="file" class="form-control" name="users_csv"/>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="control-label"><?php echo label('user_role'); ?> <span
                                                class="symbol required"></span></label>
                                    <select data-show-subtext="true" data-live-search="true"
                                            class="form-control <?php echo selectpicker(); ?>" id="role_id"
                                            name="role_id" required>
                                        <option value=""></option>
                                        <?php foreach (roles() as $roles) { ?>
                                            <option value="<?php echo $roles->role_id; ?>"><?php echo $roles->role_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="update_existing_users"
                                           name="update_existing_users" value="1">
                                    <label class="form-check-label"
                                           for="update_existing_users"><?php echo label('update_existing_users'); ?></label>
                                </div>
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-wide float-end" type="submit">
                                        <?php echo label('import_users'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header"><?php echo label('sample_csv_format'); ?></div>
                            <div class="card-body">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#csvModal"><img class="w-100"
                                                                                                   src="<?php echo URLROOT . DEFAULT_IMAGES_FOLDER; ?>/csv_sample.png"/></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<div class="modal" id="csvModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <img class="w-100" src="<?php echo URLROOT . DEFAULT_IMAGES_FOLDER; ?>/csv_sample.png"/>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger"
                        data-bs-dismiss="modal"><?php echo label('close'); ?></button>
            </div>

        </div>
    </div>
</div>