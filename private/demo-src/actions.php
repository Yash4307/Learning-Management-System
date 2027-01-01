<?php
declare(strict_types=1);

const ROLES=['admin'=>'Admin','hod'=>'HOD / Subadmin','teacher'=>'Teacher','student'=>'Student'];
const TOUR=[
    1=>[1,'Administration','Explore Computer Science or create a department and appoint its HOD.'],
    2=>[2,'Class management','Assign a mentor and a subject teacher. A teacher can hold both roles and enroll students as a mentor.'],
    3=>[5,'Teaching','Review Database foundations, or create a test for BSc CS · Year 1. Publish it before switching.'],
    4=>[13,'Student experience','Try a test as Anya Das. Submit it to see the score in the teacher’s analytics.'],
    5=>[5,'Analytics','Open a test report to see individual scores and the most challenging questions.']
];
class Rule extends RuntimeException {}
function ensure(bool $condition,string $message='That action is unavailable for this account.'): void {
    if(!$condition) throw new Rule($message);
}
function field(string $key,int $max=80): string {
    $s=$_POST[$key]??'';
    ensure(is_string($s) && mb_check_encoding($s,'UTF-8') && mb_strlen(trim($s))>0 && mb_strlen($s)<=$max,'Please complete the required fields within the stated limits.');
    return trim($s);
}
function num(string $k,int $low=1,int $high=100000): int {
    $n=filter_var($_POST[$k]??null,FILTER_VALIDATE_INT);
    ensure($n!==false && $n>=$low && $n<=$high,'Select a valid option or number.');
    return $n;
}
function ownsClass(array $s,int $actor,int $class,bool $mentorOnly=false): bool {
    $c=$s['classes'][$class]??null;
    if(!$c)return false;
    $u=$s['users'][$actor];
    return match($u['role']){
        'admin'=>true, 'hod'=>$u['dept']===$c['dept'],
        'teacher'=>$c['mentor']===$actor || (!$mentorOnly && $c['subject']===$actor),
        'student'=>$u['class']===$class,default=>false
    };
}
function myAttempts(array $s,int $id,int $actor): array {
    return array_filter($s['attempts'],fn($a)=>$a['test']===$id && $a['student']===$actor);
}
function addUser(array &$s,string $role,int $dept,int $class,string $name): int {
    $max=isset($s['seedVersion']) ? ['hod'=>4,'teacher'=>6,'student'=>22] : ['hod'=>6,'teacher'=>13,'student'=>60];
    ensure(count(array_filter($s['users'],fn($u)=>$u['role']===$role))<$max[$role],'Demo account limit reached. Reset the demo to start fresh.');
    $s['users'][]=compact('role','dept','class','name');
    return array_key_last($s['users']);
}
// Import only a small, fictional sample into the current visitor's workspace.
function importDashboardRows(array &$s,string $op): array {
    $faculty=$op==='faculty_csv';
    $class=$op==='classes_csv';
    $mentor=$class?num('mentor'):0;
    $lines=preg_split('/\R/u',field('csv',4096));
    $header=str_getcsv(array_shift($lines),',','"','');
    $columns=$faculty?['faculty','email','bos','chairman','emp_id','department_no','faculty_no']:($class?['name','academic','year','type','section','room','capacity']:['name']);
    ensure(!array_diff($header,$columns) && !array_diff(array_slice($columns,0,$faculty?2:1),$header)
        && count(array_unique($header))===count($header),'Use the column names shown in the CSV example.');
    ensure(count($lines)>0 && count($lines)<=7,'Include between one and seven sample rows.');
    $saved=$_POST;
    $added=[];
    try {
        foreach($lines as $line){
            $cells=str_getcsv($line,',','"','');
            ensure(count($cells)===count($header),'Each row must match the CSV header.');
            $row=array_combine($header,array_map('trim',$cells));
            foreach($row as $v)ensure(mb_strlen($v)<=80,'Use short fictional values in your CSV.');
            if($faculty){
                ensure($row['faculty']!=='' && preg_match('/^[a-z0-9._+-]+@example\.org$/iD',$row['email'])===1,'Use a faculty name and an example.org email address.');
                $_POST=['name'=>($row['bos']??'')?:$row['faculty']];
                activity($s,'department');
                $department=array_key_last($s['departments']);
                $s['facultyInfo'][$department]=$row+['date'=>date('d M Y')];
                if(!empty($row['chairman'])){
                    $_POST=['name'=>$row['chairman'],'dept'=>$department];
                    activity($s,'hod');
                }
                $added[]=$department;
            }else{
                $_POST=$row+['mentor'=>$mentor,'subject'=>0];
                activity($s,$class?'class':'teacher');
            }
        }
    }finally{$_POST=$saved;}
    if($faculty)$s['facultyImport']=$added;
    return ['home','Imported '.count($lines).' sample record(s).'];
}
function activity(array &$s,string $op): array {
    $id=$s['actor']; $u=$s['users'][$id]; $role=$u['role']; $dept=$u['dept'];
    $allowed=[
      'admin'=>['department','hod','faculty_csv'],
      'hod'=>['teacher','class','assign','place','classes_csv','teachers_csv'],
      'teacher'=>['student','csv','material','task','grade','test','question','publish','release'],
      'student'=>['begin','submit','handin']
    ];
    ensure(in_array($op,$allowed[$role],true));
    switch($op){
    case 'faculty_csv':
    case 'teachers_csv':
    case 'classes_csv':
        return importDashboardRows($s,$op);
    case 'department':
        ensure(count($s['departments'])<(isset($s['seedVersion'])?4:6),'Three extra departments per demo.');
        $name=field('name',50);
        ensure(!in_array(strtolower($name),array_map('strtolower',$s['departments']),true),'Department already exists.');
        $s['departments'][]=$name;
        return ['home','Department added. Assign its HOD below.'];
    case 'hod':
        $d=num('dept');
        ensure(isset($s['departments'][$d]) && !array_filter($s['users'],fn($v)=>$v['role']==='hod' && $v['dept']===$d),'Select a department without an HOD.');
        $new=addUser($s,'hod',$d,0,field('name',48));
        $s['recent']['hod']=$new;
        return ['home','HOD created. Continue with this account below.',$new];
    case 'teacher':
        $new=addUser($s,'teacher',$dept,0,field('name',48));
        $s['recent']['teacher']=$new;
        return ['home','Teacher added. Use Assign teacher to class or create a new class below.'];
    case 'class':
    case 'assign':
    case 'place':
        if($op!=='class'){
            $classId=num('class');
            ensure(ownsClass($s,$id,$classId));
        }
        if($op==='place'){
            $teacher=num('teacher');
            $position=field('position',12);
            ensure(in_array($position,['mentor','subject','both'],true));
            $existing=$s['classes'][$classId];
            $mentor=$position==='subject' ? $existing['mentor'] : $teacher;
            $subject=$position==='mentor' ? $existing['subject'] : $teacher;
        }else{
            $mentor=num('mentor');
            $subject=num('subject',0);
        }
        foreach([$mentor,$subject] as $k){
            if($k===0)continue;
            ensure(($s['users'][$k]['role']??null)==='teacher' && $s['users'][$k]['dept']===$dept);
        }
        if($op==='class'){
            ensure(count($s['classes'])<(isset($s['seedVersion'])?7:11),'Demo class limit reached.');
            $name=field('name',50);
            $s['classes'][]=compact('name','dept','mentor','subject');
            $key=array_key_last($s['classes']);
            if(!empty($_POST['type']))ensure(in_array($_POST['type'],['UG','PG','Both'],true),'Use UG, PG or Both for the class type.');
            foreach(['academic'=>16,'year'=>4,'type'=>8,'section'=>10,'room'=>15] as $keyName=>$limit){
                if(($_POST[$keyName]??'')!=='')$s['classes'][$key][$keyName]=field($keyName,$limit);
            }
            if(($_POST['capacity']??'')!=='')$s['classes'][$key]['capacity']=num('capacity',1,999);
        }else{
            $s['classes'][$classId]['mentor']=$mentor;
            $s['classes'][$classId]['subject']=$subject;
        }
        $who=$op==='place' ? $teacher : $mentor;
        $s['recent']['teacher']=$who;
        $msg=$who!==$mentor ? 'Subject teacher assigned. Only the class mentor can enroll students.'
            : ($mentor===$subject ? 'Mentor and subject teacher assigned. You can enroll students as this teacher.'
                                  : 'Class saved. Continue as its mentor to enroll students.');
        return ['home',$msg,$who];
    case 'csv':
    case 'student':
        $class=num('class');ensure(ownsClass($s,$id,$class,true),'Enrollment unavailable. Only the mentor of this class can enroll students.');
        $names=[];
        if($op==='csv'){
            $lines=preg_split('/\R/',field('csv',1200));
            ensure(strtolower(trim(array_shift($lines)))==='name' && count($lines)>0 && count($lines)<=20,'Use a name header and up to 20 fictional names.');
            foreach($lines as $line){
                $r=str_getcsv($line,',','"','');
                ensure(count($r)===1 && mb_strlen(trim((string)$r[0]))<=48 && preg_match("/^[\\p{L}][\\p{L} .'-]*$/u",trim((string)$r[0]))===1,'Use one fictional name per row.');
                $names[]=trim($r[0]);
            }
        }else $names[] = field('name',48);
        foreach($names as $name) $new=addUser($s,'student',$dept,$class,$name);
        $s['recent']['student']=$new;
        return ['home',count($names).' enrolled. Student IDs were assigned automatically.',$new];
    case 'task':
    case 'material':
        $class=num('class'); ensure(ownsClass($s,$id,$class));
        $key=$op==='task'?'tasks':'materials';
        ensure(count($s[$key])<18,'Demo content limit reached.');
        $s[$key][]=['name'=>field('name'),'body'=>field('body',1500),'class'=>$class,'teacher'=>$id];
        return ['work','Shared with the class.'];
    case 'handin':
        $task=num('task');
        ensure(isset($s['tasks'][$task]) && $s['tasks'][$task]['class']===$u['class']);
        $key=$task.'-'.$id;
        ensure(!isset($s['submissions'][$key]),'Already submitted.');
        ensure(count($s['submissions'])<60,'Demo submission limit reached.');
        $s['submissions'][$key]=['task'=>$task,'student'=>$id,'body'=>field('body',1500)];
        return ['work','Assignment submitted to the teacher.'];
    case 'grade':
        $k=field('submission',20);
        $r=$s['submissions'][$k]??null;
        ensure($r!==null && $s['tasks'][$r['task']]['teacher']===$id && ownsClass($s,$id,$s['tasks'][$r['task']]['class']));
        $s['submissions'][$k]['grade']=num('grade',0,100);
        $s['submissions'][$k]['feedback']=field('feedback',400);
        return ['work','Feedback returned to the student.'];
    case 'test':
        ensure(count($s['tests'])<(isset($s['seedVersion'])?6:13),'Five new tests per demo.');
        $class=num('class');ensure(ownsClass($s,$id,$class));
        $s['tests'][]=['name'=>field('name'),'class'=>$class,'teacher'=>$id,'questions'=>[],
            'published'=>false,'released'=>isset($_POST['instant']),'minutes'=>num('minutes',1,60),'tries'=>num('tries',1,3)];
        return ['tests','Draft created. Add at least one question to publish.',null,array_key_last($s['tests'])];
    case 'question':
    case 'publish':
    case 'release':
        $k=num('test'); $t=$s['tests'][$k]??null;
        ensure($t && $t['teacher']===$id && ownsClass($s,$id,$t['class']));
        if($op==='release'){
            ensure($t['published']);
            $s['tests'][$k]['released']=true;
            return ['reports','Results are now visible to students.',null,$k];
        }
        ensure(!$t['published'],'Published papers are locked.');
        if($op==='question'){
            ensure(count($t['questions'])<20,'Maximum 20 questions.');
            $options=[field('a',150),field('b',150),field('c',150),field('d',150)];
            ensure(count(array_unique($options))===4,'Enter four different answers.');
            $s['tests'][$k]['questions'][]=[field('prompt',400),...$options,num('correct',0,3)];
            return ['tests','Question saved.',null,$k];
        }
        ensure(count($t['questions'])>0,'Add a question first.');
        $s['tests'][$k]['published']=true;
        $who=array_key_first(array_filter($s['users'],fn($v)=>$v['class']===$t['class']));
        return ['tests','Test published for this class.',$who,$k];
    case 'begin':
    case 'submit':
        $k=num('test');$t=$s['tests'][$k]??null;
        ensure($t && $t['class']===$u['class'] && $t['published']);
        ensure(count(myAttempts($s,$k,$id))<$t['tries'],'No attempts remaining.');
        ensure(count($s['attempts'])<180,'Demo attempt limit reached.');
        $key=$id.'-'.$k;
        if($op==='begin'){
            $s['active'][$key]??=time()+60*$t['minutes'];
            return ['attempt','',null,$k];
        }
        ensure(isset($s['active'][$key]),'Begin the test first.');
        $late=time()>$s['active'][$key]+5;
        $answers=[];
        foreach($t['questions'] as $i=>$q)$answers[]=(!$late && isset($_POST['q'.$i]))?num('q'.$i,0,3):-1;
        unset($s['active'][$key]);
        $s['attempts'][]=score($k,$id,$t['questions'],$answers);
        return ['tests',$late?'Time expired. Unsubmitted answers were marked blank.':'Test submitted.',null,$k];
    }
    throw new Rule('Unknown action.');
}
