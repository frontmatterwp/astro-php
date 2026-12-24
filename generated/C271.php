<?php
namespace AstroPHP\Internal\Generated;
final class C271 {
public static function f271($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = C1796::f1796($l0);
$l2 = $t0;
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l4 < 17);
if ($t3) { break 1; }
$l0 = $l3;
$l5 = (($l4 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 1376283091369227076;
$l8 = 2611923443488327891;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l9 = $l7;
$l1 = $l0;
do {
do {
$l0 = $l5;
$t4 = ($l0 >= 16);
if ($t4) { break 1; }
$l5 = $l1;
$l0 = $l0;
$l1 = 0;
break 2;
} while (false);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$l0 = ($l0 + 4294967280) & 0xFFFFFFFF;
$l1 = $l1;
} while (false);
$l6 = $l0;
$l0 = $l5;
do {
$l1 = $l1;
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$l0 = $l0;
$l5 = $l6;
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l7 = (unpack('P', $__astroPHP_M, $t6)[1]) ^ -6626703657320631856;
$t7 = $l1; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l8 = (unpack('P', $__astroPHP_M, $t7)[1]) ^ $l8;
$l7 = (__rotl64((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))), 32)) ^ (__mul64((__shru64($l7, 32)), ($l8 & 4294967295)));
$l8 = $l9;
continue 2;
} while (false);
break;
}
$l1 = ($l3 + $l4) & 0xFFFFFFFF;
$t8 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l7 = (unpack('P', $__astroPHP_M, $t8)[1]) ^ $l9;
$t9 = (($l1 + 4294967280) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l8 = (unpack('P', $__astroPHP_M, $t9)[1]) ^ $l8;
break 2;
} while (false);
do {
$t10 = ($l4 > 7);
if ($t10) { break 1; }
do {
do {
$t11 = ($l4 > 3);
if ($t11) { break 1; }
$t12 = $l4;
if ($t12) { break 2; }
$l7 = 1376283091369227076;
$l8 = 2611923443488327891;
break 4;
} while (false);
$t13 = (((($l3 + $l4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = (unpack('V', $__astroPHP_M, $t13)[1]) ^ 1376283091369227076;
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l8 = (unpack('V', $__astroPHP_M, $t14)[1]) ^ 2611923443488327891;
break 3;
} while (false);
$t15 = (((($l3 + $l4) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (($l3 + ($l4 >> (1 & 31))) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l7 = (((ord($__astroPHP_M[$t15])) << (8 & 63)) | (ord($__astroPHP_M[$t16]))) ^ 1376283091369227076;
$t17 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l8 = (ord($__astroPHP_M[$t17])) ^ 2611923443488327891;
break 2;
} while (false);
$t18 = (((($l3 + $l4) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l7 = (unpack('P', $__astroPHP_M, $t18)[1]) ^ 1376283091369227076;
$t19 = $l3; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l8 = (unpack('P', $__astroPHP_M, $t19)[1]) ^ 2611923443488327891;
} while (false);
$l8 = $l8;
$l7 = $l7;
$l7 = ((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))) ^ $l4) ^ (__rotl64((__mul64((__shru64($l8, 32)), ($l7 & 4294967295))), 32));
$l1 = ((__mul32((((__mul32((($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l7, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF;
return ((__rotl32($l1, 15)) ^ $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
