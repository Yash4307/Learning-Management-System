<?php
declare(strict_types=1);
require __DIR__.'/seed.php';
require __DIR__.'/actions.php';
require __DIR__.'/mailbox.php';

ini_set('display_errors','0');
ini_set('log_errors','1');
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
ini_set('session.gc_maxlifetime','7200');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; object-src 'none'; base-uri 'none'; form-action 'self'; img-src 'self' data:");
function bad(int $n,string $msg):never {http_response_code($n);exit($msg);}
function redirectTo(string $page,int $key=0):never {
    header('Location: demo.php?p='.rawurlencode($page).($key?'&id='.$key:''),true,303);exit;
}
function sql(PDO $pdo,string $query,array $args=[]): PDOStatement {
    $st=$pdo->prepare($query); $st->execute($args);return $st;
}
function throttle(PDO $pdo,string $key,int $max,int $ttl):void {
    $now=time();
    sql($pdo,'INSERT INTO demo_limits(bucket,hits,expires) VALUES (?,1,?) ON DUPLICATE KEY UPDATE hits=IF(expires<=?,1,hits+1),expires=IF(expires<=?,?,expires)',[$key,$now+$ttl,$now,$now,$now+$ttl]);
    if((int)sql($pdo,'SELECT hits FROM demo_limits WHERE bucket=?',[$key])->fetchColumn()>$max)bad(429,'Demo limit reached. Please try again later.');
}
function rotateDemo():void {
    if(!session_regenerate_id(true)) throw new RuntimeException();
    $_SESSION['csrf']=bin2hex(random_bytes(24));
}
set_exception_handler(function(Throwable $e){
    if(ob_get_level())ob_clean();
    error_log('Portfolio demo: '.get_class($e).' in '.basename($e->getFile()).' line '.$e->getLine());
    bad(500,'Preview unavailable. Check the private server configuration.');
});
ob_start();
$config=require $settings;
if(strlen($config['secret'])<50 || str_starts_with($config['secret'],'REPLACE_'))bad(503,'Configure the application secret.');
if($config['https'] && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS']==='off'))bad(403,'Use HTTPS to open this demo.');
if($config['https']){
    $host=parse_url($config['app_url']??'',PHP_URL_HOST);
    if(!$host || strcasecmp($host,explode(':',$_SERVER['HTTP_HOST']??'')[0])!==0)bad(400,'Use the configured site address.');
}
session_name('LMSDEMO');
session_set_cookie_params(['path'=>'/','secure'=>$config['https'],'httponly'=>true,'samesite'=>'Lax']);
session_start();
$_SESSION['csrf']??=bin2hex(random_bytes(24));
$post=$_SERVER['REQUEST_METHOD']==='POST';
if(!$post && !in_array($_SERVER['REQUEST_METHOD'],['GET','HEAD'],true)) bad(405,'Method unavailable.');
if($post && (!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf'])))bad(403,'Form expired. Reload the demo before continuing.');
$page=is_string($_GET['p']??null)?$_GET['p']:'welcome';
$key=(int)filter_var($_GET['id']??0,FILTER_VALIDATE_INT);
$op=$post && is_string($_POST['op']??null)?$_POST['op']:'';
$now=time();
$flash=$_SESSION['flash']??null;unset($_SESSION['flash']);
$w=$_SESSION['workspace']??'';
$s=null;
if($w!=='' || $post){
    $pdo=new PDO($config['dsn'],$config['user'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
    $client=hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'unknown',$config['secret']);
    if($post)throttle($pdo,hash('sha256','write'.$client),240,60);
    if(!$w || $op==='reset'||random_int(1,16)===1){
        sql($pdo,'DELETE FROM demo_workspaces WHERE expires<=? LIMIT 40',[$now]);
        sql($pdo,'DELETE FROM demo_limits WHERE expires<=? LIMIT 80',[$now]);
    }
    $pdo->beginTransaction();
    if($w!==''){
        $row=sql($pdo,'SELECT created_at,payload FROM demo_workspaces WHERE visitor=? AND expires>? FOR UPDATE',[$w,$now])->fetch();
        if($row){
            $s=json_decode($row['payload'],true,64,JSON_THROW_ON_ERROR);
            $created=(int)$row['created_at'];
        }else{
            $_SESSION=[];rotateDemo();$pdo->commit();
            $_SESSION['flash']=['Your practice space expired. Pick a role to start again.',null];
            redirectTo('roles');
        }
    }
    if($op==='exit'){
        sql($pdo,'DELETE FROM demo_workspaces WHERE visitor=?',[$w]);
        $pdo->commit();$_SESSION=[];rotateDemo();redirectTo('welcome');
    }
    $fresh=(!$s && in_array($op,['switch','tour'],true)) || ($s && $op==='reset');
    if($fresh){
        throttle($pdo,hash('sha256','new'.$client),16,3600);
        throttle($pdo,hash('sha256','global'),1000,3600);
        if(!$s && (int)sql($pdo,'SELECT COUNT(*) FROM demo_workspaces')->fetchColumn()>=500)bad(503,'Demo is busy. Please try again later.');
        if($w!=='')sql($pdo,'DELETE FROM demo_workspaces WHERE visitor=?',[$w]);
        $w=bin2hex(random_bytes(32)); $created=$now; $s=seed();
    }
    if(!$s)bad(403,'Choose a demo role first.');
    if($post){
        try{
            $rotate=false;
            if($op==='reset'){
                $rotate=true;$dest=['roles','Reset complete. Choose any role.'];
            }elseif($op==='switch'){
                $actor=num('actor');ensure(isset($s['users'][$actor]));
                $s['recent'][$s['users'][$actor]['role']]=$actor;
                $s['actor']=$actor;$s['tour']=0;$rotate=true;$dest=['home',''];
            }elseif($op==='tour' || $op==='next'){
                $n=$op==='tour'?1:$s['tour']+1;
                ensure(isset(TOUR[$n]) && ($op==='tour'||$s['tour']>0));
                $s['tour']=$n;$s['actor']=TOUR[$n][0];$rotate=true;
                $dest=[match($n){3,4=>'tests',5=>'reports',default=>'home'},''];
            }elseif($op==='finish'){
                $s['tour']=0;$dest=['home','Tour finished. Keep exploring or reset your demo.'];
            }elseif(in_array($op,['otp','reset_link','verify','open_link','set_password','check_password'],true)){
                $dest=mailbox($s,$op);
            }else{
                $dest=activity($s,$op);
            }
            ensure(strlen(json_encode($s,JSON_THROW_ON_ERROR))<380000,'Demo storage limit reached. Reset to continue.');
        }catch(Rule $e){
            $pdo->rollBack();
            $_SESSION['flash']=[$e->getMessage(),null];
            redirectTo($fresh?'roles':$page,$key);
        }
    }
    $expiry=min($created+7200,$now+1800);
    if($fresh)sql($pdo,'INSERT INTO demo_workspaces (visitor,created_at,touched,expires,payload) VALUES (?,?,?,?,?)',[$w,$created,$now,$expiry,json_encode($s,JSON_THROW_ON_ERROR)]);
    elseif($post)sql($pdo,'UPDATE demo_workspaces SET touched=?,expires=?,payload=? WHERE visitor=?',[$now,$expiry,json_encode($s,JSON_THROW_ON_ERROR),$w]);
    else sql($pdo,'UPDATE demo_workspaces SET touched=?,expires=? WHERE visitor=?',[$now,$expiry,$w]);
    $pdo->commit();
    if($post){
        if($rotate)rotateDemo();
        $_SESSION['workspace']=$w;
        $_SESSION['flash']=[$dest[1],$dest[2]??null];
        redirectTo($dest[0],$dest[3]??0);
    }
}
if(!$s && !in_array($page,['welcome','roles'],true))redirectTo('roles');
if($s){
    $id=$s['actor'];$u=$s['users'][$id];$role=$u['role'];
    $classes=array_filter($s['classes'],fn($c,$i)=>ownsClass($s,$id,$i),ARRAY_FILTER_USE_BOTH);
    $tests=array_filter($s['tests'],fn($t)=>isset($classes[$t['class']]) && ($role==='teacher'?$t['teacher']===$id:($role!=='student'||$t['published'])));
    $nav=['home'=>'Overview'];
    if(in_array($role,['teacher','student'],true))$nav+=['work'=>'Coursework','tests'=>'Tests'];
    if($role==='teacher')$nav['reports']='Analytics';
    $nav['inbox']='Practice inbox';
    if(!isset($nav[$page]) && !in_array($page,['roles','welcome'],true) && !($page==='attempt' && $role==='student' && isset($tests[$key],$s['active'][$id.'-'.$key])))bad(403,'Select an available dashboard page.');
}
require __DIR__.'/view.php';
