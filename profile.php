<?php require_login();$u=current_user();$page_title="Profile";include "partials/header.php";?>
<div class="profile-page"><div class="profile-card"><span class="avatar avatar-xl"><?=strtoupper(substr($u['name'],0,1))?></span><span class="eyebrow"><?=strtoupper($u['role'])?></span><h1><?=e($u['name'])?></h1><p><?=e($u['bio'] ?: 'Building meaningful work through skills and opportunities.')?></p><div class="profile-meta"><span>✉ <?=e($u['email'])?></span><span>✦ <?=e($u['skills'] ?: 'Open to opportunities')?></span></div></div></div>
<?php include "partials/footer.php"; ?>
