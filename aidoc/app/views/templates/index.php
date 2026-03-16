<?php $page = 'ai_templates'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['openai_templates'])) { ?>
    <?php $rows = start_paging($data['openai_templates']); ?>
    <div class="row">
        <?php foreach ($rows as $template) {
            $favourite = favourite_by_template($template->openai_template_id, user_id());
            $attributes = template_attributes($template->openai_template_id, user_id());
            ?>
            <div class="col-md-4">
                <div class="card border-<?php echo $attributes->border; ?> mb-3">
                    <div class="card-body">
                        <div class="card-text">
                            <a href="<?php echo URLROOT; ?>/documents/generate/<?php echo $template->openai_template_slug; ?>"
                               class="text-reset">
                                <span class="fs-5 fw-bold pt-1"><?php echo $template->openai_template_icon; ?></span>
                                <span class="fs-5 fw-bold"><?php echo $template->openai_template_title; ?></span>
                            </a>
                            <span class="float-end pt-1">
                    		<form id="openai_template_id<?php echo $template->openai_template_id; ?>"
                                  action="<?php echo URLROOT; ?>/favourites/<?php echo $attributes->action; ?>/<?php echo !empty($favourite) ? $favourite->favourite_id : NULL; ?>"
                                  method="post" autocomplete="off" enctype="multipart/form-data">
                    		<input type="hidden" id="openai_template_id" name="openai_template_id"
                                   value="<?php echo $template->openai_template_id; ?>"/>
                    		<i class="<?php echo $attributes->action_icon; ?>" data-bs-toggle="tooltip"
                               data-bs-placement="bottom" title="<?php echo $attributes->action_title; ?>"
                               onclick="document.getElementById('openai_template_id<?php echo $template->openai_template_id; ?>').submit();"></i>
                    		</form>
                    		</span>
                        </div>
                        <a href="<?php echo URLROOT; ?>/documents/generate/<?php echo $template->openai_template_slug; ?>"
                           class="text-reset">
                            <div class="card-text"><?php echo $template->openai_template_description; ?></div>
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <?php echo close_paging($data['openai_templates']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
