<?php $page = 'company_details'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
    <div class="main-card mb-3 card">
        <div class="card-body">
            <form class="row" action="<?php echo URLROOT; ?>/users/company" method="post"
                  autocomplete="off" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('company_name'); ?><span
                                        class="symbol required"></span></label>
                            <input type="text" value="<?php echo company(company_id())->company_name; ?>"
                                   class="form-control" id="company_name" name="company_name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('street'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="text" value="<?php echo company(company_id())->company_street; ?>"
                                   class="form-control" id="company_street" name="company_street" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('city'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="text" value="<?php echo company(company_id())->company_city; ?>"
                                   class="form-control" id="company_city" name="company_city" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('state'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="text" value="<?php echo company(company_id())->company_state; ?>"
                                   class="form-control" id="company_state" name="company_state" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('zip'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="text" value="<?php echo company(company_id())->company_zip; ?>"
                                   class="form-control" id="company_zip" name="company_zip" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('website'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="url" value="<?php echo company(company_id())->company_website; ?>"
                                   class="form-control" id="company_website" name="company_website" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('email'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="email" value="<?php echo company(company_id())->company_email; ?>"
                                   class="form-control" id="company_email" name="company_email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('phone'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="text" value="<?php echo company(company_id())->company_phone; ?>"
                                   class="form-control" id="company_phone" name="company_phone" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('country'); ?> <span
                                        class="symbol required"></span></label>
                            <select data-show-subtext="true" data-live-search="true"
                                    class="form-control <?php echo selectpicker(); ?>" id="company_country_id"
                                    name="company_country_id" class="form-control" required>
                                <option value="<?php echo !empty(company(company_id())->company_country_id) ? company(company_id())->company_country_id : ''; ?>"><?php echo !empty(company(company_id())->company_country_id) ? country(company(company_id())->company_country_id)->short_name : label('select_your_country'); ?></option>
                                <?php foreach (countries() as $countries) { ?>
                                    <option value="<?php echo $countries->country_id; ?>"><?php echo $countries->short_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('tax'); ?> <span
                                        class="symbol required"></span></label>
                            <div class="input-group">
                                <input type="number" value="<?php echo company(company_id())->company_tax; ?>"
                                       class="form-control" id="company_tax" name="company_tax" required>
                                <span class="input-group-addon"></span>
                                <div class="input-group-prepend"><span class="input-group-text">%</span></div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('commission_rate'); ?> <span
                                        class="symbol required"></span></label>
                            <div class="input-group">
                                <input type="number" value="<?php echo company(company_id())->commission_rate; ?>"
                                       class="form-control" id="commission_rate" name="commission_rate" required>
                                <span class="input-group-addon"></span>
                                <div class="input-group-prepend"><span class="input-group-text">%</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('homepage_title'); ?> <span
                                        class="symbol required"></span></label>
                            <input type="text" name="company_title"
                                   value="<?php echo company(company_id())->company_title; ?>" class="form-control"
                                   required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="control-label">
                                <?php echo label('homepage_description'); ?> <span class="symbol required"></span>
                            </label>
                            <textarea class="ckeditor form-control" id="editor2"
                                      name="company_subtitle"><?php echo company(company_id())->company_subtitle; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <button class="btn btn-primary btn-wide float-end" type="submit">
                            <?php echo label('update_company_profile'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>