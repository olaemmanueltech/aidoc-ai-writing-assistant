<?php $page = 'edit_user'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'user_navigation.php'; ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/users/edit/<?php echo $data['user']->user_id; ?>" method="post"
                  autocomplete="off" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('user_role'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="role_id" name="role_id"
                                        disabled="true">
                                    <option value=""></option>
                                    <?php foreach (roles() as $roles) { ?>
                                        <option value="<?php echo $roles->role_id; ?>" <?php if ($data['user']->role_id == $roles->role_id) {
                                            echo 'selected';
                                        } ?>><?php echo $roles->role_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('first_name'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" placeholder="Insert your First Name"
                                       value="<?php echo $data['user']->firstname; ?>" class="form-control"
                                       id="firstname" name="firstname" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('last_name'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" placeholder="Insert your Last Name"
                                       value="<?php echo $data['user']->lastname; ?>" class="form-control" id="lastname"
                                       name="lastname" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('email_address'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="email" placeholder="Insert your Email Address"
                                       value="<?php echo $data['user']->email; ?>" class="form-control" id="email"
                                       name="email" required>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="control-label"><?php echo label('country_code'); ?> <span
                                                    class="symbol required"></span></label>
                                        <select data-show-subtext="true" data-live-search="true"
                                                class="form-control <?php echo selectpicker(); ?>" id="calling_code"
                                                name="calling_code" required>
                                            <option value="<?php echo $data['user']->calling_code; ?>"><?php echo $data['user']->calling_code; ?></option>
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
                                        <input type="number" placeholder="Insert your Phone Number"
                                               value="<?php echo $data['user']->phone; ?>" class="form-control"
                                               id="phone" name="phone" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('country'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="country_id"
                                        name="country_id" required>
                                    <option value="<?php echo $data['user']->country_id; ?>"><?php echo !empty($data['user']->country_id) ? country($data['user']->country_id)->short_name : ''; ?></option>
                                    <?php foreach (countries() as $countries) { ?>
                                        <option value="<?php echo $countries->country_id; ?>"><?php echo $countries->short_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('city'); ?> <span
                                            class="symbol required"></span></label>
                                <input class="form-control" type="text" value="<?php echo $data['user']->city; ?>"
                                       placeholder="Insert your City" name="city" id="city" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('state'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo $data['user']->state; ?>"
                                       placeholder="Insert your State" class="form-control" id="state" name="state"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('postal_code'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo $data['user']->postal_code; ?>"
                                       placeholder="Insert your Postal Code" class="form-control" id="postal_code"
                                       name="postal_code" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('zip_code'); ?> <span
                                            class="symbol required"></span></label>
                                <input class="form-control" value="<?php echo $data['user']->zip_code; ?>"
                                       placeholder="Zip Code" type="text" name="zip_code" id="zip_code" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('street'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" value="<?php echo $data['user']->street; ?>"
                                       placeholder="Insert your Street" class="form-control" id="street" name="street"
                                       required>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <button class="btn btn-primary btn-wide float-end" type="submit">
                                <?php echo label('update_user'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>