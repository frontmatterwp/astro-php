<?php
namespace AstroPHP\Internal\Generated;
final class C905 {
public static function f905($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l2 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l1 = $l0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
do {
$l1 = $l1;
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
do {
do {
do {
do {
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) !== 1);
if ($t6) { break 1; }
$t7 = $l0 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) !== 2);
if ($t8) { break 5; }
$t9 = $l0 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (unpack('V', $__astroPHP_M, $t9)[1]); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$t11 = (((ord($__astroPHP_M[$t10]) | (ord($__astroPHP_M[$t10 + 1]) << 8))) !== 29545);
if ($t11) { break 5; }
$t12 = $l0 + 40; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 3);
if ($t13) { break 2; }
break 5;
} while (false);
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== 6);
if ($t15) { break 4; }
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l0 = unpack('V', $__astroPHP_M, $t17)[1];
$l0 = ((($l0 ^ (__rotl32($l0, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l0, 32 - (8 & 31)));
$l3 = $l0;
$l5 = 1769159282;
$t18 = ($l0 !== 1769159282);
if ($t18) { break 2; }
$t19 = (($l4 + 4) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 2 > $__astroPHP_N) __oob($t19);
$l0 = (ord($__astroPHP_M[$t19]) | (ord($__astroPHP_M[$t19 + 1]) << 8));
$l4 = ((($l0 << (8 & 31)) & 0xFFFFFFFF) | ($l0 >> (8 & 31))) & 65535;
$l3 = $l4;
$l5 = 24951;
$l0 = 0;
$t20 = ($l4 !== 24951);
if ($t20) { break 2; }
break 3;
} while (false);
do {
$t21 = $l0 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l3; if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$l0 = (ord($__astroPHP_M[$t22]) | (ord($__astroPHP_M[$t22 + 1]) << 8));
$l0 = ((($l0 << (8 & 31)) & 0xFFFFFFFF) | ($l0 >> (8 & 31))) & 65535;
$t23 = ($l0 === 29281);
if ($t23) { break 1; }
$l0 = (($l0 < 29281)) ? 4294967295 : 1;
break 3;
} while (false);
$t24 = (($l3 + 2) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l0 = ((ord($__astroPHP_M[$t24])) + 4294967177) & 0xFFFFFFFF;
break 2;
} while (false);
$l0 = (($l3 < $l5)) ? 4294967295 : 1;
} while (false);
$t25 = $l0;
if ($t25) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l0 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l0;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t26 = $l0;
if ($t26) { continue 1; }
break;
}
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
