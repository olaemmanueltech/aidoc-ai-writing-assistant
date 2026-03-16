<?php require APPROOT . '/views/packages/inc/header.php'; ?>

    <section class="bg-half-170 bg-light d-table w-100">
        <div class="container">
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pages-heading">
                        <h4 class="title mb-0"> <?php echo label('faqs'); ?> </h4>
                    </div>
                </div>
            </div>

            <div class="position-breadcrumb">
                <nav aria-label="breadcrumb" class="d-inline-block">
                    <ul class="breadcrumb bg-white rounded shadow mb-0 px-4 py-2">
                        <li class="breadcrumb-item"><a href="<?php echo URLROOT; ?>"><?php echo label('home'); ?></a>
                        </li>
                        <li class="breadcrumb-item active"
                            aria-current="page"><?php echo label('faqs'); ?></li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="accordion pt-2" id="faqs">
                        <?php foreach ($data['faqs'] as $faq) { ?>
                            <?php if ($faq->faq_status_id == 2) { ?>
                                <div class="accordion-item rounded mb-3">
                                    <h2 class="accordion-header"
                                        id="<?php echo $faq->faq_slug; ?><?php echo $faq->faq_id; ?>">
                                        <button class="accordion-button border-0 bg-light collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse<?php echo $faq->faq_slug; ?>"
                                                aria-expanded="true"
                                                aria-controls="collapse<?php echo $faq->faq_slug; ?>">
                                            <?php echo $faq->faq_title; ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?php echo $faq->faq_slug; ?>"
                                         class="accordion-collapse border-0 collapse"
                                         aria-labelledby="<?php echo $faq->faq_slug; ?><?php echo $faq->faq_id; ?>"
                                         data-bs-parent="#faqs">
                                        <div class="accordion-body text-muted bg-white">
                                            <?php echo $faq->faq_content; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>