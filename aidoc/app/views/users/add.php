<?php $page = 'add_new_user'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/users/add" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('user_role'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="role_id"
                                        name="role_id" required>
                                    <option value="<?php echo !empty($data['role_id']) ? $data['role_id'] : ''; ?>"><?php echo !empty($data['role_id']) ? role($data['role_id'])->role_name : ''; ?></option>
                                    <?php foreach (roles() as $roles) { ?>
                                        <option value="<?php echo $roles->role_id; ?>"><?php echo $roles->role_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('username'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text"
                                       value="<?php echo !empty($data['username']) ? $data['username'] : ''; ?>"
                                       class="form-control" id="username" name="username" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('first_name'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text"
                                       value="<?php echo !empty($data['firstname']) ? $data['firstname'] : ''; ?>"
                                       class="form-control" id="firstname" name="firstname" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('last_name'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text"
                                       value="<?php echo !empty($data['lastname']) ? $data['lastname'] : ''; ?>"
                                       class="form-control" id="lastname" name="lastname" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('email_address'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="email" value="<?php echo !empty($data['email']) ? $data['email'] : ''; ?>"
                                       class="form-control" id="email" name="email" required>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="control-label"><?php echo label('country_code'); ?> <span
                                                    class="symbol required"></span></label>
                                        <select data-show-subtext="true" data-live-search="true"
                                                class="form-control <?php echo selectpicker(); ?>" id="calling_code"
                                                name="calling_code" required>
                                            <option value="<?php echo !empty($data['calling_code']) ? $data['calling_code'] : ''; ?>"><?php echo !empty($data['calling_code']) ? $data['calling_code'] : ''; ?></option>
                                            <?php foreach (countries() as $countries) { ?>
                                                <option value="<?php echo $countries->calling_code; ?>"><?php echo $countries->short_name; ?>
                                                    (+<?php echo $countries->calling_code; ?>)
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group mb-3">
                                        <label class="control-label"><?php echo label('phone_number'); ?> <span
                                                    class="symbol required"></span></label>
                                        <input type="number"
                                               value="<?php echo !empty($data['phone']) ? $data['phone'] : ''; ?>"
                                               class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('password'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo uid(6); ?>" class="form-control" name="password"
                                       id="password" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('country'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="country_id"
                                        name="country_id" required>
                                    <option value="<?php echo !empty($data['country_id']) ? $data['country_id'] : ''; ?>"><?php echo !empty($data['country_id']) ? country($data['country_id'])->short_name : ''; ?></option>
                                    <?php foreach (countries() as $countries) { ?>
                                        <option value="<?php echo $countries->country_id; ?>"><?php echo $countries->short_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('city'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo !empty($data['city']) ? $data['city'] : ''; ?>"
                                       class="form-control" name="city" id="city">
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('state'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo !empty($data['state']) ? $data['state'] : ''; ?>"
                                       class="form-control" id="state" name="state" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('postal_code'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text"
                                       value="<?php echo !empty($data['postal_code']) ? $data['postal_code'] : ''; ?>"
                                       class="form-control" id="postal_code" name="postal_code" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('zip_code'); ?> <span
                                            class="symbol required"></span></label>
                                <input class="form-control"
                                       value="<?php echo !empty($data['zip_code']) ? $data['zip_code'] : ''; ?>"
                                       type="text" name="zip_code" id="zip_code" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('street'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo !empty($data['street']) ? $data['street'] : ''; ?>"
                                       class="form-control" id="street" name="street" required>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <button class="btn btn-primary btn-wide float-end" type="submit">
                                <?php echo label('add_user'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>