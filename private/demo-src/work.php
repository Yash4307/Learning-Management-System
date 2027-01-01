<?php if($role==='teacher' && $classes):?>
<div class="grid">
<?php foreach(['task'=>'assignment','material'=>'study material'] as $op=>$label):?>
<details class="card"><summary>＋ Add <?=$label?></summary>
<?=form($op).input('name','Title',80).pick('class','Class',names($classes)).area('body',$op==='task'?'Instructions':'Study notes')?>
<div class="actions"><button>Share with class</button><button type="button" class="soft sample">Use sample</button></div></form></details>
<?php endforeach ?></div><?php endif ?>
<?php foreach(['tasks'=>'Assignments','materials'=>'Study materials'] as $table=>$label):
$rows=array_filter($s[$table],fn($v)=>isset($classes[$v['class']]) && ($role==='student'||$v['teacher']===$id));?>
<div data-work="<?=$table==='tasks'?'assignments':'materials'?>"><h2><?=$label?></h2>
<?php if($table==='tasks' && $rows):?><p hidden id="no-submissions">No submissions yet.</p><?php endif ?>
<?php if(!$rows):?><p>Nothing shared yet.</p><?php endif ?>
<?php foreach(array_reverse($rows,true) as $k=>$r):?>
<section class="card"><small><?=h($classes[$r['class']]['name'])?> · <?=person($s,$r['teacher'])?></small>
<h3><?=h($r['name'])?></h3><p><?=nl2br(h($r['body']))?></p>
<?php if($table==='tasks'):
$answers=array_filter($s['submissions'],fn($v)=>$v['task']===$k && ($role==='teacher'||$v['student']===$id));
if($role==='student'&&!$answers):?>
<?=form('handin',['task'=>$k]).area('body','Your response')?><button>Submit assignment</button></form>
<?php elseif(!$answers):?><p>Awaiting submissions.</p><?php endif ?>
<?php foreach($answers as $uid=>$result):?><details open><summary>Submitted · <?=person($s,$result['student'])?></summary>
<p><?=nl2br(h($result['body']))?></p>
<?php if(isset($result['grade'])):?><strong><?=$result['grade']?> / 100</strong><p><?=h($result['feedback'])?></p><?php endif ?>
<?php if($role==='teacher'):?><?=form('grade',['submission'=>$uid])?><label>Marks out of 100<input type="number" name="grade" min="0" max="100" required></label>
<?=area('feedback','Feedback',400)?><button>Return grade</button></form><?php endif ?></details>
<?php endforeach;endif ?></section>
<?php endforeach ?></div><?php endforeach ?>
