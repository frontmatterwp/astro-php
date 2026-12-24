<?php
namespace AstroPHP\Internal\Generated;
final class C1825 {
public static function f1825($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
$t1 = ($l1 < 256);
if ($t1) { break 1; }
$t2 = $l0 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
do {
$t3 = ($l2 !== $l0);
if ($t3) { break 1; }
$t4 = $l0 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = (($l0 + (($l2) ? 20 : 16)) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1;
if ($t6) { break 2; }
$l2 = 0;
break 3;
} while (false);
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 12; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 8; $t11 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$l4 = ($l2) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4;
$l2 = $l1;
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$l4 = ($l1) ? (($l2 + 20) & 0xFFFFFFFF) : (($l2 + 16) & 0xFFFFFFFF);
$t13 = (($l2 + (($l1) ? 20 : 16)) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1;
if ($t14) { continue 1; }
break;
}
$t15 = $l5; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = ($l3 === 0);
if ($t17) { break 3; }
do {
do {
$t18 = $l0 + 28; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = ((((unpack('V', $__astroPHP_M, $t18)[1]) << (2 & 31)) & 0xFFFFFFFF) + 1173288) & 0xFFFFFFFF;
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l0 === (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === $l0);
if ($t22) { break 2; }
$t23 = $l3 + 20; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2;
if ($t25) { break 4; }
break 5;
} while (false);
$t26 = $l1; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = ($l2 === 0);
if ($t28) { break 5; }
break 3;
} while (false);
$t29 = $l3 + 16; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2;
if ($t31) { break 2; }
break 3;
} while (false);
do {
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l4 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l2 === $l4);
if ($t33) { break 1; }
$t34 = $l4 + 12; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 8; $t37 = $l4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
return;
} while (false);
$t38 = 0 + 1173696; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = 0 + 1173696; $t40 = (unpack('V', $__astroPHP_M, $t38)[1]) & (__rotl32(4294967294, ($l1 >> (3 & 31)))); if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
return;
} while (false);
$t41 = $l2 + 24; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
do {
$t43 = $l0 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l1 === 0);
if ($t44) { break 1; }
$t45 = $l2 + 16; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 24; $t48 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} while (false);
$t49 = $l0 + 20; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l1 === 0);
if ($t50) { break 1; }
$t51 = $l2 + 20; $t52 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 24; $t54 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
return;
} while (false);
return;
} while (false);
$t55 = 0 + 1173700; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l0 + 28; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = 0 + 1173700; $t58 = (unpack('V', $__astroPHP_M, $t55)[1]) & (__rotl32(4294967294, (unpack('V', $__astroPHP_M, $t56)[1]))); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
