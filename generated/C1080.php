<?php
namespace AstroPHP\Internal\Generated;
final class C1080 {
public static function f1080($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 255);
if ($t1) { break 1; }
do {
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l3 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = $l0 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 8; $t9 = ((unpack('V', $__astroPHP_M, $t7)[1]) + $l3) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
C1081::f1081($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
do {
$t12 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l4 === 0);
if ($t13) { break 1; }
do {
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l4 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t17 = $l0 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l3; $t19 = ((unpack('V', $__astroPHP_M, $t17)[1]) + $l4) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l3 + 8) & 0xFFFFFFFF);
$t20 = $l3 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l4 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l4 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l3 + 4; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l4) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$t28 = $l1 + 12; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l3 === 0);
if ($t29) { break 1; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l3 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t33 = $l0 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 12; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + $l3) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
do {
$t36 = $l1 + 32; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l1 === 0);
if ($t38) { break 1; }
do {
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l1 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l5; $t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l1) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
do {
$t45 = $l2 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l1 === 0);
if ($t46) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t47 = $l2 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l3 = unpack('V', $__astroPHP_M, $t47)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1036::f1036($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t48 = $l4;
if ($t48) { continue 1; }
break;
}
} while (false);
do {
$t49 = $l5 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l1 === 0);
if ($t50) { break 1; }
do {
$t51 = $l0 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t51)[1])) & 0xFFFFFFFF;
$t52 = $l0 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l1 < (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C1028::f1028($l0, ($l5 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t54 = $l0 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l5 + 4; $t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) + $l1) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
