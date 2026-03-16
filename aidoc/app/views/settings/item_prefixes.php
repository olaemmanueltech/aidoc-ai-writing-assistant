<?php $page = 'item_prefix_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/item_prefixes" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <?php foreach (itemsPrefixed() as $item) { ?>
                                <div class="form-group mb-3">
                                    <label class="control-label"><?php echo label($item); ?><?php echo label('prefix'); ?></label>
                                    <div class="input-group">
                                        <input type="text" name="item_prefix[]"
                                               value="<?php echo getOption($item . '_prefix'); ?>" class="form-control">
                                        <div class="input-group-prepend"><span class="input-group-text">-</span></div>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_item_prefixes'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>