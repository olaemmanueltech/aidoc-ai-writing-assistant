<?php $page = 'generate_image'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>

<span class="completion_result fw-bold"></span>

<form method="post" autocomplete="off" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                        <div class="form-group mb-3">
                            <label><?php echo label('image_title'); ?></label>
                            <input type="text" id="image_title"
                                   name="image_title" class="form-control"/>
                        </div>
                        <div class="form-group mb-3 model-div">
                            <label class="control-label"><?php echo label('model'); ?> <span
                                        class="symbol required"></span></label>
                            <select class="form-select" id="model"
                                    name="model" required>
                                <option></option>
                                    <optgroup label="<?php echo label('openai'); ?>">
	                                    <?php foreach(openai_models() as $model){ ?>
		                                    <?php if($model->openai_model_usage_type=='images'){ ?>
			                                	<option value="<?php echo $model->openai_model; ?>"><?php echo $model->openai_model_type; ?> (<?php echo $model->openai_model; ?>)</option>
			                                <?php } ?>
		                                <?php } ?>
	                                </optgroup>
                                    <optgroup label="<?php echo label('stable_diffusion'); ?>">
                                    <?php foreach (stable_diffusion_engines() as $model) { ?>
                                        <option value="<?php echo $model->stable_diffusion_engine_slug; ?>"><?php echo $model->stable_diffusion_engine; ?> (<?php echo $model->stable_diffusion_engine; ?>)
                                        </option>
                                    <?php } ?>
                                    </optgroup>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label><?php echo label('image_description'); ?> <span
                                    class="symbol required"></span>
                                    (<span id="counter"></span> <span><?php echo label('characters_remaining'); ?></span>)
                                    </label>
                                <textarea class="form-control" id="image_description"
                                          name="image_description" minlength="10" required></textarea>
                        </div>
                     <span class="image-non-gemini-specs">
                    <div class="form-group mb-3">
                        <label class="form-label"><?php echo label('resolution'); ?> <span
                                    class="symbol required"></span><span class="text-muted">(<?php echo label('must_be_multiples_of_64'); ?>)</span></label>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-text"><?php echo label('w'); ?></span>
                                    <input type="number" id="width" name="width" class="form-control"
                                           min="64" required/>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-text"><?php echo label('h'); ?></span>
                                    <input type="number" id="height" name="height" class="form-control"
                                           min="64" required/>
                                </div>
                            </div>
                        </div>
                    </div>
                        <?php /*if(package($data['subscription']->package_id)->openai_images_model == 'dall-e-3'){*/ ?>
                        <span class="image-custom-specs">
	                        <div class="form-group mb-3">
	                            <label class="control-label"><?php echo label('style'); ?> <span
	                                        class="symbol required"></span></label>
	                            <select data-show-subtext="true" data-live-search="true"
	                                    class="form-control <?php echo selectpicker(); ?>" id="style"
	                                    name="style" required>
	                                <option value="vivid"><?php echo label('vivid'); ?></option>
	                                <option value="natural"><?php echo label('natural'); ?></option>
	                            </select>
	                        </div>
	                        <div class="form-group mb-3">
	                            <label class="control-label"><?php echo label('quality'); ?> <span
	                                        class="symbol required"></span></label>
	                            <select data-show-subtext="true" data-live-search="true"
	                                    class="form-control <?php echo selectpicker(); ?>" id="quality"
	                                    name="quality" required>
	                                <option value="standard"><?php echo label('standard'); ?></option>
	                                <option value="hd"><?php echo label('hd'); ?></option>
	                            </select>
	                        </div>
	                        </span>
                        <?php //} ?>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('number_of_results'); ?> <span
                                        class="symbol required"></span></label>
                            <select class="form-select" id="n"
                                    name="n" required>
                                    <option></option>
                            </select>
                        </div>
                        </span>
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('format'); ?> <span
                                        class="symbol required"></span></label>
                            <select data-show-subtext="true" data-live-search="true"
                                    class="form-control <?php echo selectpicker(); ?>" id="format"
                                    name="format" required>
                                <?php foreach(image_types() as $type){ ?>
                                	<option value="<?php echo $type->image_type; ?>" <?php echo $type->image_type=='png' ? 'selected' : NULL; ?>><?php echo label($type->image_type); ?></option>
                                <?php } ?>
                            </select>
                        </div>
	                    <div class="form-group mb-3">
	                        <button class="form-control btn btn-primary float-end generate_image" type="submit">
	                            <?php echo label('generate'); ?>
	                        </button>
	                    </div>
                    </div>
                </div>
            </div>
        <div class="col-md-8">
        <div id="load_images">
            <?php if (!empty(images(user_id()))) { ?>
    <?php $rows = start_paging(images(user_id())); ?>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th><?php echo label('image'); ?></th>
                        <th><?php echo label('resolution'); ?></th>
                        <th><?php echo label('date_added'); ?></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach (array_slice($rows, 0, 5) as $image) { ?>
                        <tr>
                            <td><?php echo n_link('images', 'show', $image->image_id, URLROOT . '/app' . IMAGES_FOLDER.$image->image, $image->image_title); ?></td>
                            <td><?php echo $image->image_resolution; ?></td>
                            <td><?php echo dateTimeFormat($image->image_date_added); ?></td>
                            <td class="text-end">
                                <?php
	                                echo fa_link('images', 'download', $image->image_id, 'cloud-arrow-down');
	                                echo fa_link('images', 'delete', $image->image_id, 'times');
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php echo close_paging(images(user_id())); ?>
<?php } else {
    echo no_records('images');
} ?>
        </div>
        </div>
    </div>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
$(document).ready(function(){
    $('#model').on('change', function() {
        var model = $(this).val();
        $('#n').empty();
        if(model==='dall-e-3'){
			$('.image-custom-specs').show();
			$('#n').append('<option value="1">1</option>');
			$('#counter').text(4000);
			$('#image_description').attr('maxlength', 4000);
		} else {
			$('.image-custom-specs').hide();
			for (var i = 1; i <= 10; i++) {
		        $('#n').append('<option value="'+i+'">'+i+'</option>');
		    }
			$('#counter').text(1000);
			$('#image_description').attr('maxlength', 1000);
		}
    });
	
    var openai_model_vendor = "<?php echo openai_model_by_id(package($data['subscription']->package_id)->openai_images_model)->openai_model_vendor; ?>";
    if(openai_model_vendor==='gemini'){
		$('.image-non-gemini-specs').hide();
	}else{
		$('.image-non-gemini-specs').show();
	}
    
    var model = "<?php echo package($data['subscription']->package_id)->openai_images_model; ?>";
    var accept_images_model_selection = "<?php echo package($data['subscription']->package_id)->accept_images_model_selection; ?>";
    if(model==='dall-e-3'){
		$('.image-custom-specs').show();
		$('#n').append('<option value="1">1</option>');
		$('#counter').text(4000);
		$('#image_description').attr('maxlength', 4000);
	}else{
		$('.image-custom-specs').hide();
		for (var i = 1; i <= 10; i++) {
	        $('#n').append('<option value="'+i+'">'+i+'</option>');
	    }
		$('#counter').text(1000);
		$('#image_description').attr('maxlength', 1000);
	}
	$("#model").val(model);
	if(accept_images_model_selection==1){
		$('.model-div').show();
	}else{
		$('.model-div').hide();
	}
	
	$('#image_description').keyup(function(){
		var maxLength = $('#counter').text();
		var length = $(this).val().length;
		var remaining = maxLength - length;
		$('#counter').text(remaining);
	});
});
</script>
<script>
    $(document).ready(function () {
        var delay = 2000;
        $('.generate_image').click(function (e) {
            e.preventDefault();

            var _this = $(this) //click button
            var existingHTML = _this.html() //store exiting button HTML
            
            var model = $('#model').val();
            if(model === undefined){
				var model = '';
			}
            var prompt = $('#image_description').val();
            var n = $('#n').val();
            var width = $('#width').val();
            var height = $('#height').val();
            var format = $('#format').val();
            var style = $('#style').val();
            if(style === undefined){
				var style = '';
			}
            var quality = $('#quality').val();
            if(quality === undefined){
				var quality = '';
			}

            $.ajax
            ({
                type: "POST",
                url: "<?php echo URLROOT; ?>/images/generate_image",
                data:
                    "prompt=" + prompt +
                    "&&model=" + model +
                    "&&n=" + n +
                	"&&width=" + width +
                	"&&height=" + height + 
                	"&&format=" + format + 
                	"&&style=" + style + 
                	"&&quality=" + quality,
                beforeSend: function () {
                    $(".generate_image").attr("disabled", "disabled");
                    $('.generate_image').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <?php echo label('generating'); ?>...');

                },
                success: function (data) {
                    var result = jQuery.parseJSON(data);
                    setTimeout(function () {
                        if (result.status == "success") {
                            $('.completion_result').html('<div class="alert alert-success" id="msg-flash">' + result.message + '</div>');
                            $(".user_remaining_images").each(function () {
                                $(this).prop("Counter", result.old_images).animate(
                                    {
                                        Counter: result.current_images,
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
                            $('#load_images').load(' #load_images');
                        } else {
                            $('.completion_result').html('<div class="alert alert-danger" id="msg-flash">' + result.message + '</div>');
                        }
                        $(".generate_image").removeAttr("disabled", "disabled");
                        $(_this).html(existingHTML).prop('disabled', false);
                    }, delay);
                }
            });
        });
    });
</script>