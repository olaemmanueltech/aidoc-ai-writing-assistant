<?php $page = 'details_of_image'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'image_nav.php'; ?>
    <div class="row">
        <div class="col-md-8">
            <div class="main-card mb-3 card">
                <div class="card-header"><?php echo label('overview'); ?></div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <tr>
                            <th><?php echo label('subject'); ?></th>
                            <td><?php echo $data['image']->image_title; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('link'); ?></th>
                            <td><a href="<?php echo URLROOT.'/app'.IMAGES_FOLDER.$data['image']->image; ?>" target="_blank"><?php echo $data['image']->image; ?></a></td>
                        </tr>
                        <tr>
                            <th><?php echo label('resolution'); ?></th>
                            <td><?php echo $data['image']->image_resolution; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('size'); ?></th>
                            <td><?php echo customFileSize(filesize(APPROOT.IMAGES_FOLDER.$data['image']->image)); ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('date_added'); ?></th>
                            <td><?php echo dateTimeFormat($data['image']->image_date_added); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="main-card mb-3 card">
                <div class="card-body">
                    <a href="#" class="pe-auto"><img class="w-100 img-rounded" data-bs-toggle="modal" data-bs-target="#loadImage" src="<?php echo URLROOT.'/app'.IMAGES_FOLDER.$data['image']->image; ?>" alt="<?php echo label('no_image'); ?>"/></a>
                </div>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<!-- Modal -->
<div class="modal fade" id="loadImage" tabindex="-1" aria-labelledby="loadImageLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel"><?php echo $data['image']->image_title; ?></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo label('close'); ?>"></button>
      </div>
      <div class="modal-body">
      <img class="w-100 img-rounded" src="<?php echo URLROOT.'/app'.IMAGES_FOLDER.$data['image']->image; ?>" alt="<?php echo label('no_image'); ?>"/>
      </div>
    </div>
  </div>
</div>