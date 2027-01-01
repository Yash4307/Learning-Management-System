<section class="<?=$role==='admin'?'dashboard-section':'section'?>" data-panel="profile" hidden>
<?=sectionHeading('user-circle','My Profile')?>
<div class="profile-grid">
<?php
$fields=['Full Name'=>$u['name'],ROLES[$role].' ID'=>$ref,'Email'=>'demo'.$id.'@example.org'];
if($role==='student')$fields['Roll Number']=$roll;
$academic=['Role'=>ROLES[$role],'Department'=>$department,'Classes'=>count($classes)];
if($role==='student')$academic+=['Class'=>$classes[$u['class']]['name'],'Mentor'=>$s['users'][$classes[$u['class']]['mentor']]['name']];
foreach([['user','Personal Information',$fields],['building',$role==='student'?'My Classes':'Department',$academic],['history','Account Information',['Status'=>'Active','Account type'=>'Demo']]] as [$i,$label,$items]):?>
<div class="profile-card"><h3><?=ico($i)?> <?=h($label)?></h3>
<?php foreach($items as $field=>$value):?><div class="info-row"><span class="info-label"><?=h($field)?></span><span class="info-value"><?=h($value)?></span></div><?php endforeach ?>
</div><?php endforeach ?></div>
<div class="tools actions"><a href="<?=url('inbox')?>">Practice inbox</a><?=panelButton('dashboard','Back to dashboard')?></div>
</section>
<?php if($role==='student'): $class=$classes[$u['class']];?>
<section class="section" data-panel="classmates" hidden>
<?=sectionHeading('users','My Classmates - '.$class['name'])?>
<div class="classmates-container">
<div class="peers-heading"><div><h3><?=ico('users')?> Your Classmates</h3><p><?=count($peers)?> in your class</p></div>
<div><button class="view-toggle-btn active" data-view="grid"><?=ico('th')?> Grid</button>
<button class="view-toggle-btn" data-view="list"><?=ico('list')?> List</button></div></div>
<div id="grid-view" class="classmates-grid">
<?php foreach($peers as $k=>$v):?>
<div class="classmate-card"><div class="classmate-avatar"><div class="avatar-circle"><?=ico('user')?></div>
<div class="classmate-status"><span class="status-indicator active"></span> Active</div></div>
<div class="classmate-info"><h4><?=h($v['name'])?></h4>
<p class="student-id"><?=ico('id-card')?> ID: ST<?=sprintf('%03d',$k)?></p>
<p class="roll-number"><?=ico('hashtag')?> Roll: <?=array_search($k,array_keys($students),true)+1?></p>
<div class="contact-info"><span class="contact-btn" title="demo<?=$k?>@example.org"><?=ico('envelope')?></span></div>
</div></div>
<?php endforeach ?></div>
<div id="list-view" class="classmates-list" hidden><div class="table-container demo-scroll"><table class="data-table modern-table">
<thead><tr><?php foreach(['hashtag'=>'Roll No','id-card'=>'Student ID','user'=>'Full Name','envelope'=>'Email','phone'=>'Phone','check-circle'=>'Status'] as $icon=>$label):?><th><?=ico($icon)?> <?=$label?></th><?php endforeach ?></tr></thead>
<tbody><?php foreach($peers as $k=>$v):?><tr><td><?=array_search($k,array_keys($students),true)+1?></td><td>ST<?=sprintf('%03d',$k)?></td><td><?=h($v['name'])?></td><td>demo<?=$k?>@example.org</td><td>—</td><td><span class="status-badge status-active">Active</span></td></tr><?php endforeach ?></tbody></table></div></div>
<div class="tools"><p>Class Mentor · <?=person($s,$class['mentor'])?> &nbsp; Subject Teacher · <?=person($s,$class['subject'])?></p></div>
</div></section>
<section class="section" data-panel="notifications" hidden><?=sectionHeading('bell','Notifications')?>
<div class="notification-grid">
<?php foreach([['tasks','Assignments','assignments',$tasks],['book','Study Materials','materials',$materials],['history','Submissions','submissions',$submitted]] as [$icon,$label,$name,$list]):?>
<div class="notification-card"><div class="notification-header"><?=ico($icon)?><div><h4><?=$label?></h4><small><?=count($list)?> total</small></div></div>
<ul class="notification-list">
<?php foreach(array_reverse($list) as $r):?><li><?=h($r['name']??$tasks[$r['task']]['name'])?><?=isset($r['grade'])?' · Graded':''?></li><?php endforeach ?>
<?php if(!$list):?><li>No <?=strtolower($label)?> yet.</li><?php endif ?></ul>
<button class="notification-btn" data-go="<?=$name?>">View <?=ucfirst($name)?></button></div>
<?php endforeach ?></div></section>
<?php endif ?>
