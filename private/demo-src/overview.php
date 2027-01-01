<?php
function dialogHead($slug,$label):void{?>
<dialog id="<?=h($slug)?>" class="demo-dialog tools"><button type="button" data-close aria-label="Close">×</button>
<h2><?=h($label)?></h2>
<?php }
function classTable(array $s,array $classes):void{?>
<div class="table-container"><div class="demo-scroll"><table class="data-table">
<thead><tr><?php foreach(['Class ID','Class Name','Academic Year','Year','Type','Section','Room','Capacity','Mentor','Status','Actions'] as $label):?><th><?=$label?></th><?php endforeach ?></tr></thead><tbody>
<?php foreach(array_reverse($classes,true) as $k=>$c):?>
<tr><td><strong>C<?=sprintf('%03d',$k)?></strong></td><td><?=h($c['name'])?></td><td><?=h($c['academic']??'—')?></td><td><?=h($c['year']??'—')?></td><td><span class="type-badge type-<?=h($c['type']??'UG')?>"><?=h($c['type']??'—')?></span></td><td><?=h($c['section']??'—')?></td><td><?=h($c['room']??'—')?></td><td><?=h($c['capacity']??'—')?></td>
<td><?=person($s,$c['mentor'])?></td><td><span class="status-badge status-active">Active</span></td><td><div class="action-buttons">
<button class="btn-action btn-view" data-go="detail-<?=$k?>" aria-label="View class"><?=ico('eye')?></button>
<button class="btn-action btn-edit" data-setup="<?=$k?>" aria-label="Edit teaching assignment"><?=ico('edit')?></button>
<button class="btn-action btn-delete" data-go="data-management" aria-label="Preview class deletion"><?=ico('trash')?></button></div></td></tr>
<?php endforeach ?></tbody></table></div></div><?php }
function classCards(array $s,array $classes,array $students,int $id):void{?>
<div class="classes-header"><h3>Your Assigned Classes</h3><span class="classes-count"><?=count($classes)?> <?=count($classes)===1?'Class':'Classes'?></span></div>
<div class="classes-grid">
<?php foreach($classes as $k=>$c):?>
<div class="class-card"><div class="class-header"><span class="class-name"><?=h($c['name'])?><?=isset($c['section'])?' (Sec '.h($c['section']).')':''?></span><span class="class-badge badge-<?=$c['mentor']===$id?'mentor':'subject'?>"><?=$c['mentor']===$id?($c['subject']===$id?'Mentor + subject teacher':'Mentor'):'Subject teacher'?></span></div>
<div class="class-body">
<?php foreach([['calendar','Academic Year',$c['academic']??'—'],['layer-group','Class Type',$c['type']??'—'],['door-open','Room No',$c['room']??'—'],['users','Capacity',$c['capacity']??'—'],['user-graduate','Enrolled',count(array_filter($students,fn($v)=>$v['class']===$k)).' students']] as [$i,$label,$v]):?>
<div class="class-detail"><i class="fas fa-<?=$i?> detail-icon"></i><span class="detail-label"><?=$label?>:</span><span class="detail-value"><?=h($v)?></span></div>
<?php endforeach ?>
<progress class="enrollment-bar" aria-label="Enrollment" max="<?=max(1,(int)($c['capacity']??30))?>" value="<?=count(array_filter($students,fn($v)=>$v['class']===$k))?>"></progress>
</div><div class="class-footer">
<button class="class-btn btn-view" data-go="detail-<?=$k?>"><?=ico('eye')?> View Class</button>
<button class="class-btn btn-assignment" data-go="task" data-class="<?=$k?>"><?=ico('tasks')?> Assignment</button>
<button class="class-btn btn-info" data-go="material" data-class="<?=$k?>"><?=ico('book')?> Material</button>
<a class="class-btn btn-mcq" href="<?=url('tests',$k)?>"><?=ico('pencil-alt')?> MCQ</a>
<?php if($c['mentor']===$id):?>
<button class="class-btn btn-upload" data-go="csv" data-class="<?=$k?>"><?=ico('upload')?> CSV</button>
<button class="class-btn btn-add" data-go="enroll" data-class="<?=$k?>"><?=ico('plus')?> Add</button>
<?php endif ?>
</div></div>
<?php endforeach ?></div><?php }
?>
<div data-panel="dashboard" id="dashboard-section" class="<?=$role!=='admin'?'section active':'admin-panels'?>">
<?php if($role==='admin')require __DIR__.'/home-admin.php';
if($role==='hod'): require __DIR__.'/home-hod.php';?>
<div class="recent-classes"><h3><?=ico('history')?> Recent Classes</h3>
<?php if($classes):classTable($s,$classes);else:?><div class="no-data"><h3>No Classes Created</h3><p>Create a class to get started.</p></div><?php endif ?>
</div>
<div class="tools actions"><?=panelButton('classes','Assign teacher to class')?><?=panelButton('performance','Class performance')?></div>
<?php elseif($role==='teacher'):require __DIR__.'/home-teacher.php';
elseif($role==='student'):require __DIR__.'/home-student.php';endif ?>
</div>
<?php if($role==='hod'):?>
<section class="section" data-panel="teachers" hidden>
<?=sectionHeading('chalkboard-teacher','Teacher Management')?>
<div class="demo-counts"><span><?=ico('check-circle')?> Active: <?=count($teachers)?></span><span><?=ico('ban')?> Inactive: 0</span><span><?=ico('users')?> Total: <?=count($teachers)?></span></div>
<div class="demo-add"><button class="card-btn csv-btn" data-go="teachers-csv"><?=ico('file-csv')?> CSV Upload</button>
<button class="card-btn manual-btn" data-go="teacher"><?=ico('user-plus')?> Add Teacher</button></div>
<div class="table-container"><div class="demo-scroll"><table class="data-table"><thead><tr><th>Teacher ID</th><th>Full Name</th><th>Email</th><th>Department</th><th>Classes</th><th>Status</th><th>Actions</th></tr></thead>
<tbody><?php foreach($teachers as $k=>$name):?><tr><td>T<?=sprintf('%03d',$k)?></td><td><?=h($name)?></td><td>demo<?=$k?>@example.org</td><td><?=h($department)?></td><td><?=count(array_filter($classes,fn($c)=>$c['mentor']===$k||$c['subject']===$k))?></td><td>Active</td><td class="tools"><?=go('switch','Switch',['actor'=>$k])?><button class="soft" data-assign="<?=$k?>">Assign</button></td></tr><?php endforeach ?></tbody></table></div></div></section>
<?php dialogHead('teacher','Manual Teacher Entry'); ?>
<?=form('teacher').input('name','Fictional name')?><button>Create teacher</button></form></dialog>
<?php dialogHead('class','Manual Class Creation'); ?>
<?php if($teachers):?><p>The mentor can also teach the subject and enroll students.</p>
<?=form('class').input('name','Class name',50,'BSc AI · Year 1')?>
<div class="grid"><?=str_replace('required ','',input('academic','Academic Year',16,'2026-2027')).pick('year','Year',[1=>'1',2=>'2',3=>'3',4=>'4']).pick('type','Type',['UG'=>'UG','PG'=>'PG','Both'=>'Both']).str_replace('required ','',input('section','Section',10,'A').input('room','Room No',15,'101'))?><label>Capacity<input name="capacity" type="number" min="1" max="999" value="30"></label></div>
<?=pick('mentor','Mentor',$teachers,$preferred).pick('subject','Subject teacher',[0=>'Unassigned']+$teachers)?><button>Create class</button></form>
<?php else:?><p>Add a teacher first. They can mentor the class and enroll students.</p><?=panelButton('teacher','Add Teacher')?><?php endif ?></dialog>
<?php foreach(['teachers'=>'Teacher','classes'=>'Class'] as $kind=>$label):dialogHead($kind.'-csv','Upload '.$label.' CSV'); ?>
<?php if($kind==='teachers'||$teachers):?>
<?=form($kind.'_csv',[],'file-demo')?><label>Select CSV File<input type="file" accept=".csv,text/csv" required></label>
<input type="hidden" name="csv"><p>Use fictional names. The demo reads the CSV as text.</p>
<pre><?=$kind==='teachers'?"name\nNisha Rai\nDev Shah":"name,academic,year,type,section,room,capacity\nBSc CS Year 2,2026-2027,2,UG,A,102,30"?></pre>
<?php if($kind==='classes')echo pick('mentor','Mentor',$teachers,$preferred);?>
<button>Upload CSV</button></form>
<?php else:?><p>Add a teacher before creating classes.</p><?php endif ?></dialog><?php endforeach ?>
<?php endif ?>
<?php if($role==='teacher'||$role==='hod'):?>
<section class="section" data-panel="classes" hidden>
<?=sectionHeading($role==='hod'?'chalkboard':'book',$role==='hod'?'Class Management':'My Classes')?>
<?php if($role==='hod'):?>
<div class="demo-counts"><span><?=ico('check-circle')?> Active: <?=count($classes)?></span><span><?=ico('ban')?> Inactive: 0</span><span><?=ico('users')?> Total: <?=count($classes)?></span></div>
<div class="demo-add"><button class="card-btn csv-btn" data-go="classes-csv"><?=ico('file-csv')?> CSV Upload</button><button class="card-btn manual-btn" data-go="class"><?=ico('plus-circle')?> Create Class</button></div>
<?php if($classes):classTable($s,$classes);else:?><h3>No Classes Found</h3><?php endif ?>
<div class="tools">
<?php if($classes && $teachers):?>
<section class="card assign-panel">
<h2>Assign teacher to class</h2>
<p>Choose an existing class and a teacher. The selection replaces the current teacher in each chosen role. Only mentors can enroll students.</p>
<?=form('place')?>
<div class="placement">
<?=pick('teacher','Teacher',$teachers,$preferred).pick('class','Class',names($classes)).pick('position','Assign as',['both'=>'Mentor + subject teacher','mentor'=>'Mentor','subject'=>'Subject teacher'])?>
<button>Save assignment</button>
</div></form></section>
<?php endif ?>
</div>
<?php else:?>
<?php if($classes):classCards($s,$classes,$students,$id);else:?><h3>No Classes Assigned</h3><?php endif ?>
<div class="tools actions"><?php if(!$mentors):?>
<p>Only the mentor can enroll students. Switch to the HOD to change this assignment.</p>
<?php $hod=array_key_first(array_filter($s['users'],fn($v)=>$v['role']==='hod'&&$v['dept']===$u['dept']));if($hod)echo go('switch','Go to HOD →',['actor'=>$hod]);endif ?>
<a href="<?=url('work')?>">Coursework</a><a href="<?=url('tests')?>">MCQ Tests</a></div>
<?php endif ?>
<div class="tools"><?=panelButton('data-management','Backup & deletion')?></div></section>
<?php foreach($classes as $k=>$c):$list=array_filter($students,fn($v)=>$v['class']===$k);?>
<section class="section" data-panel="detail-<?=$k?>" hidden>
<?=sectionHeading('school',$c['name'])?>
<div class="tools">
<section class="card"><div class="row"><div><h3><?=h($c['name'])?></h3><p>Mentor · <?=person($s,$c['mentor'])?> · Subject teacher · <?=person($s,$c['subject'])?></p></div>
<?php if($role==='hod'): ?>
<div class="actions"><?=go('switch','View as mentor →',['actor'=>$c['mentor']])?>
<?php if($c['subject'] && $c['mentor']!==$c['subject'])echo go('switch','View as subject teacher →',['actor'=>$c['subject']]); ?></div>
<?php else: ?>
<span class="pill"><?=$c['mentor']===$id?($c['subject']===$id?'Mentor + subject teacher':'Mentor'):'Subject teacher'?></span>
<?php endif ?></div>
<?php if($role==='hod'):?><details><summary>Edit mentor and subject teacher</summary><p>You may select the same teacher for both roles.</p><?=form('assign',['class'=>$k]).pick('mentor','Mentor',$teachers,$c['mentor']).pick('subject','Subject teacher',[0=>'Unassigned']+$teachers,$c['subject'])?><button>Save assignments</button></form></details><?php endif ?>
<details><summary>Class roster (<?=count($list)?>)</summary>
<?php foreach($list as $k2=>$v):?><div class="row"><span>ST<?=sprintf('%03d',$k2)?> · <?=h($v['name'])?></span><?=go('switch','View as student',['actor'=>$k2])?></div><?php endforeach ?></details></section>
<div class="actions"><?=panelButton('classes','My Classes')?><?=panelButton('data-management','Class Data Management')?>
<?php if($role==='teacher'&&$c['mentor']===$id):?><button data-go="enroll" data-class="<?=$k?>">Add Student</button><?php endif ?></div></div>
</section><?php endforeach ?>
<section class="section" data-panel="data-management" hidden>
<?php $isHod=$role==='hod'; ?>
<section class="data-demo <?=$isHod?'class-data-management':'danger-zone'?>" id="data-management">
<h3 class="class-data-title"><?=ico('shield-alt')?> Class data management</h3>
<p class="class-data-desc">Preview only. These examples use a sample class. Nothing is copied, downloaded or deleted.</p>
<div class="<?=$isHod?'class-data-grid':'danger-grid'?>">
<div class="<?=$isHod?'class-data-box':'danger-card'?>">
<h4><?=ico('database')?> Backup Class Data</h4>
<p>See how a backup would include <?=$isHod?'the class roster, teacher assignments and results.':'teaching materials, assignments and tests.'?></p>
<details><summary><?=ico('cloud-upload-alt')?> Preview backup</summary>
<span class="preview-status">Simulation complete. No archive or file was created.</span></details>
</div>
<div class="<?=$isHod?'class-data-box':'danger-card'?> danger">
<h4><?=ico('trash-alt')?> <?=$isHod?'Delete Class &amp; Data':'Delete Class Data'?></h4>
<p>Review a simulated deletion for a sample class.</p>
<details><summary><?=ico('trash')?> Preview deletion</summary>
<details><summary>Simulate confirmation</summary>
<span class="preview-status">Simulation complete. All content is unchanged.</span></details></details>
</div></div></section>
<div class="tools actions"><?=panelButton('classes','Back to classes')?></div></section>
<?php endif ?>
<?php if($role==='teacher'):?>
<?php if($mentors):dialogHead('enroll','Add Student');?>
<?=form('student').pick('class','Mentored class',names($mentors)).input('name','Fictional name')?><button>Enroll student</button></form></dialog>
<?php dialogHead('csv','Upload Students CSV'); ?>
<?=form('csv',[],'file-demo').pick('class','Mentored class',names($mentors))?>
<label>Choose a CSV or paste fictional names below<input type="file" accept=".csv,text/csv"></label>
<?=area('csv','CSV format · up to 20 names',1200,"name\nAlia Rai\nSam Joshi")?><button>Import students</button></form></dialog>
<?php endif ?>
<?php foreach(['task'=>'Add Assignment','material'=>'Add Study Material'] as $opName=>$label):dialogHead($opName,$label); ?>
<?php if($classes):?><?=form($opName).input('name','Title',80).pick('class','Class',names($classes)).area('body',$opName==='task'?'Instructions':'Study notes')?>
<div class="actions"><button>Share with class</button><button type="button" class="soft sample">Use sample</button></div></form>
<?php else:?><p>Ask the HOD to assign a class first.</p><?php endif ?></dialog><?php endforeach ?>
<?php endif ?>
<?php if($role==='admin'||$role==='hod'):?>
<section class="<?=$role==='admin'?'dashboard-section':'section'?>" data-panel="performance" hidden>
<div class="tools"><h2>Class performance</h2>
<p>Completed test attempts across your classes. A score of 50% or higher counts as a pass.</p>
<section class="card">
<?php if(!$classes):?><p>Add a class to see its report.</p><?php endif ?>
<?php foreach($classes as $cid=>$class):
$attempts=array_filter($reports,fn($r)=>$tests[$r['test']]['class']===$cid);
$n=count($attempts);
$passed=count(array_filter($attempts,fn($r)=>2*$r['marks']>=$r['total']));
$rate=$n?round(100*$passed/$n):0;
?>
<div class="measure"><span><?=h($class['name'])?> · <?=$n?> attempts</span>
<progress aria-label="Pass rate" max="100" value="<?=$rate?>"></progress><strong><?=$n?$rate.'%':'—'?></strong></div>
<?php endforeach ?>
</section><?=panelButton('dashboard','Back to dashboard')?></div></section>
<?php endif ?>
<?php require __DIR__.'/account.php'; ?>
