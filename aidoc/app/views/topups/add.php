<?php $page = 'add_topup'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/topups/add" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-12">
	            <div class="form-group mb-3">
	                <label><?php echo label('topup_type'); ?></label>
	                <select data-show-subtext="true" data-live-search="true"
	                        class="form-control <?php echo selectpicker(); ?>"
	                        id="topup_plan_type" name="topup_plan_type"
	                        data-container="body"
	                        required>
	                    <option value=""></option>
	                    <option value="words"><?php echo label('words'); ?></option>
	                    <option value="images"><?php echo label('images'); ?></option>
	                </select>
	            </div>
                <div class="form-group mb-3 topup_plan_words">
                    <label><?php echo label('number_of_words'); ?></label>
                    <div class="input-group">
                        <input type="number" id="topup_plan_words" name="topup_plan_words" class="form-control"/>
                        <span class="input-group-text"><?php echo label('words'); ?></span>
                    </div>
                </div>
                <div class="form-group mb-3 topup_plan_images">
                    <label><?php echo label('number_of_images'); ?></label>
                    <div class="input-group">
                        <input type="number" id="topup_plan_images" name="topup_plan_images" class="form-control"/>
                        <span class="input-group-text"><?php echo label('images'); ?></span>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label><?php echo label('topup_cost'); ?></label>
                    <div class="input-group">
                        <span class="input-group-text"><?php echo useCurrency(); ?></span>
                        <input type="text" id="topup_plan_cost" name="topup_plan_cost" class="form-control" required/>
                    </div>
                </div>
            </div>
            <div class="form-group mb-3">
                <button class="btn btn-primary btn-wide float-end" type="submit">
                    <?php echo label('add_topup'); ?>
                </button>
            </div>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    $(document).ready(function() {
        $(".topup_plan_words").hide();
        $(".topup_plan_images").hide();
        $("#topup_plan_type").change(function() {
            if ($("#topup_plan_type").val() == 'words') {
                $(".topup_plan_words").show();
                $(".topup_plan_images").hide();
            } else if ($("#topup_plan_type").val() == 'images') {
                $(".topup_plan_words").hide();
                $(".topup_plan_images").show();
            }
        })
    }); 
</script>