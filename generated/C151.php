<?php
namespace AstroPHP\Internal\Generated;
final class C151 {
public static function f151($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1 + 206; $t1 = 0; if ($t0 < 0 || $t0 + 2 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255);
$t2 = $l1 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t3 = $l1 + 56; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ((($l2 - $l3) & 0xFFFFFFFF) > 1);
if ($t4) { break 1; }
$t5 = C462::f462($l1);
$l4 = $t5;
break 3;
} while (false);
$t6 = $l3; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ($l3 + ((int)(((ord($__astroPHP_M[$t6])) === 32)))) & 0xFFFFFFFF;
$t7 = $l1 + 56; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l4 = ord($__astroPHP_M[$t9]);
$t10 = $l1 + 48; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 64; $t12 = ($l3 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l4 << (2 & 31)) & 0xFFFFFFFF) + 1098112; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = (__indirect(unpack('V', $__astroPHP_M, $t13)[1], 'I32->I32'))($l1);
$l3 = $t14;
$l4 = $l3;
$t15 = (($l3 & 255) === 2);
if ($t15) { continue 1; }
break;
}
} while (false);
$l3 = $l4;
$t16 = $l1 + 208; $t17 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l1 + 72; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l6 = ((unpack('P', $__astroPHP_M, $t18)[1]) & -256) | ($l3 & 255);
$t19 = $l1 + 72; $t20 = $l6; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 8; $t22 = $l6; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 56; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 48; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 64; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l7 = unpack('P', $__astroPHP_M, $t25)[1];
$l6 = (((((unpack('V', $__astroPHP_M, $t23)[1]) - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l7 & 4294967295);
$t26 = $l1 + 64; $t27 = $l6; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l0; $t29 = $l6; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
do {
$t30 = $l1 + 200; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 184; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l3 >= $l5);
if ($t32) { break 1; }
$l0 = ($l7 & 0xFFFFFFFF);
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l4 = ((($l5 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t33 = $l1 + 180; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t34 = $l3; $t35 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = (($l3 + 5) & 0xFFFFFFFF); $t37 = 0; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$l2 = ($l4 + 4294967280) & 0xFFFFFFFF;
$l4 = $l2;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t38 = $l2;
if ($t38) { continue 1; }
break;
}
$t39 = $l1 + 200; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
$t41 = $l1 + 72; $t42 = 0; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 64; $t44 = 0; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l1 + 204; $t46 = 0; if ($t45 < 0 || $t45 + 2 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
