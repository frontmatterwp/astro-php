<?php
namespace AstroPHP\Internal\Generated;
final class C1049 {
public static function f1049($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
do {
do {
do {
do {
do {
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } elseif ($t10 === 3) { break 4; } else { break 1; }
} while (false);
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l3 === 0);
if ($t12) { break 1; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l3 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l3) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l3 === 0);
if ($t20) { break 4; }
do {
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l3 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t24 = $l0 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 4; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l3) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 4;
} while (false);
C1084::f1084($l0, $l2);
break 3;
} while (false);
do {
$t27 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l3 === 0);
if ($t28) { break 1; }
do {
$t29 = $l0 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t29)[1])) & 0xFFFFFFFF;
$t30 = $l0 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l3 < (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t32 = $l0 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2; $t34 = ((unpack('V', $__astroPHP_M, $t32)[1]) + $l3) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
C1083::f1083($l0, $l2);
$t35 = $l2 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l3 === 0);
if ($t36) { break 2; }
do {
$t37 = $l0 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t37)[1])) & 0xFFFFFFFF;
$t38 = $l0 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l3 < (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t40 = $l0 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l2 + 4; $t42 = ((unpack('V', $__astroPHP_M, $t40)[1]) + $l3) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
do {
$t43 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l3 === 0);
if ($t44) { break 1; }
do {
$t45 = $l0 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t45)[1])) & 0xFFFFFFFF;
$t46 = $l0 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l3 < (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t48 = $l0 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l2; $t50 = ((unpack('V', $__astroPHP_M, $t48)[1]) + $l3) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
C1094::f1094($l0, $l2);
$t51 = $l2 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l3 === 0);
if ($t52) { break 1; }
do {
$t53 = $l0 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t53)[1])) & 0xFFFFFFFF;
$t54 = $l0 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l3 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t56 = $l0 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l2 + 4; $t58 = ((unpack('V', $__astroPHP_M, $t56)[1]) + $l3) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
do {
$t59 = $l1 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l2 === 0);
if ($t60) { break 1; }
do {
$t61 = $l0 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t61)[1])) & 0xFFFFFFFF;
$t62 = $l0 + 12; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ($l2 < (unpack('V', $__astroPHP_M, $t62)[1]));
if ($t63) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t64 = $l0 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 4; $t66 = ((unpack('V', $__astroPHP_M, $t64)[1]) + $l2) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
