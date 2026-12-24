<?php
namespace AstroPHP\Internal\Generated;
final class C478 {
public static function f478($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 132);
if ($t1) { break 1; }
$t2 = $l0 + 48; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 64; $t5 = (((unpack('V', $__astroPHP_M, $t2)[1]) ^ 4294967295) + (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = C380::f380($l0, 164, 165);
$l1 = $t6;
$t7 = $l0 + 208; $t8 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$t9 = $l0 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l6 = ((unpack('P', $__astroPHP_M, $t9)[1]) & -256) | ($l1 & 255);
$t10 = $l0 + 72; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 48; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 64; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l7 = unpack('P', $__astroPHP_M, $t14)[1];
$l8 = (((((unpack('V', $__astroPHP_M, $t12)[1]) - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l7 & 4294967295);
$t15 = $l0 + 64; $t16 = $l8; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
do {
$t17 = $l0 + 200; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l0 + 184; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l1 >= $l2);
if ($t19) { break 1; }
$l3 = ($l7 & 0xFFFFFFFF);
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$l4 = ((($l2 << (4 & 31)) & 0xFFFFFFFF) - $l1) & 0xFFFFFFFF;
$t20 = $l0 + 180; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = ((($l1 + (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t21 = $l1; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = (($l1 + 5) & 0xFFFFFFFF); $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$l5 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l4 = $l5;
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$t25 = $l5;
if ($t25) { continue 1; }
break;
}
$t26 = $l0 + 200; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$t28 = $l0 + 288; $t29 = $l8; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l0 + 72; $t31 = 0; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l0 + 64; $t33 = 0; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l0 + 204; $t35 = 0; if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255);
$t36 = $l0 + 296; $t37 = $l6; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
