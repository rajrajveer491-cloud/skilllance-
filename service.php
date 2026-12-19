<?php
require_once "config/db.php";
$id=(int)($_GET['id']??0);
$stmt=$conn->prepare("SELECT s.*,u.name,u.email,u.bio,u.skills FROM services s JOIN users u ON u.id=s.user_id WHERE s.id=? AND s.status='approved'");
$stmt->bind_param("i",$id);$stmt->execute();$s=$stmt->get_result()->fetch_assoc();
if(!$s) die("Service not found.");
$page_title=$s['title']." — SkillLance"; include "partials/header.php";
?>
<div class="detail-layout">
<section>
<div class="detail-cover"><span class="category-tag"><?=e($s['category'])?></span><div class="detail-symbol"><?=strtoupper(substr($s['category'],0,1))?></div></div>
<div class="detail-content"><span class="eyebrow"><?=e($s['category'])?></span><h1><?=e($s['title'])?></h1><div class="seller-line large"><span class="avatar"><?=strtoupper(substr($s['name'],0,1))?></span><span><b><?=e($s['name'])?></b><small><?=e($s['skills'] ?: 'Independent creator')?></small></span></div><hr><h2>About this service</h2><p class="long-text"><?=nl2br(e($s['description']))?></p></div>
</section>
<aside class="order-box"><div class="price-label">STARTING FROM</div><div class="price">₹<?=number_format($s['price'],2)?></div><div class="delivery">◷ <?=e($s['delivery_days'])?> day delivery</div><?php if(is_logged_in() && current_user()['role']==='client'): ?><form method="post" action="client/place_order.php"><input type="hidden" name="service_id" value="<?=$s['id']?>"><textarea name="message" placeholder="Tell the freelancer about your project..." required></textarea><button class="btn btn-block">Request this service →</button></form><?php elseif(!is_logged_in()): ?><a class="btn btn-block" href="<?= $root ?>auth/login.php">Log in to order</a><?php else: ?><div class="notice">Clients can request this service.</div><?php endif; ?><div class="secure">✓ Professional workflow<br>✓ Clear order tracking<br>✓ Review after completion</div></aside>
</div>
<?php include "partials/footer.php"; ?>
