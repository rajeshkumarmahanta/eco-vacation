<?php
include("conn.php");
include("include/breadcrumb.php");
if(!empty($_SESSION['user'])){
$user_session_id =$_SESSION['user']['id'] ?? '';
$user = $db->users()->where('id',$user_session_id)->fetch();
}
if(!empty($_SESSION['owner'])){
$owner_session_id =$_SESSION['owner']['id'] ?? '';
$owner = $db->owners()->where('id',$owner_session_id)->fetch();
}

// Get slug from URL
$website_data = $db->website_settings()->where("id","1")->fetch();
$favicon =  $website_data['favicon'];
$header_logo =  $website_data['header_logo'];
$footer_logo =  $website_data['footer_logo'];
$address =  $website_data['address'];
$copyright_text =  $website_data['copyright_text'];
$footer_text =  $website_data['footer_text'];
$contact_phone =  $website_data['contact_phone'];
$contact_email =  $website_data['contact_email'];
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
// echo $slug;
$post = $db->posts()
    ->where("slug", $slug)
    ->where("status", "published")
    ->fetch();
$meta['title']= $post['meta_title'] ?? $post['title'] ?? "Eco vacation";
$meta['keywords']= $post['meta_keywords'] ?? "Eco vacation";
$meta['description']= $post['meta_description'] ?? "Eco vacation";
// If no slug, show homepage
if ($slug == '') {
    include "home.php";
    exit;
}

if($post['type']=="property"){
  include "property-details.php";
  exit;
}
if($post['type']=="blog"){
  include "blog-post.php";
  exit;
}
if ($slug == 'owner-profile') {
    include "owner/dashboard.php";
    exit;
}
if ($slug == 'my-properties') {
    include "owner/properties.php";
    exit;
}
if ($slug == 'property-bookings') {
    include "owner/bookings.php";
    exit;
}
if ($slug == 'booking-details') {
    include "owner/booking-details.php";
    exit;
}
if($post['slug']=="profile"){
  include "profile.php";
  exit;
}
if($post['slug']=="list-your-property"){
  include "list-property.php";
  exit;
}
if($post['slug']=="blog"){
  include "blogs.php";
  exit;
}
if($post['slug']=="booking"){
  include "booking.php";
  exit;
}
if($post['slug']=="my-booking"){
  include "user-booking.php";
  exit;
}
if($post['slug']=="booking-success"){
  include "booking-success.php";
  exit;
}
if($post['slug']=='register'){
 include "register.php";
  exit;
}
if($post['slug']=='login'){
 include "login.php";
  exit;
}
if($post['slug']=='properties'){
 include "properties.php";
  exit;
}
if($post['slug']=='contact-us'){
 include "contact.php";
  exit;
}
if ($post) { // means a row was found
    if ($post['type'] == 'page') {
        include "page.php";
    }else{
        include "home.php";
    }
}
//else if($properties){
//      include "property-single.php";
// }
else{
    header("Location: " . SITE_URL . "error");
    exit;
}
