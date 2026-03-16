<?php $page = 'edit_openai_template'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'openai_template_navigation.php'; ?>
<div class="main-card mb-3 card">
    <form action="<?php echo URLROOT; ?>/templates/edit/<?php echo $data['openai_template']->openai_template_id; ?>"
          method="post" autocomplete="off" enctype="multipart/form-data">
        <div class="card-body">
            <div class="row">
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('title'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo $data['openai_template']->openai_template_title; ?>"
                           class="form-control" id="openai_template_title" name="openai_template_title">
                </div>
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('icon'); ?> <span
                                class="symbol required"></span></label>
                    <textarea class="form-control" id="editor2"
                              name="openai_template_icon"><?php echo $data['openai_template']->openai_template_icon; ?></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('description'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text"
                           value="<?php echo $data['openai_template']->openai_template_description; ?>"
                           class="form-control" id="openai_template_description" name="openai_template_description">
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">
                                <?php echo label('name'); ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label">
                                <?php echo label('description'); ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">
                                <?php echo label('type'); ?> <span class="symbol required"></span>
                            </label>
                        </div>
                    </div>
                    <?php foreach (openai_template_fields($data['openai_template']->openai_template_id) as $field) { ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <input type="hidden" class="form-control" id="openai_template_field_id"
                                       name="openai_template_field_id[]"
                                       value="<?php echo $field->openai_template_field_id; ?>">
                                <input type="text" class="form-control" id="openai_template_field_name"
                                       name="openai_template_field_name[]"
                                       value="<?php echo $field->openai_template_field_label; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <input type="text" class="form-control" id="openai_template_field_placeholder"
                                       name="openai_template_field_placeholder[]"
                                       value="<?php echo $field->openai_template_field_placeholder; ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>"
                                        id="openai_template_field_type"
                                        name="openai_template_field_type[]">
                                    <option value="textbox" <?php if ($field->openai_template_field_type == 'textbox') {
                                        echo 'selected';
                                    } ?>><?php echo label('textbox'); ?></option>
                                    <option value="textarea" <?php if ($field->openai_template_field_type == 'textarea') {
                                        echo 'selected';
                                    } ?>><?php echo label('textarea'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group mb-3">
                                <a href="<?php echo URLROOT; ?>/templates/delete_openai_template_field/<?php echo $field->openai_template_field_id; ?>"
                                   class="remove_button"><i class="fa-solid fa-trash fa-2x" style="color:red"></i></a>
                            </div>
                        </div>
                    <?php } ?>

                    <span class="responds"></span>

                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" id="openai_template_field_name"
                                   name="openai_template_field_name[]">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <input type="text" class="form-control" id="openai_template_field_placeholder"
                                   name="openai_template_field_placeholder[]">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <select data-show-subtext="true" data-live-search="true"
                                    class="form-control <?php echo selectpicker(); ?>" id="openai_template_field_type"
                                    name="openai_template_field_type[]">
                                <option value="textbox"><?php echo label('textbox'); ?></option>
                                <option value="textarea"><?php echo label('textarea'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <a href="javascript:void(0);" class="add_button"
                               title="<?php echo label('add_field'); ?>"><i class="fa-solid fa-plus fa-2x"
                                                                            style="color:green"></i></a>
                        </div>
                    </div>
                </div>


                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('prompt'); ?></label>
                    <textarea class="form-control" id="editor2"
                              name="openai_template_prompt"><?php echo $data['openai_template']->openai_template_prompt; ?></textarea>
                </div>

                <div class="form-group mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('update_openai_template'); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<?php
    $defined = '<div class="row mb-3"><div class="col-md-4"><div class="form-group"><input type="text" class="form-control" id="openai_template_field_name" name="openai_template_field_name[]"></div></div><div class="col-md-4"><div class="form-group"><input type="text" class="form-control" id="openai_template_field_placeholder" name="openai_template_field_placeholder[]"></div></div><div class="col-md-3"><div class="form-group"><select data-show-subtext="true" data-live-search="true"class="form-control ' . selectpicker() . '" id="openai_template_field_type" name="openai_template_field_type[]"><option value="textbox">' . label('textbox') . '</option><option value="textarea">' . label('textarea') . '</option></select></div></div><div class="col-md-1"><div class="form-group mb-3"><a href="javascript:void(0);" class="remove_button"><i class="fa-solid fa-trash fa-2x" style="color:red"></i></a></div></div><span class="remove_remove_button"></span></div>';
?>

<script type="text/javascript">
    $(document).ready(function () {
        var DEFINEDUSERS = '<?php echo $defined; ?>';
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.responds'); //Input field wrapper
        var fieldHTML = DEFINEDUSERS; //New input field html
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function () {
            //Check maximum number of input fields
            if (x < maxField) {
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
                $('.selectpicker').selectpicker('refresh');
            }
        });

        $(wrapper).on('click', '.remove_button', function (e) {
            $(".remove_remove_button").last().click();
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_remove_button', function (e) {
            e.preventDefault();
            $(this).parent('div.row').last().remove(); //Remove field html
            x--; //Decrement field counter
        });
    });
</script>