<?php
namespace AstroPHP\Internal\Generated;
final class C833 {
public static function f833($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l0 + 80) & 0xFFFFFFFF;
do {
$t0 = $l0 + 136; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 2);
if ($t1) { break 1; }
$t2 = C967::f967();
$t3 = $l2 + 95; $t4 = $t2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
C260::f260(($l2 + 16) & 0xFFFFFFFF, ($l2 + 95) & 0xFFFFFFFF, 1079676, 2);
__copy($__astroPHP_M, $l3, ($l2 + 16) & 0xFFFFFFFF, 72);
} while (false);
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 16; $t7 = 1; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
do {
do {
$l4 = ($l4 - $l1) & 0xFFFFFFFF;
$t8 = $l0 + 144; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l4 < $l5);
if ($t9) { break 1; }
$t10 = $l0 + 140; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 128; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
(__indirect(unpack('V', $__astroPHP_M, $t11)[1], 'I32,I32,I32,I32,I32,I32,I32->'))(($l2 + 8) & 0xFFFFFFFF, $l3, ($l2 + 16) & 0xFFFFFFFF, $l1, $l4, unpack('V', $__astroPHP_M, $t10)[1], $l5);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) !== 1);
if ($t13) { break 1; }
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = ((($l1 + (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
$t15 = $l0 + 56; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 52; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l0 + 64; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l0 + 48; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 24; $t21 = 1108101562368; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l2 + 20; $t23 = ($l3 - $l1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 16; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C304::f304(($l0 + 176) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, $l1, ($l4 - $l1) & 0xFFFFFFFF);
$l0 = 2;
break 2;
} while (false);
$t26 = $l0 + 52; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l0 + 56; $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 64; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 48; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = C832::f832(unpack('V', $__astroPHP_M, $t29)[1], ($l1 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF);
$l3 = $t31;
do {
$t32 = $l0 + 160; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l0 + 152; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l1 !== (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t35 = $l0 + 156; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = (((unpack('V', $__astroPHP_M, $t35)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 160; $t39 = ($l1 + 1) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
