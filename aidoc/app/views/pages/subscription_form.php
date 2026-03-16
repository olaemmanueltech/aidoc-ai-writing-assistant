<div id="messages"></div>
<form action="javascript:void(0)" method="post" id="subscribe_form" enctype="multipart/form-data">
    
    <input class="form-control rounded-start mb-2" type="email" name="subscriber_email"
           placeholder="<?php echo label('your_email'); ?>" required>
    <input type="hidden" name="company_id"
           value="<?php echo isset($data['seller']) ? $data['seller']->company_id : 1; ?>">
    <button class="btn btn-primary float-end" type="submit" name="subscribe"
            id="subscribe"><?php echo label('subscribe'); ?></button>
    <!-- real people should not fill this in and expect good things - do not remove this or risk form bot signups-->
    <div style="position: absolute; left: -5000px;" aria-hidden="true">
        <input class="subscription-form-antispam" type="text" name="b_c7103e2c981361a6639545bd5_29ca296126"
               tabindex="-1">
    </div>
</form>