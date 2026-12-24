<?php
namespace AstroPHP\Internal\Generated;
final class C1058 {
public static function f1058($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l4 === 0);
if ($t2) { break 1; }
do {
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF;
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l4 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t6 = $l0 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l3; $t8 = ((unpack('V', $__astroPHP_M, $t6)[1]) + $l4) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
do {
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = unpack('V', $__astroPHP_M, $t11)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C1036::f1036($l0, $l5);
$l6 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t12 = $l6;
if ($t12) { continue 1; }
break;
}
} while (false);
do {
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 1; }
do {
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l4 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t18 = $l0 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 4; $t20 = ((unpack('V', $__astroPHP_M, $t18)[1]) + $l4) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
do {
$t21 = $l1 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l4 === 0);
if ($t22) { break 1; }
do {
$t23 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l5 === 0);
if ($t24) { break 1; }
do {
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t25)[1])) & 0xFFFFFFFF;
$t26 = $l0 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l5 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t28 = $l0 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l4; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l5) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
C1080::f1080($l0, $l4);
$t31 = $l4 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
do {
$t33 = $l0 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t33)[1])) & 0xFFFFFFFF;
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l5 < (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t36 = $l0 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l4 + 4; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l5) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
do {
$t39 = $l1 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l3 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l3 === 0);
if ($t40) { break 1; }
do {
$t41 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l4 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l4 === 0);
if ($t42) { break 1; }
do {
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t43)[1])) & 0xFFFFFFFF;
$t44 = $l0 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ($l4 < (unpack('V', $__astroPHP_M, $t44)[1]));
if ($t45) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t46 = $l0 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l3; $t48 = ((unpack('V', $__astroPHP_M, $t46)[1]) + $l4) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
C1615::f1615($l2, ($l3 + 8) & 0xFFFFFFFF);
do {
$t49 = $l2 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l4 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l4 === 0);
if ($t50) { break 1; }
$l4 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t51 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l5 = unpack('V', $__astroPHP_M, $t51)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C1036::f1036($l0, $l5);
$l6 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l6;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t52 = $l6;
if ($t52) { continue 1; }
break;
}
} while (false);
$t53 = $l3 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l4 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = ($l4 === 0);
if ($t54) { break 1; }
do {
$t55 = $l0 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t55)[1])) & 0xFFFFFFFF;
$t56 = $l0 + 12; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l4 < (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t58 = $l0 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l3 + 4; $t60 = ((unpack('V', $__astroPHP_M, $t58)[1]) + $l4) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
