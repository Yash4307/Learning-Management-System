<?php
declare(strict_types=1);
function h($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function url(string $p,int $k=0):string{return 'demo.php?p='.$p.($k?'&amp;id='.$k:'');}
function hidden($k,$v):string{return '<input type="hidden" name="'.h($k).'" value="'.h($v).'">';}
function form($op,$fields=[],$cls=''):string{
    global $page, $key;
    $html='<form action="'.url(rawurlencode($page),$key).'" method="post" class="'.h($cls).'">'.hidden('csrf',$_SESSION['csrf']).hidden('op',$op);
    foreach($fields as $k=>$v)$html.=hidden($k,$v);
    return $html;
}
function go($op,$label,$fields=[],$style='soft'):string{
    return form($op,$fields,'inline').'<button class="'.h($style).'">'.h($label).'</button></form>';
}
function input($name,$label,$max=48,$ph='',$kind='text'):string{
    return '<label>'.h($label).'<input required type="'.$kind.'" name="'.h($name).'" placeholder="'.h($ph).'" maxlength="'.$max.'" autocomplete="off"></label>';
}
function pick($name,$label,$options,$current=null):string{
    $r='<label>'.h($label).'<select name="'.h($name).'" required>';
    foreach($options as $k=>$v)$r.='<option value="'.h($k).'"'.($current===$k?' selected':'').'>'.h($v).'</option>';
    return $r.'</select></label>';
}
function area($k,$label,$max=1500,$default=''):string{
    return '<label>'.h($label).'<textarea name="'.$k.'" required rows="3" maxlength="'.$max.'">'.h($default).'</textarea></label>';
}
function names($rows):array{return array_map(fn($v)=>$v['name'],$rows);}
function metric($n,$label):string{return '<div class="metric"><strong>'.h($n).'</strong><span>'.h($label).'</span></div>';}
function person($s,$k):string{return h($s['users'][$k]['name']??'Unassigned');}
function mark($name):string{
    $paths=[
    'admin'=>'M3 21h18M5 18V9m5 9V9m4 9V9m5 9V9M2 7h20L12 2Z',
    'hod'=>'M9 3h6v5H9zM2 16h7v5H2zM15 16h7v5h-7zM12 8v4m-7 4v-4h14v4',
    'teacher'=>'M3 14V4h18v12h-8m-5 0 7-7m-6 3h6v-2M3 21l5-5 3 3-2 2',
    'student'=>'M2 9l10-5 10 5-10 5zM6 11v6q6 5 12 0v-6m4-2v7'];
    return '<svg class="symbol" viewBox="0 0 24 24" aria-hidden="true"><path d="'.$paths[$name].'"/></svg>';
}
$icons=['admin'=>1,'hod'=>2,'teacher'=>5,'student'=>13];
foreach($s['recent']??[] as $kind=>$recent)if(($s['users'][$recent]['role']??null)===$kind)$icons[$kind]=$recent;
$descriptions=['admin'=>'Create a department and appoint its head.','hod'=>'Build a class and assign its teaching team.','teacher'=>'Enroll students, publish tests and analyze scores.','student'=>'Study, submit assignments and take a test.'];
$title=$page==='welcome'?'Learning Management System':($page==='roles'?'Explore Demo':($nav[$page]??'Take a test'));
if($s && !in_array($page,['welcome','roles'],true)){
    require __DIR__.'/dashboard.php';
    return;
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($title)?> · LMS</title><link rel="icon" href="assets/images/book.svg"><link rel="stylesheet" href="assets/demo.css"><script src="assets/demo.js" defer></script></head>
<body>
<header><div class="bar"><a class="brand" href="demo.php"><img width="44" height="44" alt="" src="assets/images/book.svg">Learning Management System</a>
<div class="actions">
<?php if($s): ?><a class="light" href="<?=url('roles')?>">Switch role</a>
<?=go('reset','Reset demo',[],'light confirm')?><?=go('exit','Exit',[],'light')?>
<?php elseif($config['staff']): ?><a class="light" href="index.php?staff=1">Regular login</a>
<?php else: ?><span class="light">Public demo</span><?php endif ?></div></div></header>
<main>
<?php if($s && !isset($s['seedVersion']) && in_array($page,['roles','home'],true)):?>
<p class="notice">This session still has the earlier sample data. Open a private window for the smaller demo, or reset only if you want to discard your changes.</p>
<?php endif ?>
<?php if($flash && $flash[0]!==''): ?><div class="notice" role="status"><?=h($flash[0])?>
<?php if(isset($flash[1],$s['users'][$flash[1]]))echo go('switch','Continue as '.$s['users'][$flash[1]]['name'].' →',['actor'=>$flash[1]]); ?></div><?php endif ?>
<?php if($page==='welcome'): ?>
<section class="hero">
<div><small>Interactive portfolio</small><h1>One class.<br><em>Four perspectives.</em></h1>
<p>Build a department, teach a class, then switch seats and take the test. Every change stays in your own practice space.</p>
<div class="actions"><a class="btn" href="<?=url('roles')?>">Explore Demo ↗</a><?=go('tour','Start guided tour')?>
<?php if($s): ?><a href="<?=url('home')?>">Resume dashboard</a><?php endif ?></div>
<p class="hint">No signup or passwords. Open the account menu to switch roles.</p></div>
<div class="preview"><div class="sheet">
<div class="row"><small>Class snapshot</small><strong class="pill">Sample</strong></div><h2>BSc CS · Year 1</h2>
<p>Database foundations · Sample attempt</p><div class="attempt-summary"><strong>2 / 3</strong><span>Correct answers</span></div><div class="graph" aria-hidden="true">
<?php foreach([100,100,33] as $v): ?><div><i class="b<?=$v?>"></i></div><?php endforeach ?>
</div><div class="row"><span>1 submission</span><span>3 questions</span></div></div></div>
</section>
<div class="intro"><?php foreach($descriptions as $r=>$desc):?><?=form('switch',['actor'=>$icons[$r]],'role-link')?><button class="item" aria-label="Explore as <?=h(ROLES[$r])?>"><?=mark($r)?><span class="role-label"><?=ROLES[$r]?></span><span class="role-text"><?=$desc?></span></button></form><?php endforeach ?></div>
<?php if($config['staff']):?><p class="center">Already have an account? <a href="adminlogin.php">Admin &amp; HOD login</a> · <a href="index.php?staff=1">Teacher &amp; student login</a></p><?php endif ?>
<?php elseif($page==='roles'):?>
<div class="row"><div><small>Explore Demo</small><h1>Choose your role</h1></div><?=go('tour','Start guided tour →')?></div>
<p>Choose a role or a specific account. Open the account menu to switch roles and keep your work.</p>
<div class="grid"><?php foreach($icons as $r=>$k): ?>
<section class="card role"><?=mark($r)?><h2><?=ROLES[$r]?></h2><p><?=$descriptions[$r]?></p>
<?=go('switch',($s?'Continue as '.$s['users'][$k]['name']:'Explore as '.ROLES[$r]).' →',['actor'=>$k],'')?>
<?php if($s && $r!=='admin'): ?>
<details><summary>Choose a specific account</summary>
<?=form('switch').pick('actor','Fictional account',array_map(fn($v)=>$v['name'].' · '.($v['class']?$s['classes'][$v['class']]['name']:$s['departments'][$v['dept']]),array_filter($s['users'],fn($v)=>$v['role']===$r)))?><button>Continue</button></form></details>
<?php endif ?></section><?php endforeach ?></div>
<?php endif ?>
</main><footer>Private practice space · Use fictional data only · Expires after 30 minutes of inactivity or two hours total</footer></body></html>
