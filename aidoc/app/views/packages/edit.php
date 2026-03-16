<?php $page = 'edit_package'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'package_nav.php'; ?>
<form action="<?php echo URLROOT; ?>/packages/edit/<?php echo $data['package']->package_id; ?>" method="post"
      autocomplete="off" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-12">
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
				                <option value="<?php echo $model->openai_model; ?>" <?php if ($model->openai_model == $data['package']->openai_model) {
                            echo "selected";
                        } ?>>
				                    <?php echo $model->openai_model_type; ?> (<?php echo $model->openai_model; ?>)
				                </option>
				            <?php endforeach; ?>
				        </optgroup>
				    <?php endforeach; ?>

				</select>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('package_name'); ?></label>
                <input type="text" id="package_name" name="package_name"
                       value="<?php echo $data['package']->package_name; ?>" class="form-control" required/>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('package_duration'); ?></label>
                <input type="text" id="package_duration" name="package_duration"
                       value="<?php echo $data['package']->package_duration; ?>" class="form-control" required/>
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
                    <input type="text" id="package_words" name="package_words" value="<?php echo $data['package']->package_words; ?>" class="form-control" required/>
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
                       value="1" <?php echo !empty($data['package']->accept_words_topup) ? 'checked' : ''; ?>>
            </div>
            </div>
            </div>
            <div class="col">
            <div class="form-group mb-3">
                <label class="form-check-label"
                       for="accept_words_model_selection"> <?php echo label('accept_words_model_selection'); ?></label>
            <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" id="accept_words_model_selection" name="accept_words_model_selection"
                       value="1" <?php echo !empty($data['package']->accept_words_model_selection) ? 'checked' : ''; ?>>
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
				                <option value="<?php echo $model->openai_model; ?>" <?php if ($model->openai_model == $data['package']->openai_images_model) {
                            echo "selected";
                        } ?>>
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
                    <input type="text" id="package_images" name="package_images" value="<?php echo $data['package']->package_images; ?>" class="form-control" required/>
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
                       value="1" <?php echo !empty($data['package']->accept_images_topup) ? 'checked' : ''; ?>>
            </div>
            </div>
            </div>
            <div class="col">
            <div class="form-group mb-3">
                <label class="form-check-label"
                       for="accept_images_model_selection"> <?php echo label('accept_images_model_selection'); ?></label>
            <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" id="accept_images_model_selection" name="accept_images_model_selection"
                       value="1" <?php echo !empty($data['package']->accept_images_model_selection) ? 'checked' : ''; ?>>
            </div>
            </div>
            </div>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('maximum_result_length'); ?></label>
                <input type="number" id="package_maximum_result_length" name="package_maximum_result_length"
                       class="form-control" value="<?php echo $data['package']->package_maximum_result_length; ?>"
                       max="<?php echo $data['package']->package_maximum_result_length; ?>" required/>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('cost'); ?></label>
                <div class="input-group">
                    <span class="input-group-text"><?php echo useCurrency(); ?></span>
                    <input type="text" id="package_cost" name="package_cost"
                           value="<?php echo $data['package']->package_cost; ?>" class="form-control" required/>
                </div>
            </div>
            <div class="form-group mb-3">
                <button class="btn btn-primary btn-wide float-end" type="submit">
                    <?php echo label('update_package'); ?>
                </button>
            </div>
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
