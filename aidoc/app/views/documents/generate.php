<?php $page = 'generate'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<span class="completion_result fw-bold"></span>
<div class="card my-3">
<span class=" mx-1 my-1">
                           <div class="row">
                           <div class="col-sm-4">
                            <div class="form-group">
                                <input type="text" placeholder="<?php echo label('untitled_document'); ?>"
                                       class="form-control" id="document_subject" name="document_subject" required>
                            </div>
                            </div>
                           <div class="col-sm-1">
                            	<button class="btn btn-primary float-end save_text">
                                    <?php echo label('save'); ?>
                                </button>
                                </div>
                           <div class="col-sm-7">
                            	<span class="fw-bold float-end mx-5 mt-1">
	                            	<span class="text-muted"><?php echo label('words'); ?>:</span> <span
                                            class="completion_words me-3">0</span>
	                            	<span class="text-muted"><?php echo label('characters'); ?>:</span> <span
                                            class="completion_characters me-3">0</span>
	                            	<button class="btn btn-light"
                                            onclick="Export2Pdf('editor1', <?php echo time(); ?>);"><i
                                                class="fa-solid fa-file-pdf" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('export_as_pdf_document'); ?>"></i></button>
	                            	<button class="btn btn-light"
                                            onclick="Export2Word('editor1', <?php echo time(); ?>);"><i
                                                class="fa-solid fa-file-word" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('export_as_word_document'); ?>"></i></button>
	                            	<button class="btn btn-light"
                                            onclick="Export2Text('editor1', <?php echo time(); ?>);"><i
                                                class="fa-solid fa-file-text" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('export_as_text_document'); ?>"></i></button>
	                            	<button class="btn btn-light" onclick="CopyText('editor1', <?php echo time(); ?>);"><i
                                                class="fa-solid fa-copy" data-bs-toggle="tooltip"
                                                data-bs-placement="bottom"
                                                data-bs-title="<?php echo label('copy_text'); ?>"></i></button>
	                            	<button class="btn btn-light send_email"><i class="fa-solid fa-at"
                                                                                data-bs-toggle="tooltip"
                                                                                data-bs-placement="bottom"
                                                                                data-bs-title="<?php echo label('email_text'); ?>"></i></button>
                            	</span>
                        </div>
                        </div>
</span>
</div>
<form method="post" autocomplete="off" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <?php
                        $favourite = favourite_by_template($data['openai_template']->openai_template_id, user_id());
                        $attributes = template_attributes($data['openai_template']->openai_template_id, user_id());
                    ?>
                    <div class="float-start"><?php echo $data['openai_template']->openai_template_icon; ?><?php echo $data['openai_template']->openai_template_title; ?></div>
                    <div class="ms-auto">
                        <form id="openai_template_id<?php echo $data['openai_template']->openai_template_id; ?>"
                              action="<?php echo URLROOT; ?>/favourites/<?php echo $attributes->action; ?>/<?php echo !empty($favourite) ? $favourite->favourite_id : NULL; ?>"
                              method="post" autocomplete="off" enctype="multipart/form-data">
                            <input type="hidden" id="openai_template_id" name="openai_template_id"
                                   value="<?php echo $data['openai_template']->openai_template_id; ?>"/>
                            <i class="float-end <?php echo $attributes->action_icon; ?>" data-bs-toggle="tooltip"
                               data-bs-placement="bottom" title="<?php echo $attributes->action_title; ?>"
                               onclick="document.getElementById('openai_template_id<?php echo $data['openai_template']->openai_template_id; ?>').submit();"></i>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <?php echo $data['openai_template']->openai_template_description; ?>
                    <hr class="border-bottom">
                        <div class="form-group mb-3 model-div">
                            <label class="control-label"><?php echo label('model'); ?> <span
                                        class="symbol required"></span></label>
                            <select class="form-select" id="model"
                                    name="model" required>
                                <option></option>
                                    <optgroup label="<?php echo label('openai'); ?>">
	                                    <?php foreach(openai_models() as $model){ ?>
		                                    <?php if($model->openai_model_usage_type=='chat'){ ?>
			                                	<option value="<?php echo $model->openai_model; ?>"><?php echo $model->openai_model_type; ?> (<?php echo $model->openai_model; ?>)</option>
			                                <?php } ?>
		                                <?php } ?>
	                                </optgroup>
                                    
                            </select>
                        </div>
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('language'); ?> <span
                                    class="symbol required"></span></label>
                        <select data-show-subtext="true" data-live-search="true"
                                class="form-control <?php echo selectpicker(); ?>" id="language"
                                name="language" required>
                            <option value="<?php echo !empty(getOption('default_language')) ? language(getOption('default_language'))->language : NULL; ?>"><?php echo !empty(getOption('default_language')) ? language(getOption('default_language'))->language : NULL; ?></option>
                            <?php foreach (languages() as $language) { ?>
                                <?php if (in_array($language->language_id, package_languages_array($data['subscription']->package_id))) { ?>
                                    <option value="<?php echo $language->language; ?>"><?php echo $language->language; ?> </option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                    <?php foreach (openai_template_fields($data['openai_template']->openai_template_id) as $field) { ?>
                        <div class="form-group mb-3">
                            <label><?php echo $field->openai_template_field_label; ?> <?php if ($field->openai_template_field_required) { ?>
                                    <span class="symbol required"></span> <?php } ?></label>
                            <?php if ($field->openai_template_field_type == 'textarea') { ?>
                                <textarea class="form-control" id="<?php echo $field->openai_template_field_name; ?>"
                                          name="<?php echo $field->openai_template_field_name; ?>"
                                          placeholder="<?php echo $field->openai_template_field_placeholder; ?>" <?php if ($field->openai_template_field_required) { ?> required <?php } ?>></textarea>
                            <?php } elseif ($field->openai_template_field_type == 'textbox') { ?>
                                <input type="text" id="<?php echo $field->openai_template_field_name; ?>"
                                       name="<?php echo $field->openai_template_field_name; ?>" class="form-control"
                                       placeholder="<?php echo $field->openai_template_field_placeholder; ?>" <?php if ($field->openai_template_field_required) { ?> required <?php } ?>/>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('tone'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="tone"
                                        name="tone" required>
                                    <option value=""></option>
                                    <?php foreach (openai_tones() as $tone) { ?>
                                        <option value="<?php echo $tone->openai_tone; ?>"><?php echo $tone->openai_tone; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('creativity'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="temperature"
                                        name="temperature" required>
                                    <option value=""></option>
                                    <option value="2"><?php echo label('high'); ?> (2)</option>
                                    <option value="1"><?php echo label('average'); ?> (1)</option>
                                    <option value="0"><?php echo label('low'); ?> (0)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('number_of_results'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" id="n"
                                        name="n" required>
                                    <option value=""></option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('maximum_result_length'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="number" min="1"
                                       class="form-control" id="words" name="words"
                                       value="<?php echo $data['package_maximum_result_length']; ?>"
                                       max="<?php echo $data['package_maximum_result_length']; ?>" required>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <button class="w-100 btn btn-primary float-end generate_text" type="submit">
                                <input type="hidden" id="openai_template_slug" name="openai_template_slug"
                                       value="<?php echo $data['openai_template']->openai_template_slug; ?>">
                                <?php echo label('generate'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="form-group mb-3">
                                <textarea id="editor1" name="document"
                                          class="form-control ckeditor completion_text"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
$(document).ready(function(){
    var model = "<?php echo package($data['subscription']->package_id)->openai_model; ?>";
    var accept_words_model_selection = "<?php echo package($data['subscription']->package_id)->accept_words_model_selection; ?>";
	$("#model").val(model);
	if(accept_words_model_selection==1){
		$('.model-div').show();
	}else{
		$('.model-div').hide();
	}
});
</script>
<script>
    $(document).ready(function () {
        var delay = 2000;
        $('.generate_text').click(function (e) {
            e.preventDefault();

            var _this = $(this) //click button
            var existingHTML = _this.html() //store exiting button HTML

            var model = $('#model').val();
            if(model === undefined){
				var model = '';
			}
            var openai_template_slug = $('#openai_template_slug').val();
            var language = $('#language').val();
            <?php foreach(openai_template_fields($data['openai_template']->openai_template_id) as $field){ ?>
            var <?php echo $field->openai_template_field_name; ?> =
            $('#<?php echo $field->openai_template_field_name; ?>').val();
            <?php } ?>
            //var sub_title = $('#sub_title').val();
            var temperature = $('#temperature').val();
            var n = $('#n').val();
            var words = $('#words').val();
            var tone = $('#tone').val();

            $.ajax
            ({
                type: "POST",
                url: "<?php echo URLROOT; ?>/documents/generate_text",
                data:
                    "openai_template_slug=" + openai_template_slug +
                    "&&language=" + language +
                    <?php foreach(openai_template_fields($data['openai_template']->openai_template_id) as $field){ ?>
                    //var <?php echo $field->openai_template_field_name; ?> = $('#<?php echo $field->openai_template_field_name; ?>').val();
                    "&&<?php echo $field->openai_template_field_name; ?>="+<?php echo $field->openai_template_field_name; ?>+
                <?php } ?>
                "&&temperature="+temperature +
                    "&&n=" + n +
                    "&&words=" + words +
                    "&&tone=" + tone +
                    "&&model=" + model,
                beforeSend: function () {
                    $(".generate_text").attr("disabled", "disabled");
                    $('.generate_text').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <?php echo label('generating'); ?>...');

                },
                success: function (data) {
                    var result = jQuery.parseJSON(data);
                    setTimeout(function () {
                        if (result.status == "success") {
                            $('.completion_words').html(result.words_count);
                            $('.completion_characters').html(result.characters_count);
                            CKEDITOR.instances['editor1'].setData(result.text);
                            $('.completion_result').html('<div class="alert alert-success" id="msg-flash">' + result.message + '</div>');
                            $(".user_remaining_words").each(function () {
                                $(this).prop("Counter", result.old_tokens).animate(
                                    {
                                        Counter: result.current_tokens,
                                    },
                                    {
                                        duration: 4000,
                                        easing: "swing",
                                        step: function (now) {
                                            now = Number(Math.ceil(now)).toLocaleString('en');
                                            $(this).text(now);
                                        },
                                    }
                                );
                            });
                        } else {
                            $('.completion_result').html('<div class="alert alert-danger" id="msg-flash">' + result.message + '</div>');
                        }
                        $(".generate_text").removeAttr("disabled", "disabled");
                        $(_this).html(existingHTML).prop('disabled', false);
                    }, delay);
                }
            });
        });


        $('.send_email').click(function (e) {
            e.preventDefault();
            var _this = $(this) //click button
            var existingHTML = _this.html() //store exiting button HTML

            var email_subject = $('#email_subject').val();
            var message = escape(CKEDITOR.instances['editor1'].getData());
            $.ajax
            ({
                type: "POST",
                url: "<?php echo URLROOT; ?>/documents/send_email",
                data:
                    "email_subject=" + email_subject +
                    "&&message=" + message,
                beforeSend: function () {
                    $(".send_email").attr("disabled", "disabled");
                    $('.send_email').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <?php echo label('sending'); ?>...');

                },
                success: function (data) {
                    var result = jQuery.parseJSON(data);
                    setTimeout(function () {
                        if (result.status == "success") {
                            $('.completion_result').html('<div class="alert alert-success" id="msg-flash">' + result.message + '</div>');
                        } else {
                            $('.completion_result').html('<div class="alert alert-danger" id="msg-flash">' + result.message + '</div>');
                        }
                        $(_this).html(existingHTML).prop('disabled', false);
                    }, delay);
                }
            });
        });

        $('.save_text').click(function (e) {
            e.preventDefault();
            var _this = $(this) //click button
            var existingHTML = _this.html() //store exiting button HTML

            var document_language = $('#language').val();
            var document_subject = $('#document_subject').val();
            var message = escape(CKEDITOR.instances['editor1'].getData());
            $.ajax
            ({
                type: "POST",
                url: "<?php echo URLROOT; ?>/documents/save",
                data:
                    "document_language=" + document_language +
                    "&&document_subject=" + document_subject +
                    "&&document_description=" + message,
                beforeSend: function () {
                    $(".save_text").attr("disabled", "disabled");
                    $('.save_text').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                },
                success: function (data) {
                    var result = jQuery.parseJSON(data);
                    setTimeout(function () {
                        if (result.status == "success") {
                            $('.completion_result').html('<div class="alert alert-success" id="msg-flash">' + result.message + '</div>');
                        } else {
                            $('.completion_result').html('<div class="alert alert-danger" id="msg-flash">' + result.message + '</div>');
                        }
                        $(_this).html(existingHTML).prop('disabled', false);
                    }, delay);
                }
            });
        });


    });
</script>