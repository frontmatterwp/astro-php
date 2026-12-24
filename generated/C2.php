<?php
namespace AstroPHP\Internal\Generated;
final class C2 {
public static function f2($l0, $l1) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 !== $l6);
if ($t4) { break 1; }
$l6 = $l3;
break 2;
} while (false);
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$l9 = $l5;
$l5 = (($l6 - $l5) & 0xFFFFFFFF) >> (2 & 31);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l0 = ((unpack('V', $__astroPHP_M, $t7)[1]) + (__mul32($l3, 40))) & 0xFFFFFFFF;
$l1 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l1;
$l0 = $l0;
$l11 = $l5;
$l12 = $l9;
$t8 = $l12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l9 + 84; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l13 = ord($__astroPHP_M[$t9]);
$l5 = 4294967295;
do {
$t10 = $l9 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 4294967294);
if ($t11) { break 1; }
$t12 = $l9 + 28; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l9 + 32; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l5, 0, 1, 1);
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) === 1);
if ($t16) { break 4; }
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
do {
do {
$t18 = $l5;
if ($t18) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
$t19 = ($l5 === 0);
if ($t19) { break 1; }
__copy($__astroPHP_M, $l3, $l1, $l5);
} while (false);
$l1 = $l5;
} while (false);
$l3 = $l3;
$l5 = $l6;
} while (false);
$l5 = $l5;
$l14 = $l3;
$l15 = $l1;
do {
do {
$t20 = $l9 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 4294967295);
if ($t21) { break 1; }
$t22 = $l2 + 28; $t23 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 24; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l9 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 16; $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l9 + 20; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l2 + 20; $t31 = ($l1 + (__mul32((unpack('V', $__astroPHP_M, $t29)[1]), 24))) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C69::f69(($l2 + 4) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = $l2 + 4; $t33 = 4294967295; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l16 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l17 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l9 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l18 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l9 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l9 = unpack('V', $__astroPHP_M, $t38)[1];
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l9, 0, 1, 1);
$t39 = $l2 + 20; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ((unpack('V', $__astroPHP_M, $t40)[1]) === 1);
if ($t41) { break 4; }
$l13 = 259 >> ((($l13 << (3 & 31)) & 0xFFFFFFFF) & 31);
$t42 = $l2 + 24; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l3 = unpack('V', $__astroPHP_M, $t42)[1];
do {
do {
$t43 = $l9;
if ($t43) { break 1; }
$l9 = 0;
break 2;
} while (false);
do {
$t44 = ($l9 === 0);
if ($t44) { break 1; }
__copy($__astroPHP_M, $l3, $l18, $l9);
} while (false);
$l9 = $l9;
} while (false);
$t45 = $l0; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = (($l0 + 36) & 0xFFFFFFFF); $t48 = $l13; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = (($l0 + 8) & 0xFFFFFFFF); $t50 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = (($l0 + 4) & 0xFFFFFFFF); $t52 = $l3; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l9 = (int)(($l1 === 4294967295));
$t53 = (($l0 + 32) & 0xFFFFFFFF); $t54 = ($l9) ? 0 : $l16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = (($l0 + 28) & 0xFFFFFFFF); $t56 = ($l9) ? 4 : $l17; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = (($l0 + 24) & 0xFFFFFFFF); $t58 = ($l9) ? 0 : $l1; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l9 = (int)(($l5 === 4294967295));
$t59 = (($l0 + 20) & 0xFFFFFFFF); $t60 = ($l9) ? 0 : $l15; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = (($l0 + 16) & 0xFFFFFFFF); $t62 = ($l9) ? 1 : $l14; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = (($l0 + 12) & 0xFFFFFFFF); $t64 = ($l9) ? 0 : $l5; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l9 = ($l12 + 4) & 0xFFFFFFFF;
$l3 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l5 = $l3;
$l0 = ($l0 + 40) & 0xFFFFFFFF;
$l6 = ($l10 + 1) & 0xFFFFFFFF;
$l1 = $l6;
$l6 = $l6;
$t65 = $l3;
if ($t65) { continue 1; }
break;
}
} while (false);
$t66 = $l4; $t67 = $l6; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t68 = $l2 + 24; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
C1851::f1851($l6, unpack('V', $__astroPHP_M, $t68)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t69 = $l2 + 24; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
C1851::f1851($l6, unpack('V', $__astroPHP_M, $t69)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
