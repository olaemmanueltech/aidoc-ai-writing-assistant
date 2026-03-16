<?php
function post_model(){
	return new Post;
}

function posts($post_status_id = NULL){
	$model = post_model();
	$results = $model->getPosts();
	if($post_status_id){
		$results = $model->getPosts($post_status_id);
	}
	return $results;
}

function post($post_id){
	$model = post_model();
	$row = $model->getPostById($post_id);
	return $row;
}

function next_post($post_id){
	$model = post_model();
	$row = $model->getNextPostById($post_id);
	return $row;
}

function previous_post($post_id){
	$model = post_model();
	$row = $model->getPreviousPostById($post_id);
	return $row;
}

function post_exists($post_name){
	$model = post_model();
	$row = $model->getPostByName($post_name);
	if(!empty($row) > 0){
		return true;
	}else{
		return false;
	}
}

function posts_by_category($post_category_id, $post_status_id = NULL){
	$model = post_model();
	$results = $model->getPostsByCategoryId($post_category_id);
	if($post_status_id){
		$results = $model->getPostsByCategoryId($post_category_id, $post_status_id);
	}
	return $results;
}

function post_categories(){
	$model = post_model();
	$results = $model->getPostCategories();
	return $results;
}

function post_category($post_id){
	$model = post_model();
	$row = $model->getPostCategoryById($post_id);
	return $row;
}

function post_comments($post_id){
	$model = post_model();
	$results = $model->getPostComments($post_id);
	return $results;
}

function post_comment_replies($comment_id){
	$model = post_model();
	$results = $model->getPostCommentReplies($comment_id);
	return $results;
}

?>