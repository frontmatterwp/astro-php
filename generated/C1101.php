<?php
namespace AstroPHP\Internal\Generated;
final class C1101 {
public static function f1101($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 !== 16);
if ($t1) { break 1; }
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l2 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
do {
do {
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l2 = ord($__astroPHP_M[$t11]);
$t12 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t12) { break 1; }
C1065::f1065($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = (($l2 & 62) !== 8);
if ($t13) { break 4; }
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
do {
$t15 = (($l2 & 255) !== 8);
if ($t15) { break 1; }
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
do {
$t18 = $l0 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l2 < (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t21 = $l0 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l3; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + $l2) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
C1100::f1100($l0, $l3);
$t24 = $l3 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l2 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l2 === 0);
if ($t25) { break 2; }
do {
$t26 = $l0 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF;
$t27 = $l0 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l2 < (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t29 = $l0 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l3 + 4; $t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) + $l2) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
break 2;
} while (false);
C1102::f1102($l0, $l3);
} while (false);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l2 === 0);
if ($t33) { break 2; }
do {
$t34 = $l0 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t34)[1])) & 0xFFFFFFFF;
$t35 = $l0 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l2 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t37 = $l0 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 4; $t39 = ((unpack('V', $__astroPHP_M, $t37)[1]) + $l2) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
return;
} while (false);
do {
$t40 = ((($l2 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t40) { break 1; }
C1065::f1065($l0, $l1);
return;
} while (false);
$t41 = (($l2 & 62) !== 8);
if ($t41) { break 3; }
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
do {
$t43 = ($l2 !== 8);
if ($t43) { break 1; }
do {
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l2 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = ($l2 === 0);
if ($t45) { break 1; }
do {
$t46 = $l0 + 8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t46)[1])) & 0xFFFFFFFF;
$t47 = $l0 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = ($l2 < (unpack('V', $__astroPHP_M, $t47)[1]));
if ($t48) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t49 = $l0 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l1; $t51 = ((unpack('V', $__astroPHP_M, $t49)[1]) + $l2) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
C1100::f1100($l0, $l1);
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l2 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l2 === 0);
if ($t53) { break 2; }
do {
$t54 = $l0 + 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t54)[1])) & 0xFFFFFFFF;
$t55 = $l0 + 12; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ($l2 < (unpack('V', $__astroPHP_M, $t55)[1]));
if ($t56) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t57 = $l0 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 4; $t59 = ((unpack('V', $__astroPHP_M, $t57)[1]) + $l2) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
return;
} while (false);
C1102::f1102($l0, $l1);
} while (false);
return;
} while (false);
C1902::f1902(1110828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1110828);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
