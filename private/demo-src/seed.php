<?php
declare(strict_types=1);

function seed(): array {
    $s = [
        'departments'=>[], 'users'=>[], 'classes'=>[], 'tests'=>[], 'attempts'=>[],
        'materials'=>[], 'tasks'=>[], 'submissions'=>[], 'mail'=>[], 'security'=>[],
        'actor'=>1, 'tour'=>0, 'active'=>[], 'limits'=>[]
    ];
    // Keep the tour accounts stable across versions and existing sessions.
    $s['seedVersion']=2;
    $s['departments']=[1=>'Computer Science'];
    $s['users']=[
        1=>['name'=>'Asha Rao','role'=>'admin','dept'=>0,'class'=>0],
        2=>['name'=>'Mira Sen','role'=>'hod','dept'=>1,'class'=>0],
        5=>['name'=>'Kavya Shah','role'=>'teacher','dept'=>1,'class'=>0],
        13=>['name'=>'Anya Das','role'=>'student','dept'=>1,'class'=>1],
        14=>['name'=>'Vivaan Das','role'=>'student','dept'=>1,'class'=>1],
    ];
    $s['classes'][1]=['name'=>'BSc CS · Year 1','dept'=>1,'mentor'=>5,'subject'=>5,
        'academic'=>'2026-2027','year'=>'1','type'=>'UG','section'=>'A','room'=>'101','capacity'=>30];
    $questions=[
        ['Which SQL command reads rows?','INSERT','SELECT','UPDATE','DELETE',1],
        ['What uniquely identifies a row?','View','Foreign key','Primary key','Table name',2],
        ['Which clause filters rows before grouping?','WHERE','ORDER BY','HAVING','LIMIT',0]
    ];
    $s['tests'][1]=['name'=>'Database foundations','teacher'=>5,'class'=>1,'questions'=>$questions,
        'published'=>true,'released'=>true,'minutes'=>10,'tries'=>2];
    $s['materials'][1]=['name'=>'Database foundations · Revision notes',
        'body'=>'A primary key identifies each row. SELECT reads rows, and WHERE narrows the rows returned by a query.',
        'teacher'=>5,'class'=>1];
    $s['tasks'][1]=['name'=>'Database foundations · Practice',
        'body'=>'Describe a real-world table and explain which column you would use as its primary key.',
        'teacher'=>5,'class'=>1];
    $s['attempts'][]=score(1,14,$questions,[1,2,3]);
    return $s;
}
function score(int $test,int $student,array $questions,array $answers): array {
    $marks=0;
    foreach($questions as $i=>$q) if(($answers[$i]??-1)===$q[5]) $marks++;
    return ['test'=>$test,'student'=>$student,'answers'=>$answers,'marks'=>$marks,'total'=>count($questions)];
}
