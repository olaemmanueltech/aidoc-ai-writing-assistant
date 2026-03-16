<?php if (isLoggedIn()) { ?>
    </div>
    </div>
    </div>
    </div>
    <?php
    include('app_drawer_wrapper.php');
    ?>
    <div class="app-drawer-overlay d-none animated fadeIn"></div>
<?php } else { ?>
    </div>
    </div>
    </div>
<?php } ?>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/jquery/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript"
        src="<?php echo URLROOT; ?>/template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/moment/moment.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/Chart.js/chart.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/html2canvas/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/jspdf/jspdf.umd.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/dompurify/purify.min.js"></script>
<script type="text/javascript"
        src="<?php echo URLROOT; ?>/template/vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/metismenu.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/menu.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/charts.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/assets/scripts/export.js"></script>
<script type="text/javascript"
        src="<?php echo URLROOT; ?>/template/vendor/bootstrap-select/js/bootstrap-select.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="<?php echo URLROOT; ?>/template/vendor/dropzone/dropzone.min.js"></script>
</body>
</html>
<script>
    var MONTHNAME = <?php echo month_name_in_json(); ?>;
    var WEEKNAME = <?php echo week_name_in_json(); ?>;
    var INCOMELABEL = "<?php echo label('income'); ?>";
    var SUBSCRIPTIONSLABEL = "<?php echo label('subscriptions'); ?>";
    var USERSLABEL = "<?php echo label('users'); ?>";
    var THISWEEKLABEL = "<?php echo label('this_week'); ?>";
    var LASTWEEKLABEL = "<?php echo label('last_week'); ?>";
    var DOCUMENTSLABEL = "<?php echo label('documents'); ?>";
    var WORDSLABEL = "<?php echo label('words'); ?>";
    var IMAGESLABEL = "<?php echo label('images'); ?>";
    var PARTIALLY_PAIDLABEL = "<?php echo label('partially_paid'); ?>";
    var PAIDLABEL = "<?php echo label('paid'); ?>";
    var OVERDUELABEL = "<?php echo label('overdue'); ?>";
    var CANCELLEDLABEL = "<?php echo label('cancelled'); ?>";
</script>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
<script>
    $('.template').change(function () {
        // set the window's location property to the value of the option the user has selected
        window.location = "<?php echo URLROOT; ?>/documents/generate/" + $(this).val();
    });
</script>