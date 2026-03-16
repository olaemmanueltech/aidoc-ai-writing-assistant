<?php $exclude = TRUE; ?>
<?php require APPROOT . '/views/packages/inc/header.php';?>

<section class="section section-bottom-0 has-mask">
        <div class="ai-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
            <div class="container">
                <div class="section-head">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-9 col-xl-7 col-xxl-6">
                            <h1 class="title"><?php echo label('blog'); ?></h1></div>
                    </div>
                </div>
                <div class="section-content">
                    <div class="row g-gs">
                    <?php if (!empty($data['posts'])) { ?>
    				<?php $rows = start_paging($data['posts']); ?>
					    <?php foreach($rows as $key=>$post){ ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card border-0 shadow-tiny rounded-4">
                                <div class="card-body p-4"><a class="d-block" href="<?php echo URLROOT.'/blog/'.$post->post_slug; ?>"><img
                                                class="rounded-4 w-100" src="<?php echo URLROOT . '/app' . BLOG_FOLDER . $post->post_featured_image; ?>" alt=""></a><a href="<?php echo URLROOT.'/blog/category/'.post_category($post->post_category_id)->post_category_slug; ?>"
                                                                                                              class="badge px-3 py-2 mt-4 mb-3 text-bg-primary-soft fw-normal rounded-pill"><?php echo post_category($post->post_category_id)->post_category_name; ?></a>
                                    <h3><a href="<?php echo URLROOT.'/blog/'.$post->post_slug; ?>" class="link-dark line-clamp-2"><?php echo $post->post_title; ?></a></h3>
                                    <div class="d-flex pt-4">
                                        <div class="media media-lg media-middle media-lg rounded-pill"><i class="fa-solid fa-user fa-3x"></i></div>
                                        <div class="media-info ms-3"><h6 class="mb-1"><?php echo user($post->post_added_by)->username; ?></h6>
                                            <ul class="list list-row gx-1">
                                                <li>
                                                    <div class="sub-text"><?php echo dateTimeFormat($post->post_date_added); ?></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <?php echo close_paging($data['posts']); ?>
<?php } else {
    echo no_records('posts');
} ?>
                </div>
            </div>
        </section>
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>