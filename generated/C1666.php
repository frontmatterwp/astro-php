<?php
namespace AstroPHP\Internal\Generated;
final class C1666 {
public static function f1666($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
do {
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l9 = unpack('P', $__astroPHP_M, $t2)[1];
$l10 = $l9;
do {
$t3 = ($l9 !== 0);
if ($t3) { break 1; }
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l3 + 4294967232) & 0xFFFFFFFF;
$l3 = $l6;
$l7 = $l5;
$l8 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = $l8;
$t6 = $l7; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l10 = (unpack('P', $__astroPHP_M, $t6)[1]) & -9187201950435737472;
$t7 = ($l10 === -9187201950435737472);
if ($t7) { continue 1; }
break;
}
$t8 = $l1 + 16; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 8; $t11 = $l8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l10 = $l10 ^ -9187201950435737472;
$t12 = $l1; $t13 = $l10; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l10 = $l10;
} while (false);
$t14 = $l1 + 24; $t15 = ($l4 + 4294967295) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l10 = $l10;
$t16 = $l1; $t17 = (__add64($l10, -1)) & $l10; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = ((((unpack('V', $__astroPHP_M, $t18)[1]) - ((((__ctz64($l10)) & 0xFFFFFFFF)) & 120)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
} while (false);
do {
do {
$l3 = $l3;
$t19 = $l3;
if ($t19) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t20 = $l3 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
} while (false);
$l5 = $l5;
do {
do {
$l7 = $l3;
$t22 = ($l7 === 0);
if ($t22) { break 1; }
$t23 = $l1 + 24; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l8 = unpack('V', $__astroPHP_M, $t23)[1];
$l3 = ($l8 + 1) & 0xFFFFFFFF;
$l3 = ($l3) ? $l3 : 4294967295;
C114::f114(($l2 + 4) & 0xFFFFFFFF, (($l3 > 4)) ? $l3 : 4, 0, 4, 8);
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
do {
$t25 = $l2 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ((unpack('V', $__astroPHP_M, $t25)[1]) === 1);
if ($t26) { break 1; }
$t27 = $l2 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l3 + 4; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 12; $t33 = 1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 8; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 4; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l3 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l1; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l10 = unpack('P', $__astroPHP_M, $t40)[1];
$l6 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l7 = $l5;
$l1 = $l3;
do {
do {
$l8 = $l6;
$t41 = $l8;
if ($t41) { break 1; }
$l3 = $l1;
$l5 = $l7;
$l10 = $l10;
$l7 = 0;
$l6 = 0;
break 2;
} while (false);
$l3 = $l1;
$l5 = $l7;
$l1 = $l1;
$l7 = $l7;
$l9 = $l10;
do {
$t42 = ($l10 !== 0);
if ($t42) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l3 + 4294967232) & 0xFFFFFFFF;
$l3 = $l1;
$l7 = $l5;
$l6 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = $l6;
$t43 = $l7; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l10 = (unpack('P', $__astroPHP_M, $t43)[1]) & -9187201950435737472;
$t44 = ($l10 === -9187201950435737472);
if ($t44) { continue 1; }
break;
}
$l1 = $l1;
$l7 = $l6;
$l9 = $l10 ^ -9187201950435737472;
} while (false);
$l1 = $l1;
$l3 = $l1;
$l5 = $l7;
$l9 = $l9;
$l10 = (__add64($l9, -1)) & $l9;
$l7 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l6 = ((($l1 - ((((__ctz64($l9)) & 0xFFFFFFFF)) & 120)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
} while (false);
$l1 = $l7;
$l10 = $l10;
$l8 = $l5;
$l4 = $l3;
$l5 = 0;
do {
$l7 = $l6;
$t45 = ($l7 === 0);
if ($t45) { break 1; }
$t46 = $l7 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l3 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
} while (false);
$l7 = $l3;
do {
$l5 = $l5;
$t48 = ($l5 === 0);
if ($t48) { break 1; }
do {
$t49 = $l2 + 12; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l3 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l2 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l3 !== (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
$l6 = ($l1 + 1) & 0xFFFFFFFF;
C1776::f1776(($l2 + 4) & 0xFFFFFFFF, $l3, ($l6) ? $l6 : 4294967295, 4, 8);
} while (false);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l6 = ((unpack('V', $__astroPHP_M, $t52)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t53 = $l6 + 4; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l6; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 12; $t58 = ($l3 + 1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l3 = $l4;
$l5 = $l8;
$l10 = $l10;
$l6 = $l1;
continue 2;
} while (false);
break;
}
$t59 = $l2 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 8; $t61 = unpack('V', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 4; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
break 3;
} while (false);
$t65 = $l2 + 12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
C1851::f1851($l6, unpack('V', $__astroPHP_M, $t65)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l0 + 8; $t67 = 0; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = 17179869184; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
