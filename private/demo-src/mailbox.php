<?php
declare(strict_types=1);
function mailbox(array &$s,string $op):array {
    $id=$s['actor'];
    $s['security'][$id]??=[];
    $a=&$s['security'][$id];
    $s['mail'][$id]??=[];
    $m=&$s['mail'][$id];
    $now=time();
    if(in_array($op,['otp','reset_link'],true)){
        ensure($now>=($a['next']??0),'Wait 30 seconds between messages.');
        ensure(($a['sent']??0)<6 && ($s['limits']['sent']??0)<30,'Message limit reached.');
        $a['next']=$now+30;
        $a['sent']=1+($a['sent']??0);
        $s['limits']['sent']=1+($s['limits']['sent']??0);
        if($op==='otp'){
            ensure(($a['blocked']??0)<=$now,'Verification is locked for 15 minutes.');
            $m['otp']=(string)random_int(100000,999999);
            $a['expires']=$now+120;
            $a['attempts']=0;
        }else{
            $m['link']=bin2hex(random_bytes(24));
            $a['until']=$now+900;
            unset($a['grant']);
        }
        return ['inbox','A message arrived in this fictional account’s inbox.'];
    }
    if($op==='verify'){
        $code=field('code',12);
        ensure(isset($m['otp']) && $a['expires']>$now && $a['attempts']<3,'Code unavailable or expired.');
        if(!hash_equals($m['otp'],$code)){
            if(++$a['attempts']>=3){unset($m['otp']);$a['blocked']=$now+900;}
            return ['inbox','Incorrect code. '.(3-$a['attempts']).' attempts left.'];
        }
        unset($m['otp']);
        $a['verified']=true;
        return ['inbox','Code verified. This one-time code has been consumed.'];
    }
    if($op==='open_link'){
        ensure(isset($m['link']) && $a['until']>$now && hash_equals($m['link'],field('link',48)),'Reset link invalid or expired.');
        unset($m['link']);
        $a['grant']=bin2hex(random_bytes(16));
        return ['inbox','Choose a fictional practice password.'];
    }
    if($op==='set_password'){
        ensure(isset($a['grant']) && $a['until']>$now && hash_equals($a['grant'],field('grant',32)),'Reset form has expired.');
        $pw=field('practice',64);
        ensure(strlen($pw)>=10,'Use at least 10 characters.');
        $a['hash']=password_hash($pw,PASSWORD_DEFAULT);
        unset($a['grant']);
        return ['inbox','Practice password updated for this fictional account only.'];
    }
    if($op==='check_password'){
        ensure(isset($a['hash']) && password_verify(field('practice',64),$a['hash']),'Practice password did not match.');
        return ['inbox','Practice password matched.'];
    }
    throw new Rule('Unknown inbox action.');
}
