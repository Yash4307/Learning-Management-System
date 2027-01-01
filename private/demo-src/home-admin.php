<?php
$heads=[];
foreach($s['users'] as $k=>$v)if($v['role']==='hod')$heads[$v['dept']]=$k;
$open=array_diff_key($s['departments'],$heads);
?>
<div class="dashboard-section"><div class="stats-box">
<?php foreach([['sitemap',count($s['departments']),'Total Departments'],['user-check',count($heads),'Active HODs'],['user-clock',count($open),'Vacant Positions']] as [$ico,$number,$label]):?>
<div class="stat-card"><?=ico($ico)?><div class="stat-number"><?=$number?></div><div class="stat-label"><?=$label?></div></div>
<?php endforeach ?></div></div>
<div class="dashboard-section">
<h2 class="section-title"><?=ico('file-csv')?> Upload Faculty CSV</h2>
<?=form('faculty_csv',[],'upload-form file-demo')?>
<div class="file-input-container">
<input type="file" id="csv_file" class="file-input" accept=".csv,text/csv" aria-label="Faculty CSV with fictional records" required>
<input type="hidden" name="csv">
<button type="submit" class="upload-btn"><?=ico('upload')?> Upload &amp; Process</button></div>
</form>
<div class="info-box"><h4><?=ico('info-circle')?> CSV Format Instructions</h4>
<p>Your CSV file should contain the following columns. Use fictional names and example.org email addresses only.</p>
<p>Required columns: <code>faculty</code>, <code>email</code></p>
<p>Optional columns: <code>department_no</code>, <code>faculty_no</code>, <code>bos</code>, <code>chairman</code>, <code>emp_id</code></p>
<pre>department_no,faculty_no,faculty,bos,chairman,emp_id,email
1,101,Science,Data Science,Dr. Smith,EMP123,smith@example.org
2,102,Arts,History,Dr. Jones,EMP124,jones@example.org</pre>
</div>
<?php if(isset($s['facultyImport'])):?><div class="recent-uploads"><h4><?=ico('history')?> Recent CSV Uploads</h4>
<div class="upload-item"><div class="file-info"><?=ico('file-alt')?> Faculty CSV</div><span>Records: <strong><?=count($s['facultyImport'])?></strong></span></div></div><?php endif ?>
</div>
<div class="dashboard-section" id="faculty">
<div class="section-header"><h2><?=ico('users-cog')?> Manage Faculty</h2>
<div class="search-box"><input type="search" id="searchInput" placeholder="Search by name, email, department..." aria-label="Search faculty"><button type="button" id="searchBtn" aria-label="Search"><?=ico('search')?></button></div></div>
<div class="faculty-table-container" id="faculty-table-container"><div id="table-content">
<table class="faculty-table"><thead><tr>
<?php foreach(['Department No','Faculty No','Emp ID','Faculty Name','Email','BOS/Department','Chairman/HOD','Status','Added Date','CSV File','Last CSV Upload','Actions'] as $label):?><th><?=$label?></th><?php endforeach ?></tr></thead>
<tbody>
<?php foreach($s['departments'] as $k=>$name): $who=$heads[$k]??0; $meta=$s['facultyInfo'][$k]??[];?>
<tr><td><?=h($meta['department_no']??$k)?></td><td><?=h($meta['faculty_no']??(100+$k))?></td><td><?=h($meta['emp_id']??($who?'EMP'.$who:'—'))?></td>
<td><?=h($meta['faculty']??$name)?></td><td><?=h($meta['email']??($who?'demo'.$who.'@example.org':'—'))?></td><td><?=h($name)?></td>
<td><?=$who?person($s,$who):'Vacant'?></td><td><span class="demo-status"><?=$who?'Active':'Vacant'?></span></td><td><?=h($meta['date']??'—')?></td>
<td><?=$meta?'Faculty CSV':'—'?></td><td><?=h($meta['date']??'—')?></td>
<td class="tools"><?=$who?go('switch','View as HOD →',['actor'=>$who]):panelButton('manage','Appoint HOD')?></td></tr>
<?php endforeach ?></tbody></table>
<p hidden id="no-faculty">No Results Found</p></div></div>
<div class="tools actions"><?=panelButton('manage','Create department / Appoint HOD')?><?=panelButton('performance','Class performance')?></div>
</div>
<dialog class="demo-dialog tools" id="manage"><button type="button" data-close aria-label="Close">×</button>
<h2>Add a department</h2><?=form('department').input('name','Department name',50,'Artificial Intelligence')?><button>Create department</button></form>
<h2>Appoint an HOD</h2>
<?php if($open):?><?=form('hod').pick('dept','Department',$open).input('name','Fictional name')?><button>Create HOD</button></form>
<?php else:?><p>Each department has a head. Create another department to appoint someone new.</p><?php endif ?>
</dialog>
