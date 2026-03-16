<?php require APPROOT . '/views/packages/inc/header.php'; ?>

    <section class="bg-half-170 bg-light d-table w-100"
             style="background-image: url('<?php echo URLROOT . '/app/' . COMPANY_FOLDER . $data['page']->page_background; ?>');">
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pages-heading">
                        <h4 class="title mb-0"> <?php echo $data['page']->page_title; ?> </h4>
                    </div>
                </div>
            </div>

            <div class="position-breadcrumb">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb bg-white rounded shadow mb-0 px-4 py-2">
                        <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>"><?php echo label('home'); ?></a>
                        </li>
                        <li class="breadcrumb-item active"
                            aria-current="page"><?php echo $data['page']->page_title; ?></li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php echo $data['page']->page_description; ?>
                </div>
            </div>
        </div>
    </section>
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>