<?php $page = 'edit_document'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'document_nav.php'; ?>
    <form class="row"
          action="<?php echo URLROOT; ?>/documents/edit/<?php echo $data['document']->document_id; ?>"
          method="post" autocomplete="off" enctype="multipart/form-data">
        
        <div class="col-md-12">
            <div class="form-group mb-3">
                <label><?php echo label('subject'); ?></label>
                <input type="text" id="document" name="document_subject"
                       value="<?php echo $data['document']->document_subject; ?>" class="form-control"
                       required/>
            </div>
            <div class="form-group mb-3">
                <label><?php echo label('document_description'); ?></label>
                <textarea id="document_description" name="document_description"
                          class="form-control ckeditor"
                          required><?php echo decode_text($data['document']->document_description, $data['document']->document_language); ?></textarea>
            </div>
            <div class="form-group mb-3">
                <button class="btn btn-primary btn-wide float-end" type="submit">
                    <?php echo label('update_document'); ?>
                </button>
            </div>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>