<?php $page = 'add_package'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<form action="<?php echo URLROOT; ?>/packages/add" method="post" autocomplete="off"
      enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label><?php echo label('text_model'); ?></label>
                <?php
                // Create an array to group models by vendor
				$models_by_vendor = [];

				foreach (openai_models() as $model) {
				    if (!empty($model->openai_model_endpoint) && $model->openai_model_usage_type == 'chat') {
				        $models_by_vendor[$model->openai_model_vendor][] = $model;
				    }
				}
				?>

				<select data-show-subtext="true" data-live-search="true" 
				        class="form-select" id="openai_model" name="openai_model" 
				        data-container="body" required>
				        
				        <option value=""></option>
				        
				    <?php foreach ($models_by_vendor as $vendor => $models): ?>
				        <optgroup label="<?php echo label($vendor); ?>">
				            <?php foreach ($models as $model): ?>
				                <option value="<?php echo $model->openai_model; ?>">
				                    <?php echo $model->openai_model_type; ?> (<?php echo $model->openai_model; ?>)
				                </option>
				            <?php endforeach; ?>
				        </optgroup>
				    <?php endforeach; ?>

				</select>
            </div>
            <div class="form-group mb-3">
                <label class="control-label"><?php echo label('package_name'); ?> <span
                            class="symbol required"></span></label>
                <input type="text"
                       class="form-control" name="package_name" required>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('package_duration'); ?></label>
                <input type="text" id="package_duration" name="package_duration" class="form-control" required/>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('package_duration_type'); ?></label>
                <select data-show-subtext="true" data-live-search="true"
                        class="form-control <?php echo selectpicker(); ?>"
                        id="duration_type" name="package_duration_type"
                        data-container="body"
                        required>
                    <option value=""></option>
                    <?php foreach (duration_types() as $duration_type) { ?>
                        <option value="<?php echo $duration_type->duration_type_name; ?>" <?php if ($duration_type->duration_type_name == 'months') {
                            echo "selected";
                        } ?>><?php echo label($duration_type->duration_type_name); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="row">
            <div class="col">
            <div class="form-group mb-3">
                <label><?php echo label('number_of_words'); ?></label>
                <div class="input-group">
                    <input type="text" id="package_words" name="package_words" class="form-control" required/>
                    <span class="input-group-text"><?php echo label('words'); ?></span>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="form-group mb-3">
                <label class="form-check-label"
                       for="accept_words_topup"> <?php echo label('accept_words_topup'); ?></label>
            <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" id="accept_words_topup" name="accept_words_topup"
                       value="1">
            </div>
            </div>
            </div>
            <div class="col">
            <div class="form-group mb-3">
                <label class="form-check-label"
                       for="accept_words_topup"> <?php echo label('accept_words_model_selection'); ?></label>
            <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" id="accept_words_model_selection" name="accept_words_model_selection"
                       value="1">
            </div>
            </div>
            </div>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('images_model'); ?></label>
                <?php
                // Create an array to group models by vendor
				$models_by_vendor = [];

				foreach (openai_models() as $model) {
				    if (!empty($model->openai_model_endpoint) && $model->openai_model_usage_type == 'images') {
				        $models_by_vendor[$model->openai_model_vendor][] = $model;
				    }
				}
				?>

				<select data-show-subtext="true" data-live-search="true" 
				        class="form-select" id="openai_images_model" name="openai_images_model" 
				        data-container="body" required>
				        
				        <option value=""></option>
				        
				    <?php foreach ($models_by_vendor as $vendor => $models): ?>
				        <optgroup label="<?php echo label($vendor); ?>">
				            <?php foreach ($models as $model): ?>
				                <option value="<?php echo $model->openai_model; ?>">
				                    <?php echo $model->openai_model_type; ?> (<?php echo $model->openai_model; ?>)
				                </option>
				            <?php endforeach; ?>
				        </optgroup>
				    <?php endforeach; ?>

				</select>
            </div>
            <div class="row">
            <div class="col">
            <div class="form-group mb-3">
                <label><?php echo label('number_of_images'); ?></label>
                <div class="input-group">
                    <input type="text" id="package_images" name="package_images" class="form-control" required/>
                    <span class="input-group-text"><?php echo label('images'); ?></span>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="form-group mb-3">
                <label class="form-check-label"
                       for="accept_words_topup"> <?php echo label('accept_images_topup'); ?></label>
            <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" id="accept_images_topup" name="accept_images_topup"
                       value="1">
            </div>
            </div>
            </div>
            <div class="col">
            <div class="form-group mb-3">
                <label class="form-check-label"
                       for="accept_words_topup"> <?php echo label('accept_images_model_selection'); ?></label>
            <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" id="accept_images_model_selection" name="accept_images_model_selection"
                       value="1">
            </div>
            </div>
            </div>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('maximum_result_length'); ?></label>
                <input type="number" id="package_maximum_result_length" name="package_maximum_result_length"
                       class="form-control"
                       value="<?php echo openai_model_by_id('gpt-3.5-turbo')->openai_model_tokens; ?>"
                       max="<?php echo openai_model_by_id('gpt-3.5-turbo')->openai_model_tokens; ?>" required/>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('templates'); ?> <a href="#" title="<?php echo label('description'); ?>"
                                                            data-bs-toggle="popover" data-bs-trigger="hover"
                                                            data-bs-content="<?php echo label('leave_blank_if_you_want_to_have_all_templates_in_the_package'); ?>">
                        <i class="fa-solid fa-question"></i></a></label>
                <select class="form-control <?php echo selectpicker(); ?> multiselect-selected-text w-100" multiple
                        aria-label="Default select example" data-live-search="true" name="templates[]">
                    <?php foreach (openai_templates() as $template) { ?>
                        <option value="<?php echo $template->openai_template_id; ?>"><?php echo $template->openai_template_title; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('languages'); ?> <a href="#" title="<?php echo label('description'); ?>"
                                                            data-bs-toggle="popover" data-bs-trigger="hover"
                                                            data-bs-content="<?php echo label('leave_blank_if_you_want_to_have_all_languages_in_the_package'); ?>">
                        <i class="fa-solid fa-question"></i></a></label>
                <select class="form-control <?php echo selectpicker(); ?> multiselect-selected-text w-100" multiple
                        aria-label="Default select example" data-live-search="true" name="languages[]">
                    <?php foreach (languages() as $language) { ?>
                        <option value="<?php echo $language->language_id; ?>"><?php echo $language->language; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('package_cost'); ?></label>
                <div class="input-group">
                    <span class="input-group-text"><?php echo useCurrency(); ?></span>
                    <input type="text" id="package_cost" name="package_cost" class="form-control" required/>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header"><?php echo label('features'); ?></div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <?php foreach (package_features() as $feature) { ?>
                            <tr>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox"
                                               id="add_feature<?php echo $feature->package_feature_id; ?>"
                                               name="features[]" value="<?php echo $feature->package_feature_id; ?>">
                                        <label class="form-check-label"
                                               for="<?php echo $feature->package_feature_id; ?>"><span
                                                    class="message_box<?php echo $feature->package_feature_id; ?>"></span> <?php echo $feature->package_feature_description; ?>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('add_package'); ?>
            </button>
        </div>
    </div>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    $(document).ready(function () {
        $("#openai_model").change(function () {
            var openai_model_id = $('#openai_model').find(":selected").val();
            $.ajax({
                url: "<?php echo URLROOT; ?>/packages/openai_model/" + openai_model_id,
                type: 'GET',
                dataType: 'json', // added data type
                success: function (res) {
                    $("#package_maximum_result_length").val(res.openai_model_tokens);
                    $('#package_maximum_result_length').attr('max', res.openai_model_tokens);
                }
            });
        });
    });
</script>
<script>
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    })
</script>