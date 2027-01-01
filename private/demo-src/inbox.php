<?php $m=$s['mail'][$id]??[];$acc=$s['security'][$id]??[];?>
<h2>Practice inbox</h2><strong class="pill">Simulation only</strong>
<p>Messages for demo<?=$id?>@example.org stay in this browser session. No real email is sent. Never enter a real password.</p>
<div class="grid"><section class="card"><h3>One-time code</h3><p>Valid for two minutes. Three incorrect attempts trigger a 15-minute lock.</p>
<?=go('otp','Send code')?>
<?php if(isset($m['otp']) && $acc['expires']>time()):?>
<p class="notice">Your code · <b><?=h($m['otp'])?></b></p>
<?=form('verify').input('code','Enter the code',6)?><button>Verify</button></form>
<?php elseif(!empty($acc['verified'])):?><p>Verification completed.</p><?php endif ?></section>
<section class="card"><h3>Password reset</h3><p>Try a single-use reset link for this fictional account. The link expires after 15 minutes.</p>
<?=go('reset_link','Send reset link')?>
<?php if(isset($m['link']) && $acc['until']>time()):?><div class="notice"><?=go('open_link','Open reset link →',['link'=>$m['link']],'')?></div>
<?php elseif(isset($acc['grant'])&&$acc['until']>time()):?>
<?=form('set_password',['grant'=>$acc['grant']]).input('practice','New practice password',64,'10 or more characters','password')?><button>Change practice password</button></form>
<?php elseif(isset($acc['hash'])):?><?=form('check_password').input('practice','Test your practice password',64,'','password')?><button>Check password</button></form><?php endif ?></section></div>
<p>Wait 30 seconds between messages. Up to six messages per account.</p>
