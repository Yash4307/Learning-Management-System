<?php if($page==='attempt'):
$t=$tests[$key];$until=$s['active'][$id.'-'.$key];?>
<section class="card"><div class="row"><h2><?=h($t['name'])?></h2><strong class="pill" id="clock" data-left="<?=max(0,$until-time())?>">Timed test</strong></div>
<p>One mark per question. Unanswered questions earn zero. Stay on this page until submission.</p>
<?=form('submit',['test'=>$key])?>
<?php foreach($t['questions'] as $i=>$q):?><fieldset><legend><?=$i+1?>. <?=h($q[0])?></legend>
<?php for($j=0;$j<4;$j++):?><label class="option"><input type="radio" name="q<?=$i?>" value="<?=$j?>"> <?=h($q[$j+1])?></label><?php endfor ?></fieldset><?php endforeach ?>
<button>Submit test</button></form></section>
<?php elseif($page==='reports'):?>
<h2>Test analytics</h2>
<?php if(!$tests):?><p>Reports will appear after you create a test.</p><?php endif ?>
<?php foreach(array_reverse($tests,true) as $k=>$t):
$results=array_filter($s['attempts'],fn($a)=>$a['test']===$k);
$percentages=array_map(fn($a)=>100*$a['marks']/$a['total'],$results);
$count=count($results); ?>
<section class="card"><div class="row"><div><small><?=h($classes[$t['class']]['name'])?></small><h2><?=h($t['name'])?></h2></div>
<?php if($t['published']&&!$t['released'])echo go('release','Publish results',['test'=>$k],'');?></div>
<?php if(!$count):?><p>No attempts yet.</p><?php else:?>
<div class="stats"><?=metric($count,'Attempts').metric(round(array_sum($percentages)/$count).'%','Average').metric(round(max($percentages)).'%','Highest').metric(round(100*count(array_filter($percentages,fn($x)=>$x>=50))/$count).'%','Pass rate · 50% cutoff')?></div>
<h3>Correct answers by question</h3>
<?php foreach($t['questions'] as $i=>$q): $right=count(array_filter($results,fn($a)=>$a['answers'][$i]===$q[5]));?>
<div class="measure"><span><?=h($q[0])?></span><progress max="<?=$count?>" value="<?=$right?>"></progress><b><?=$right?> / <?=$count?></b></div>
<?php endforeach ?>
<details><summary>Review submissions</summary><?php foreach(array_reverse($results) as $a):?>
<div class="row"><strong><?=person($s,$a['student'])?></strong><b><?=$a['marks']?> / <?=$a['total']?></b></div>
<?php foreach($a['answers'] as $i=>$ans):?><p><?=$i+1?>. <?=$ans<0?'Skipped':h($t['questions'][$i][$ans+1])?> · <?=$ans===$t['questions'][$i][5]?'Correct':'Incorrect'?></p><?php endforeach;endforeach ?></details>
<?php endif ?></section>
<?php endforeach; else:?>
<?php if($role==='teacher' && $classes):?>
<details class="card" <?=!$tests?'open':''?>><summary>＋ Create a test</summary>
<?=form('test').input('name','Test title',80,'Introduction to AI').pick('class','Class',names($classes),$key)?>
<div class="grid"><label>Time in minutes<input type="number" min="1" max="60" name="minutes" value="10" required></label>
<label>Attempts allowed<input type="number" min="1" max="3" name="tries" value="1" required></label></div>
<label class="option"><input type="checkbox" name="instant" checked> Show results immediately</label><button>Save draft</button></form></details>
<?php endif ?>
<h2><?=$role==='student'?'Available tests':'My tests'?></h2>
<?php if(!$tests):?><p>No tests for this account yet. Check class assignments with your HOD or teacher.</p><?php endif ?>
<?php foreach(array_reverse($tests,true) as $k=>$t):?>
<section class="card"><div class="row"><div><small><?=h($classes[$t['class']]['name'])?></small><h2><?=h($t['name'])?></h2></div>
<strong class="pill"><?=$t['published']?'Published':'Draft'?></strong></div>
<p><?=count($t['questions'])?> questions · <?=$t['minutes']?> min · <?=$t['released']?'Instant results':'Teacher releases results'?></p>
<?php if($role==='teacher'):?>
<?php if(!$t['published']):?>
<?=form('question',['test'=>$k]).area('prompt','Question',400)?><div class="grid">
<?php foreach(['a','b','c','d'] as $v)echo input($v,'Choice '.strtoupper($v),150);?></div>
<?=pick('correct','Correct choice',['A','B','C','D'])?><button>Add question</button></form>
<?php if($t['questions'])echo go('publish','Publish test →',['test'=>$k]);endif ?>
<details><summary>Review questions</summary><?php foreach($t['questions'] as $i=>$q):?><p><?=$i+1?>. <?=h($q[0])?> · <b><?=h($q[1+$q[5]])?></b></p><?php endforeach ?></details>
<?php else:$tries=myAttempts($s,$k,$id);$left=$t['tries']-count($tries);?>
<div class="row"><span><?=$left?> attempt(s) left</span>
<?php if($left)echo go('begin',isset($s['active'][$id.'-'.$k])?'Resume test':'Start test',['test'=>$k],'');?></div>
<?php foreach($tries as $a):if(!$t['released']):?><p>Submitted · Awaiting results</p><?php else:?>
<details <?=$key===$k?'open':''?>><summary>Score · <?=$a['marks']?> / <?=$a['total']?> (<?=round(100*$a['marks']/$a['total'])?>%)</summary>
<?php foreach($t['questions'] as $i=>$q):$ans=$a['answers'][$i];?><p><b><?=h($q[0])?></b><br>Your answer · <?=$ans===-1?'Skipped':h($q[1+$ans])?><br>Correct answer · <?=h($q[1+$q[5]])?></p><?php endforeach ?></details>
<?php endif;endforeach;endif ?></section>
<?php endforeach;endif ?>
