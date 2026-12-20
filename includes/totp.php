<?php
const B32='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
function b32enc($b){$bits='';foreach(str_split($b) as $c)$bits.=str_pad(decbin(ord($c)),8,'0',STR_PAD_LEFT);$o='';foreach(str_split($bits,5) as $ch)$o.=B32[bindec(str_pad($ch,5,'0'))];return $o;}
function b32dec($s){$bits='';foreach(str_split(strtoupper($s)) as $c)$bits.=str_pad(decbin(strpos(B32,$c)),5,'0',STR_PAD_LEFT);$o='';foreach(str_split($bits,8) as $b)if(strlen($b)==8)$o.=chr(bindec($b));return $o;}
function totp_secret(){return b32enc(random_bytes(10));}
function totp_code($sec,$t){$h=hash_hmac('sha1',pack('N2',0,intdiv($t,30)),b32dec($sec),true);$o=ord($h[19])&15;$n=(unpack('N',substr($h,$o,4))[1]&0x7fffffff)%1000000;return str_pad((string)$n,6,'0',STR_PAD_LEFT);}
function totp_verify($sec,$code){for($i=-1;$i<=1;$i++)if(hash_equals(totp_code($sec,time()+30*$i),trim($code)))return true;return false;}
