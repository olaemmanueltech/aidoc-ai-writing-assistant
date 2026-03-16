<?php $exclude = TRUE; ?>
<?php require APPROOT . '/views/packages/inc/header.php'; ?>
        <section class="section has-mask">
            <div class="ai-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
            <div class="container">
                <div class="section-content">
                    <div class="row g-gs justify-content-center">
                        <div class="col-xxl-8 col-xl-9 col-lg-10">
                            <div class="text-center">
                                <h1 class="title"><?php echo $data['post']->post_title; ?></h1>
                                <ul class="list list-row gx-2">
                                    <li>
                                        <div class="sub-text fs-5"><?php echo dateTimeFormat($data['post']->post_date_added); ?></div>
                                    </li>
                                    <li><em class="icon mx-0 ni ni-dot"></em></li>
                                    <li>
                                        <div class="sub-text fs-5"><a href="<?php echo URLROOT.'/blog/category/'.post_category($data['post']->post_category_id)->post_category_slug; ?>"><?php echo post_category($data['post']->post_category_id)->post_category_name; ?></a></div>
                                    </li>
                                </ul>
                                <div class="my-5"><img class="rounded-4 w-100" src="<?php echo URLROOT . '/app' . BLOG_FOLDER . $data['post']->post_featured_image; ?>" alt=""></div>
                            </div>
                            <div class="d-flex">
                                <div class="block-typo"><?php echo $data['post']->post_description; ?></div>
                                <ul class="btn-list gy-3 ps-xl-6 ps-lg-4 ps-3">
                                    <li><a class="mx-2" href="https://wa.me/?text=<?php echo URLROOT.'/blog/'.$data['post']->post_slug; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo label('whatsapp'); ?>" target="_blank"><i class="fab fa-whatsapp fa-2x"></i></a></li>
                                <li><a class="mx-2" href="https://twitter.com/intent/tweet/?url=<?php echo URLROOT.'/blog/'.$data['post']->post_slug; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo label('twitter'); ?>" target="_blank"><i class="fab fa-twitter fa-2x"></i></a></li>
                      <li><a class="mx-2" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo URLROOT.'/blog/'.$data['post']->post_slug; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo label('facebook'); ?>" target="_blank"><i class="fab fa-facebook fa-2x"></i></a></li>
                      <li><a class="mx-2" href="https://www.reddit.com/submit?title=<?php echo $data['post']->post_title; ?>&url=<?php echo URLROOT.'/blog/'.$data['post']->post_slug; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo label('reddit'); ?>" target="_blank"><i class="fab fa-reddit fa-2x"></i></a></li>
                      <li><a class="mx-2" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo URLROOT.'/blog/'.$data['post']->post_slug; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo label('linkedin'); ?>" target="_blank"><i class="fab fa-linkedin fa-2x"></i></a></li>
                      <li><a class="mx-2" href="https://telegram.me/share/url?url=<?php echo URLROOT.'/blog/'.$data['post']->post_slug; ?>&text=<?php echo $data['post']->post_title; ?>" data-bs-toggle="tooltip" data-bs-placement="right" title="<?php echo label('telegram'); ?>" target="_blank"><i class="fab fa-telegram fa-2x"></i></a></li>
                      </ul>
              </div>
            <!-- Comments-->
            <div class="pt-2 mt-5" id="comments">
              <h2 class="h4"><?php echo label('comments'); ?><span class="badge bg-secondary fs-sm text-body align-middle ms-2"><?php echo count(post_comments($data['post']->post_id)); ?></span></h2>
              <!-- comment-->
              <?php foreach(post_comments($data['post']->post_id) as $post_comment){ ?>
              <div class="d-flex align-items-start py-4 border-bottom"><i class="fas fa-user"></i>
                <div class="ps-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fs-md mb-0"><?php echo user($post_comment->post_comment_added_by)->username; ?></h6>
                  </div>
                  <p class="fs-md mb-1"><?php echo $post_comment->post_comment; ?></p><span class="fs-ms text-muted"><i class="ci-time align-middle me-2"></i><?php echo dateTimeFormat($post_comment->post_comment_date_added); ?></span>
                  <!-- comment reply-->
                  <?php foreach(post_comment_replies($post_comment->post_comment_id) as $comment_reply){ ?>
                  <div class="d-flex align-items-start border-top pt-4 mt-4"><i class="fas fa-user"></i>
                    <div class="ps-3">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fs-md mb-0"><?php echo user($comment_reply->post_comment_added_by)->username; ?></h6>
                      </div>
                      <p class="fs-md mb-1"><?php echo $comment_reply->post_comment; ?></p><span class="fs-ms text-muted"><i class="ci-time align-middle me-2"></i><?php echo dateTimeFormat($comment_reply->post_comment_date_added); ?></span>
                    </div>
                  </div>
              <?php } ?>
              <?php if(user_id()){ ?>
					<p><a class="nav-link-style fs-sm fw-medium float-end" data-bs-toggle="collapse" href="#comment_reply<?php echo $post_comment->post_comment_id; ?>" role="button" aria-expanded="false" aria-controls="comment_reply<?php echo $post_comment->post_comment_id; ?>"><i class="fas fa-reply me-2"></i><?php echo label('reply'); ?></a></p>
					<div class="collapse" id="comment_reply<?php echo $post_comment->post_comment_id; ?>">
					<div class="card-body">
						<form action="<?php echo URLROOT; ?>/blog/post_reply/<?php echo $post_comment->post_comment_id; ?>" method="post"  autocomplete="off" enctype="multipart/form-data">
	                      <div class="mb-3">
	                        <textarea class="form-control" name="post_comment" placeholder="<?php echo label('write_reply'); ?>..." required></textarea>
	                      </div>
	                      <button class="btn btn-primary btn-sm float-end" type="submit"><?php echo label('post_reply'); ?></button>
	                    </form>
					</div>
					</div>
					<?php } ?>
                </div>
              </div>
              <?php } ?>
              <!-- Post comment form-->
              <?php if(user_id()){ ?>
              <div class="card border-0 shadow mt-2 mb-4">
                <div class="card-body">
                  <div class="d-flex align-items-start">
                    <form class="w-100" action="<?php echo URLROOT; ?>/blog/post_comment/<?php echo $data['post']->post_id; ?>" method="post"  autocomplete="off" enctype="multipart/form-data">
                      <div class="mb-3">
                        <textarea class="form-control" name="post_comment" placeholder="<?php echo label('write_comment'); ?>..." required></textarea>
                        <div class="invalid-feedback"><?php echo label('please_write_your_comment'); ?></div>
                      </div>
                      <button class="btn btn-primary float-end" type="submit"><?php echo label('post_comment'); ?></button>
                    </form>
                  </div>
                </div>
              </div>
              <?php }else{ ?>
              	<a class="btn btn-outline-primary float-end" href="<?php echo URLROOT; ?>/users/login"><?php echo label('Login_to_post_comment_or_reply'); ?></a>
              <?php } ?>
            </div>
            </div>
            <!-- Post navigation-->
            <nav>
            	<div class="row">
            		<div class="col-sm-4">
            		<?php if(!empty(previous_post($data['post']->post_id))){ ?>
            		<a href="<?php echo URLROOT.'/blog/'.previous_post($data['post']->post_id)->post_slug; ?>">
            			<div class="card">
            				<span class="mx-5 py-2"><i class="fa-solid fa-arrow-left"></i> <?php echo label('previous_post'); ?></span>
            			</div>
            		</a>
            		<?php } ?>
            		</div>
            		<div class="col-sm-4">
            		<a href="<?php echo URLROOT.'/blog'; ?>">
            			<div class="card">
            				<span class="mx-5 py-2"><i class="fas fa-list"></i> <?php echo label('all_posts'); ?></span>
            			</div>
            		</a>
            		</div>
            		<div class="col-sm-4">
            		<?php if(!empty(next_post($data['post']->post_id))){ ?>
            		<a href="<?php echo URLROOT.'/blog/'.next_post($data['post']->post_id)->post_slug; ?>">
            			<div class="card">
            				<span class="mx-5 py-2"><?php echo label('next_post'); ?> <i class="fa-solid fa-arrow-right"></i></span>
            			</div>
            		</a>
            		<?php } ?>
            		</div>
            	</div>
            </nav>
                    </div>
                </div>
            </div>
        </section>        
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>