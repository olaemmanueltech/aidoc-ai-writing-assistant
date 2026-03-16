<?php $exclude = TRUE; ?>
<?php require 'inc/header.php'; ?>
    <section class="section section-bottom-0 has-mask">
        <div class="ai-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
        <div class="container">
            <div class="section-content">
                <div class="row g-gs justify-content-center">
                    <div class="col-xxl-8 col-xl-9 col-lg-10">
                        <div class="text-center mb-6">
                            <h1 class="title"><?php echo $data['page']->page_title; ?></h1>
                        </div>
                        <div class="block-typo">
                            <p><?php echo $data['page']->page_description; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php require 'inc/footer.php'; ?>