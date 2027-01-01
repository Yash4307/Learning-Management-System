<?php
declare(strict_types=1);
// All dashboard values come from the active visitor's workspace.
$users=array_filter($s['users'],fn($v)=>$role==='admin'||($role==='hod' && $v['dept']===$u['dept'])||(in_array($role,['teacher','student'],true) && isset($classes[$v['class']])));
$teachers=names(array_filter($users,fn($v)=>$v['role']==='teacher'));
$preferred=isset($teachers[$s['recent']['teacher']??0])?$s['recent']['teacher']:null;
$students=array_filter($users,fn($v)=>$v['role']==='student');
$peers=array_diff_key($students,[$id=>1]);
$mentors=array_filter($classes,fn($c)=>$c['mentor']===$id);
$reports=array_filter($s['attempts'],fn($v)=>isset($tests[$v['test']]) && ($role!=='student'||$v['student']===$id));
$visibleCourse=fn($r)=>isset($classes[$r['class']]) && ($role!=='teacher'||$r['teacher']===$id);
$tasks=array_filter($s['tasks'],$visibleCourse);
$materials=array_filter($s['materials'],$visibleCourse);
$submitted=array_filter($s['submissions'],fn($r)=>isset($tasks[$r['task']]) && ($role!=='student'||$r['student']===$id));
$pending=count($tasks)-count($submitted);
$ungraded=array_filter($submitted,fn($r)=>!isset($r['grade']));
$noticeCount=$role==='teacher'?count($ungraded)+count($reports):count($tasks)+count($materials)+count($submitted);
$department=$s['departments'][$u['dept']]??'Administration';
$ref=match($role){'teacher'=>'T','student'=>'ST','hod'=>'HOD',default=>'AD'}.sprintf('%03d',$id);
$roll=$role==='student'?array_search($id,array_keys($students),true)+1:0;
$nowLocal=new DateTimeImmutable('now',new DateTimeZone('Asia/Kolkata'));
$date=$nowLocal->format('l, F j, Y');$time=$nowLocal->format('h:i A');
$hour=(int)$nowLocal->format('G');$greeting=$hour<12?'Good Morning':($hour<17?'Good Afternoon':'Good Evening');
$font=$role==='admin'?'6.0.0':'6.4.0';
$headIcon=['hod'=>'user-tie','teacher'=>'chalkboard-teacher','student'=>'user-graduate','admin'=>'university'][$role];
$heading=['admin'=>'Faculty Management','hod'=>'Chairperson','teacher'=>'Teacher','student'=>'Student'][$role];
$tabs=match($role){
 'admin'=>[],
 'hod'=>['dashboard'=>['home','Overview'],'teachers'=>['chalkboard-teacher','Teachers'],'classes'=>['chalkboard','Classes']],
 'teacher'=>['dashboard'=>['home','Dashboard'],'classes'=>['book','My Classes'],'profile'=>['user','Profile'],'notifications'=>['bell','Notifications']],
 'student'=>['dashboard'=>['home','Dashboard'],'classmates'=>['users','MyClass'],'profile'=>['user-circle','Profile'],'notifications'=>['bell','Notifications']]
};
function ico(string $icon): string {return '<i class="fas fa-'.h($icon).'" aria-hidden="true"></i>';}
function sectionHeading($icon,$text):string{
    $close=in_array($text,['Teacher Management','Class Management'],true)?'<button type="button" class="close-btn" data-go="dashboard" aria-label="Close">'.ico('times').'</button>':'';
    return '<div class="section-header"><h2 class="section-title">'.ico($icon).' '.h($text).'</h2>'.$close.'</div>';}
function jump($target,$label,$icon='arrow-right'):string{
    return '<a class="dropdown-item" href="'.url('home').'#'.$target.'">'.ico($icon).'<span>'.h($label).'</span></a>';
}
function panelButton($name,$label):string{return '<button class="demo-btn" type="button" data-go="'.h($name).'">'.h($label).'</button>';}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=h($page==='home'?$heading.($role==='admin'?'':' Dashboard'):$title)?> | Learning Management System</title>
<link rel="icon" href="assets/images/book.svg">
<?php foreach(['fontawesome','solid','regular'] as $fontFile):?>
<link rel="stylesheet" href="assets/roles/<?=$font?>/css/<?=$fontFile?>.min.css"><?php endforeach ?>
<link rel="stylesheet" href="assets/roles/<?=$role?>.css">
<link rel="stylesheet" href="assets/roles/dashboard.css">
<script src="assets/demo.js" defer></script><script src="assets/roles/dashboard.js" defer></script>
</head>
<body class="role-<?=$role?>" data-page="<?=h($page)?>">
<div class="header">
 <div class="logo">
 <?php if($role==='admin'):?><h1><?=ico($headIcon)?> Faculty Management</h1>
 <?php else:?><?=ico($headIcon)?><h1><?=$heading?> <span>Dashboard</span></h1><?php endif ?>
 </div>
 <div class="header-actions">
  <div class="user-menu">
   <button class="user-btn" type="button" id="userBtn" aria-expanded="false" aria-controls="dropdownMenu">
    <span class="user-avatar"><?=h(mb_strtoupper(mb_substr($u['name'],0,1)))?></span>
    <span class="user-name"><?=h($u['name'])?></span><?=ico('chevron-down')?>
   </button>
   <div class="dropdown-menu" id="dropdownMenu">
    <button type="button" class="dropdown-item demo-toggle" data-go="switcher"><?=ico('exchange-alt')?><span>Switch role</span></button>
    <?=jump('dashboard','Dashboard','home')?>
    <?php if($role==='admin')echo jump('faculty','My Faculty','users-cog');
    if(in_array($role,['teacher','hod'],true))echo jump('classes','My Classes','book');
    echo jump('profile','My Profile','user-circle');
    foreach($nav as $route=>$label)if($route!=='home'):?>
     <a class="dropdown-item" href="<?=url($route)?>"><?=ico(['inbox'=>'envelope','reports'=>'chart-bar','tests'=>'pencil-alt','work'=>'book-open'][$route])?><span><?=h($label)?></span></a>
    <?php endif ?>
    <?php if(in_array($role,['teacher','hod'],true))echo jump('data-management','Backup & deletion','shield-alt');?>
    <button type="button" class="dropdown-item" data-go="logout"><?=ico('sign-out-alt')?><span>Logout</span></button>
   </div>
  </div>
 </div>
</div>
<dialog id="switcher" class="demo-dialog tools">
 <button type="button" data-close aria-label="Close">×</button><h2>Demo controls</h2>
 <?=form('switch',[],'switcher')?><label>View as<select name="actor">
 <?php foreach(ROLES as $r=>$label):?><optgroup label="<?=h($label)?>"><?php foreach($s['users'] as $k=>$v):if($v['role']!==$r)continue;?><option value="<?=$k?>" <?=$k===$id?'selected':''?>><?=h($label.' · '.$v['name'].($v['class']?' · '.$s['classes'][$v['class']]['name']:''))?></option><?php endforeach ?></optgroup><?php endforeach ?>
 </select></label><button>Switch</button></form>
 <div class="actions"><a href="<?=url('roles')?>">All roles</a><a href="<?=url('inbox')?>">Practice inbox</a><a href="demo.php">Home</a></div>
 <p>Use fictional data only. Changes expire after 30 minutes of inactivity or two hours total. Reset and exit discard your changes.</p>
 <div class="actions"><?=go('reset','Reset demo',[],'soft confirm')?><?=go('exit','Exit',[],'soft')?></div>
</dialog>
<main class="<?=$role==='teacher'?'container':'main-container'?>">
<?php if($flash && $flash[0]!==''):?>
<div class="tools demo-alert" role="status"><strong><?=h($flash[0])?></strong>
<?php if(isset($flash[1],$s['users'][$flash[1]]))echo go('switch','Continue as '.$s['users'][$flash[1]]['name'].' →',['actor'=>$flash[1]]);
if($role==='hod' && $page==='home')echo panelButton('classes','Manage classes');
if($role==='admin' && $page==='home')echo panelButton('manage','Manage departments');
?></div><?php endif ?>
<?php if($s['tour']):$n=$s['tour'];?><aside class="tools tour"><div><small>Guided tour · <?=$n?> / 5</small><h3><?=TOUR[$n][1]?></h3><p><?=TOUR[$n][2]?></p></div>
<div class="actions"><?php if($n<5)echo go('next','Next step →',[],'');echo go('finish',$n===5?'Finish tour':'Leave tour'); ?></div></aside><?php endif ?>
<?php if($tabs):?><div class="tabs">
<?php foreach($tabs as $slug=>[$icon,$label]):?>
<button type="button" class="tab<?=$page==='home'&&$slug==='dashboard'?' active':''?>" data-go="<?=$slug?>"><?=ico($icon)?><span><?=$label?></span>
<?php if($slug==='notifications' && $noticeCount):?><span class="badge"><?=$noticeCount?></span><?php endif ?></button>
<?php endforeach ?></div><?php endif ?>
<?php if($role==='teacher'):?>
<div class="notif-dropdown" id="notifDropdown">
<div class="notif-header">Notifications</div>
<div class="notif-section"><div class="notif-title"><?=ico('tasks')?> Assignment Submissions (<?=count($ungraded)?>)</div>
<?php foreach(array_reverse($ungraded) as $r):?><div class="notif-item"><?=person($s,$r['student'])?> submitted <a href="<?=url('work')?>"><?=h($tasks[$r['task']]['name'])?></a></div><?php endforeach ?>
<?php if(!$ungraded):?><div class="notif-item">No pending submissions</div><?php endif ?></div>
<div class="notif-section"><div class="notif-title"><?=ico('clipboard-check')?> MCQ Completions (<?=count($reports)?>)</div>
<?php foreach(array_reverse($reports) as $r):?><div class="notif-item"><?=person($s,$r['student'])?> completed <a href="<?=url('reports')?>"><?=h($tests[$r['test']]['name'])?></a></div><?php endforeach ?>
<?php if(!$reports):?><div class="notif-item">No recent completions</div><?php endif ?></div>
</div>
<?php endif ?>
<?php if($page==='home'):require __DIR__.'/overview.php';
else:?>
<section class="<?=$role==='admin'?'dashboard-section':'section active'?>">
<?=sectionHeading(['work'=>'book','tests'=>'pencil-alt','reports'=>'chart-bar','attempt'=>'pencil-alt','inbox'=>'envelope'][$page],$title)?>
<div class="tools"><div class="actions mini-nav"><?php foreach($nav as $r=>$label):?><a href="<?=url($r)?>" <?=$page===$r?'aria-current="page"':''?>><?=h($label)?></a><?php endforeach ?></div>
<?php if($page==='work')require __DIR__.'/work.php';
elseif($page==='inbox')require __DIR__.'/inbox.php';
else require __DIR__.'/assessment.php';?>
</div></section>
<?php endif ?>
</main>
</body></html>
