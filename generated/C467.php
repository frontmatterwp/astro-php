<?php
namespace AstroPHP\Internal\Generated;
final class C467 {
public static function f467($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 208; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l1 + 72; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l3 = ((unpack('P', $__astroPHP_M, $t2)[1]) & -256) | ($l2 & 255);
$t3 = $l1 + 72; $t4 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l0 + 8; $t6 = $l3; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 48; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 64; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l4 = unpack('P', $__astroPHP_M, $t9)[1];
$l3 = (((((unpack('V', $__astroPHP_M, $t7)[1]) - (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l4 & 4294967295);
$t10 = $l1 + 64; $t11 = $l3; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0; $t13 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$t14 = $l1 + 200; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 184; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l2 >= $l5);
if ($t16) { break 1; }
$l6 = ($l4 & 0xFFFFFFFF);
$l2 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l0 = ((($l5 << (4 & 31)) & 0xFFFFFFFF) - $l2) & 0xFFFFFFFF;
$t17 = $l1 + 180; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = ((($l2 + (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t18 = $l2; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = (($l2 + 5) & 0xFFFFFFFF); $t21 = 0; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$l7 = ($l0 + 4294967280) & 0xFFFFFFFF;
$l0 = $l7;
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$t22 = $l7;
if ($t22) { continue 1; }
break;
}
$t23 = $l1 + 200; $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$t25 = $l1 + 72; $t26 = 0; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 64; $t28 = 0; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l1 + 204; $t30 = 0; if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
