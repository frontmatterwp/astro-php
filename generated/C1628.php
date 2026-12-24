<?php
namespace AstroPHP\Internal\Generated;
final class C1628 {
public static function f1628($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = C1796::f1796($l0);
$l3 = $t0;
do {
do {
$t1 = ($l2 < 17);
if ($t1) { break 1; }
$l4 = $l1;
$l5 = (($l2 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 1376283091369227076;
$l8 = 2611923443488327891;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l9 = $l7;
$l0 = $l4;
do {
do {
$l4 = $l5;
$t2 = ($l4 >= 16);
if ($t2) { break 1; }
$l5 = $l0;
$l4 = $l4;
$l0 = 0;
break 2;
} while (false);
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l0 = $l0;
} while (false);
$l6 = $l4;
$l4 = $l5;
do {
$l0 = $l0;
$t3 = ($l0 === 0);
if ($t3) { break 1; }
$l4 = $l4;
$l5 = $l6;
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l7 = (unpack('P', $__astroPHP_M, $t4)[1]) ^ -6626703657320631856;
$t5 = $l0; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l8 = (unpack('P', $__astroPHP_M, $t5)[1]) ^ $l8;
$l7 = (__rotl64((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))), 32)) ^ (__mul64((__shru64($l7, 32)), ($l8 & 4294967295)));
$l8 = $l9;
continue 2;
} while (false);
break;
}
$l0 = ($l1 + $l2) & 0xFFFFFFFF;
$t6 = (($l0 + 4294967288) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l7 = (unpack('P', $__astroPHP_M, $t6)[1]) ^ $l9;
$t7 = (($l0 + 4294967280) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l8 = (unpack('P', $__astroPHP_M, $t7)[1]) ^ $l8;
break 2;
} while (false);
do {
$t8 = ($l2 > 7);
if ($t8) { break 1; }
do {
do {
$t9 = ($l2 > 3);
if ($t9) { break 1; }
$t10 = $l2;
if ($t10) { break 2; }
$l7 = 1376283091369227076;
$l8 = 2611923443488327891;
break 4;
} while (false);
$t11 = (((($l1 + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = (unpack('V', $__astroPHP_M, $t11)[1]) ^ 1376283091369227076;
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l8 = (unpack('V', $__astroPHP_M, $t12)[1]) ^ 2611923443488327891;
break 3;
} while (false);
$t13 = (((($l1 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = (($l1 + ($l2 >> (1 & 31))) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l7 = (((ord($__astroPHP_M[$t13])) << (8 & 63)) | (ord($__astroPHP_M[$t14]))) ^ 1376283091369227076;
$t15 = $l1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l8 = (ord($__astroPHP_M[$t15])) ^ 2611923443488327891;
break 2;
} while (false);
$t16 = (((($l1 + $l2) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l7 = (unpack('P', $__astroPHP_M, $t16)[1]) ^ 1376283091369227076;
$t17 = $l1; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l8 = (unpack('P', $__astroPHP_M, $t17)[1]) ^ 2611923443488327891;
} while (false);
$l8 = $l8;
$l7 = $l7;
$l7 = ((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))) ^ $l2) ^ (__rotl64((__mul64((__shru64($l8, 32)), ($l7 & 4294967295))), 32));
$l0 = ((__mul32((((__mul32((($l3 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l7, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF;
return ((__rotl32($l0, 15)) ^ $l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
