<?php
final class RateLimiter {
 private const WINDOW=900;
 // Hold the per-IP file lock across the authentication attempt, including reset.
 public static function attempt(callable $verify): array {
  $dir=__DIR__.'/../../storage/ratelimit';
  if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Rate limit storage unavailable');
  $file=$dir.'/'.hash('sha256',$_SERVER['REMOTE_ADDR']??'local').'.json';
  $fp=fopen($file,'c+'); if(!$fp)throw new RuntimeException('Rate limit storage unavailable');
  try {
   if(!flock($fp,LOCK_EX))throw new RuntimeException('Rate limit lock unavailable');
   $now=time(); $raw=stream_get_contents($fp); $state=$raw===''?[]:json_decode($raw,true,512,JSON_THROW_ON_ERROR);
   $attempts=array_values(array_filter($state['attempts']??[],fn($t)=>is_int($t)&&$t>$now-self::WINDOW));
   $until=(int)($state['locked_until']??0);
   if($until>$now)return [null,(int)ceil(($until-$now)/60)];
   $user=$verify(); $until=0;
   if($user){$attempts=[];}else{$attempts[]=$now;if(count($attempts)>=5)$until=$now+self::WINDOW;}
   rewind($fp);ftruncate($fp,0);fwrite($fp,json_encode(['attempts'=>$attempts,'locked_until'=>$until]));fflush($fp);
   return [$user,$until?15:0];
  }finally{flock($fp,LOCK_UN);fclose($fp);}
 }
}
