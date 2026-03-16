<?php $page = 'details_of_package'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'package_nav.php'; ?>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('overview'); ?></div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('name'); ?></th>
                        <td><?php echo $data['package']->package_name; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('text_model'); ?></th>
                        <td><?php echo $data['package']->openai_model; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('duration'); ?></th>
                        <td><?php echo $data['package']->package_duration; ?> <?php echo $data['package']->package_duration_type; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('words'); ?></th>
                        <td><?php echo number_format($data['package']->package_words); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('accept_words_topup'); ?></th>
                        <td><?php echo yes_no_label($data['package']->accept_words_topup); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('maximum_result_length'); ?></th>
                        <td><?php echo $data['package']->package_maximum_result_length; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('images_model'); ?></th>
                        <td><?php echo $data['package']->openai_images_model; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('images'); ?></th>
                        <td><?php echo number_format($data['package']->package_images); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('accept_images_topup'); ?></th>
                        <td><?php echo yes_no_label($data['package']->accept_images_topup); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('cost'); ?></th>
                        <td><?php echo bold_currency_format($data['package']->package_cost); ?></td>
                    </tr>
                </table>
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
                                           id="add_feature<?php echo $feature->package_feature_id; ?>" <?php if (in_array($feature->package_feature_id, package_items_array($data['package']->package_id))) {
                                        echo 'checked';
                                    } ?>>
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
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('templates'); ?></div>
            <div class="card-body">

                <form action="<?php echo URLROOT; ?>/packages/add_package_template/<?php echo $data['package']->package_id; ?>"
                      method="post" autocomplete="off"
                      enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label><?php echo label('templates'); ?></label>
                                <select class="form-control <?php echo selectpicker(); ?> multiselect-selected-text w-100"
                                        multiple aria-label="Default select example" data-live-search="true"
                                        name="templates[]">
                                    <?php foreach (openai_templates() as $template) { ?>
                                        <option value="<?php echo $template->openai_template_id; ?>"><?php echo $template->openai_template_title; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <button class="btn btn-primary btn-wide float-end" type="submit">
                                <?php echo label('add_template'); ?>
                            </button>
                        </div>
                    </div>
                </form>
                <hr class="border border-primary">
                <?php if (package_templates($data['package']->package_id) == openai_templates()) { ?>
                    <?php echo label('all_templates'); ?>
                <?php } else { ?>
                    <table class="table table-striped table-hover">
                        <?php foreach (package_templates($data['package']->package_id) as $template) { ?>
                            <tr>
                                <td><?php echo openai_template($template->openai_template_id)->openai_template_icon; ?><?php echo openai_template($template->openai_template_id)->openai_template_title; ?></td>
                                <td class="text-end"><?php echo fa_link('packages', 'delete_template', $template->package_template_id, 'times'); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
                <!--<div class="row">
			<?php foreach (package_templates($data['package']->package_id) as $template) { ?>
        <div class="col-md-4">
			<a href="<?php echo URLROOT; ?>/documents/generate/<?php echo openai_template($template->openai_template_id)->openai_template_slug; ?>" class="text-reset">
                    <div class="card mb-3">
                    	<div class="card-body">
                    	<div class="card-text">
                    		<span class="fs-5 fw-bold pt-1"><?php echo openai_template($template->openai_template_id)->openai_template_icon; ?></span>
                    		<span class="fs-5 fw-bold"><?php echo openai_template($template->openai_template_id)->openai_template_title; ?></span>
                    		<span class="float-end pt-1"><i class="fa-solid fa-heart"></i></span>
                    	</div>
                    		<div class="card-text"><?php echo openai_template($template->openai_template_id)->openai_template_description; ?></div>
                    	</div>
                    </div>
                    </a>
                    </div>
			<?php } ?>
			</div>-->
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('languages'); ?></div>
            <div class="card-body">

                <form action="<?php echo URLROOT; ?>/packages/add_package_language/<?php echo $data['package']->package_id; ?>"
                      method="post" autocomplete="off"
                      enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label><?php echo label('languages'); ?></label>
                                <select class="form-control <?php echo selectpicker(); ?> multiselect-selected-text w-100"
                                        multiple aria-label="Default select example" data-live-search="true"
                                        name="languages[]">
                                    <?php foreach (languages() as $language) { ?>
                                        <option value="<?php echo $language->language_id; ?>"><?php echo $language->language; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <button class="btn btn-primary btn-wide float-end" type="submit">
                                <?php echo label('add_language'); ?>
                            </button>
                        </div>
                    </div>
                </form>
                <hr class="border border-primary">
                <?php if (package_languages($data['package']->package_id) == languages()) { ?>
                    <?php echo label('all_languages'); ?>
                <?php } else { ?>
                    <table class="table table-striped table-hover">
                        <?php foreach (package_languages($data['package']->package_id) as $language) { ?>
                            <tr>
                                <td><?php echo language_by_id($language->openai_language_id)->language; ?></td>
                                <td class="text-end"><?php echo fa_link('packages', 'delete_language', $language->package_language_id, 'times'); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<?php foreach (package_features() as $feature) { ?>
    <script>
        $(document).ready(function () {
            var delay = 2000;

            var package_id = "<?php echo $data['package']->package_id; ?>";
            var package_feature_id = "<?php echo $feature->package_feature_id; ?>";
            $('#add_feature' + package_feature_id).click(function (e) {
                if ($('#add_feature' + package_feature_id).is(":checked")) {
                    var action = 'delete';
                    var actionn = 'add';
                } else {
                    var action = 'add';
                    var actionn = 'delete';
                }

                e.preventDefault();
                $.ajax
                ({
                    type: "POST",
                    url: "<?php echo URLROOT; ?>/packages/" + actionn + "_package_item",
                    data: "package_id=" + package_id + "&package_feature_id=" + package_feature_id,
                    beforeSend: function () {
                        $('.message_box' + package_feature_id).html('<div class="spinner-border spinner-border-sm text-primary"></div>');
                    },
                    success: function (data) {
                        var result = jQuery.parseJSON(data);
                        setTimeout(function () {
                            $('.message_box' + package_feature_id).html('');
                        }, delay);
                        if (action == 'add') {
                            $('#add_feature' + package_feature_id).prop('checked', false);
                        } else {
                            $('#add_feature' + package_feature_id).prop('checked', true);
                        }
                    }
                });
            });
        });
    </script>
<?php } ?>
<div class="modal" id="edit_feature" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body"></div>
        </div>
    </div>
</div>

<script>

    function edit_feature(id) {
        $('.modal-body').load('<?php echo URLROOT; ?>/packages/edit_feature/' + id, function () {
            $('#edit_feature').modal({show: true});
        });
    }
</script>