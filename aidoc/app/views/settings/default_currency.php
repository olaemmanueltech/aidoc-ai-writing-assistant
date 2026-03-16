<?php $page = 'default_currency_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<div class="row">
    <div class="col-md-6">
        <div class="main-card mb-3 card">
            <div class="card-body">
                <form action="<?php echo URLROOT; ?>/settings/default_currency" method="post" autocomplete="off"
                      enctype="multipart/form-data">
                    
                    <div class="form-group mb-3">
                        <label class="control-label"><?php echo label('default_currency'); ?> <span
                                    class="symbol required"></span></label>
                        <select data-show-subtext="true" data-live-search="true"
                                class="form-control <?php echo selectpicker(); ?>" id="default_currency"
                                name="default_currency" required onChange="changeCurrencySymbol(this.value)">
                            <option value="<?php echo getOption('default_currency'); ?>"><?php echo getOption('default_currency'); ?></option>
                            <?php foreach (supported_currencies() as $supported_currency) { ?>
                                <option value="<?php echo $supported_currency->supported_currency_iso; ?>"><?php echo $supported_currency->supported_currency_iso; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div id="itemDiv">
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('currency_symbol'); ?> <span
                                        class="symbol required"></span></label>
                            <input class="form-control"
                                   value="<?php echo htmlentities(getOption('currency_symbol')); ?>"
                                   name="currency_symbol" type="text" required>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <button class="btn btn-primary btn-wide float-end" type="submit">
                            <?php echo label('update_default_currency_settings'); ?>
                        </button>
                    </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="main-card mb-3 card">
            <div class="card-body">
                <p><?php echo label('default_currency_settings_desc_1'); ?></p>
                <p><?php echo label('default_currency_settings_desc_2'); ?></p>
                <p><?php echo label('default_currency_settings_desc_3'); ?></p>
                <p>
                    <?php echo label('default_currency_settings_desc_4'); ?>
                <ul>
                    <li>$ <?php echo label('for'); ?> USD</li>
                    <li><?php echo htmlentities('&pound;'); ?> <?php echo label('for'); ?> GBP</li>
                    <li><?php echo htmlentities('&euro;'); ?> <?php echo label('for'); ?> EUR</li>
                </ul>
                </p>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    function changeCurrencySymbol(str) {
        if (str == "") {
            document.getElementById("itemDiv").innerHTML = "";
            return;
        }
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {  // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("itemDiv").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET", URLROOT + "/settings/default_currency_addon/" + str, true);
        xmlhttp.send();
    }
</script>