<?php require 'includes/functions.php';
$c=fn($q)=>(int)$pdo->query($q)->fetchColumn();
$st=['Visitors'=>$c('SELECT COUNT(*) FROM visitors'),'Photos shared'=>$c("SELECT COUNT(*) FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.status='approved' AND v.display_consent=1"),'Returning visitors'=>$c('SELECT COUNT(*) FROM visitors WHERE visits>1')];
$featured=$pdo->query("SELECT p.filename,v.name,p.category,p.created_at FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.status='approved' AND v.display_consent=1 AND v.privacy_consent=1 ORDER BY p.created_at DESC LIMIT 1")->fetch();
head('Home');?>
<section class="hero fade-in">
 <div class="hero-grid">
  <div class="hero-content">
   <span class="eyebrow">Visitor photo experience</span>
   <h1 class="gold">Your visit.<br>Captured beautifully.</h1>
   <p class="lead">Register once, share your favourite moments, and discover approved visitor photos in one simple digital gallery.</p>
   <div class="d-flex flex-wrap gap-2 mt-4 justify-content-center justify-content-lg-start">
    <a class="btn btn-primary btn-lg" href="register.php"><i class="fa-solid fa-arrow-right"></i> Start sharing</a>
    <a class="btn btn-outline-secondary btn-lg" href="gallery.php"><i class="fa-regular fa-images"></i> Browse gallery</a>
   </div>
  </div>
  <div class="hero-panel">
   <div class="hero-photo" style="background-image:url('<?=e($featured?'uploads/photos/'.$featured['filename']:'assets/images/background.jpg')?>')">
    <div class="hero-photo-label"><small>Featured moment</small><h4><?=e($featured['name']??'Welcome to the gallery')?></h4><span class="badge-gold"><?=e($featured['category']??'Visitor Photos')?></span></div>
   </div>
   <div class="row g-2"><?php foreach($st as $k=>$v)echo '<div class="col"><div class="metric"><strong class="count" data-n="'.$v.'">0</strong><span>'.e($k).'</span></div></div>';?></div>
  </div>
 </div>
</section>
<section class="my-5">
 <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3"><div><span class="eyebrow">How it works</span><h2 class="mt-2 mb-0">Three simple steps</h2></div><a href="about.php">Learn more <i class="fa-solid fa-arrow-up-right-from-square"></i></a></div>
 <div class="row g-3"><?php foreach([['1','Register','Create your visitor profile and choose your privacy/display preferences.','fa-user-plus'],['2','Share','Upload JPG, PNG or WebP photos with a category and live preview.','fa-cloud-arrow-up'],['3','Discover','Once approved, your moments can appear in the gallery and slideshow.','fa-tv']] as $f)echo '<div class="col-md-4 reveal"><div class="glass feature"><div class="feature-icon"><i class="fa-solid '.$f[3].'"></i></div><small class="text-secondary">STEP '.$f[0].'</small><h5>'.e($f[1]).'</h5><p>'.e($f[2]).'</p></div></div>';?></div>
</section>
<section class="glass p-4 p-md-5 rounded-4 mb-4 reveal"><div class="row align-items-center g-4"><div class="col-md-8"><span class="eyebrow">Ready when you are</span><h2 class="mt-3">Turn your visit into a shared memory.</h2><p class="text-secondary mb-0">Your photos stay subject to the project's consent and moderation flow before they appear publicly.</p></div><div class="col-md-4 text-md-end"><a class="btn btn-primary btn-lg" href="register.php">Register as visitor</a></div></div></section>
<?php foot();
