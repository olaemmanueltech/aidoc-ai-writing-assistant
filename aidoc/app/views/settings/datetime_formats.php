<?php $page = 'date_and_time_format_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<div class="col-md-4">
    <div class="main-card mb-3 card">
        <form action="<?php echo URLROOT; ?>/settings/datetime_formats" method="post" autocomplete="off"
              enctype="multipart/form-data">
            
            <div class="card-body">
                <div class="row">
                    <div class="form-group mb-3">
                        <label for="input-small form-control"><?php echo label('date_format'); ?></label>
                        <?php foreach (supported_date_formats() as $date_format) { ?>
                            <div class="radio mybizcms-radio radio-lg radio-primary">
                                <input id="radiod<?php echo $date_format->supported_date_format_id; ?>"
                                       class="supported_date_format_radio" name="supported_date_format_radio"
                                       value="<?php echo $date_format->supported_date_format; ?>" <?php if ($date_format->supported_date_format == getOption('default_date_format')) {
                                    echo 'checked';
                                } ?> type="radio">
                                <label for="radiod<?php echo $date_format->supported_date_format_id; ?>">
                                    <?php if ($date_format->supported_date_format == 'custom') { ?>
                                        <span class="col-md-3"><?php echo "<code>" . $date_format->supported_date_format . "</code>"; ?></span>
                                        <span class="col-md-9"><input type="text" class="form-control"
                                                                      id="default_date_format"
                                                                      name="default_date_format" required></span>
                                    <?php } else { ?>
                                        <?php echo "<code>" . $date_format->supported_date_format . "</code>"; ?><?php echo date($date_format->supported_date_format); ?>
                                    <?php } ?>
                                </label>
                            </div>
                        <?php } ?>
                    </div>
                    <hr>
                    <div class="form-group mb-3">
                        <label for="input-small form-control"><?php echo label('datetime_format'); ?></label>
                        <?php foreach (supported_date_time_formats() as $datetime_format) { ?>
                            <div class="radio mybizcms-radio radio-lg radio-primary">
                                <input id="radiodt<?php echo $datetime_format->supported_datetime_format_id; ?>"
                                       class="supported_datetime_format_radio" name="supported_datetime_format_radio"
                                       value="<?php echo $datetime_format->supported_datetime_format; ?>" <?php if ($datetime_format->supported_datetime_format == getOption('default_datetime_format')) {
                                    echo 'checked';
                                } ?> type="radio">
                                <label for="radiodt<?php echo $datetime_format->supported_datetime_format_id; ?>">
                                    <?php if ($datetime_format->supported_datetime_format == 'custom') { ?>
                                        <span class="col-md-3"><?php echo "<code>" . $datetime_format->supported_datetime_format . "</code>"; ?></span>
                                        <span class="col-md-9"><input type="text" class="form-control"
                                                                      id="default_datetime_format"
                                                                      name="default_datetime_format" required></span>
                                    <?php } else { ?>
                                        <?php echo "<code>" . $datetime_format->supported_datetime_format . "</code>"; ?><?php echo date($datetime_format->supported_datetime_format); ?>
                                    <?php } ?>
                                </label>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="form-group mb-3">
                        <button class="btn btn-primary btn-wide float-end" type="submit">
                            <?php echo label('update_datetime_settings'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="col-md-4">
    <p><?php echo label('here_are_some_of_the_most_common_date_format_characters_and_their_values'); ?></p>
    <div class="main-card mb-3 card">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                <tr>
                    <th><?php echo label('character'); ?></th>
                    <th><?php echo label('meaning'); ?></th>
                    <th><?php echo label('example'); ?></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><code>d</code></td>
                    <td><?php echo label('day_of_the_month_with_leading_zeros'); ?></td>
                    <td>03 <?php echo label('or'); ?> 17</td>
                </tr>
                <tr>
                    <td><code>j</code></td>
                    <td><?php echo label('day_of_the_month_without_leading_zeros'); ?></td>
                    <td>3 <?php echo label('or'); ?> 17</td>
                </tr>
                <tr>
                    <td><code>D</code></td>
                    <td><?php echo label('day_of_the_week_as_a_three_letter_abbreviation'); ?></td>
                    <td><?php echo label('mon'); ?></td>
                </tr>
                <tr>
                    <td><code>l</code></td>
                    <td><?php echo label('full_day_of_the_week'); ?></td>
                    <td><?php echo label('monday'); ?></td>
                </tr>
                <tr>
                    <td><code>m</code></td>
                    <td><?php echo label('month_as_a_number_with_leading_zeros'); ?></td>
                    <td>09 <?php echo label('or'); ?> 12</td>
                </tr>
                <tr>
                    <td><code>n</code></td>
                    <td><?php echo label('month_as_a_number_without_leading_zeros'); ?></td>
                    <td>9 <?php echo label('or'); ?> 12</td>
                </tr>
                <tr>
                    <td><code>M</code></td>
                    <td><?php echo label('month_as_a_three_letter_abbreviation'); ?></td>
                    <td><?php echo label('sep'); ?></td>
                </tr>
                <tr>
                    <td><code>F</code></td>
                    <td><?php echo label('full_month'); ?></td>
                    <td><?php echo label('september'); ?></td>
                </tr>
                <tr>
                    <td><code>y</code></td>
                    <td><?php echo label('two_digit_year'); ?></td>
                    <td>18</td>
                </tr>
                <tr>
                    <td><code>Y</code></td>
                    <td><?php echo label('full_year'); ?></td>
                    <td>2018</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-md-4">
    <p><?php echo label('here_are_some_of_the_most_common_time_format_characters_and_their_values'); ?>.</p>
    <div class="main-card mb-3 card">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                <tr>
                    <th><?php echo label('character'); ?></th>
                    <th><?php echo label('meaning'); ?></th>
                    <th><?php echo label('example'); ?></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><code>g</code></td>
                    <td><?php echo label('hours_in_12_hour_format_without_leading_zeros'); ?></td>
                    <td>1 <?php echo label('or'); ?> 12</td>
                </tr>
                <tr>
                    <td><code>h</code></td>
                    <td><?php echo label('hours_in_12_hour_format_with_leading_zeros'); ?></td>
                    <td>01 <?php echo label('or'); ?> 12</td>
                </tr>
                <tr>
                    <td><code>G</code></td>
                    <td><?php echo label('hours_in_24_hour_format_without_leading_zeros'); ?></td>
                    <td>1 <?php echo label('or'); ?> 13</td>
                </tr>
                <tr>
                    <td><code>H</code></td>
                    <td><?php echo label('hours_in_24_hour_format_with_leading_zeros'); ?></td>
                    <td>01 <?php echo label('or'); ?> 13</td>
                </tr>
                <tr>
                    <td><code>a</code></td>
                    <td><?php echo label('am_pm_in_lowercase'); ?></td>
                    <td><?php echo label('am'); ?></td>
                </tr>
                <tr>
                    <td><code>A</code></td>
                    <td><?php echo label('am_pm_in_uppercase'); ?></td>
                    <td><?php echo label('AM'); ?></td>
                </tr>
                <tr>
                    <td><code>i</code></td>
                    <td><?php echo label('minutes_with_leading_zeros'); ?></td>
                    <td>09 <?php echo label('or'); ?> 15</td>
                </tr>
                <tr>
                    <td><code>s</code></td>
                    <td><?php echo label('seconds_with_leading_zeros'); ?></td>
                    <td>05 <?php echo label('or'); ?> 30</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
    $(document).ready(function () {
        $('#default_datetime_format').val('<?php echo getOption('default_datetime_format'); ?>')
    });
    $('.supported_datetime_format_radio').on('change', function () {
        var result = this.value
        if (result == 'custom') {
            $('#default_datetime_format').val('')
        } else {
            $('#default_datetime_format').val(result)
        }
    });

    $(document).ready(function () {
        $('#default_date_format').val('<?php echo getOption('default_date_format'); ?>')
    });
    $('.supported_date_format_radio').on('change', function () {
        var result = this.value
        if (result == 'custom') {
            $('#default_date_format').val('')
        } else {
            $('#default_date_format').val(result)
        }
    });
</script>