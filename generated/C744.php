<?php
namespace AstroPHP\Internal\Generated;
final class C744 {
public static function f744($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l10 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l11 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l11; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l10; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$t14 = (((($l11 & 0xFFFFFFFF)) & 255) !== 134);
if ($t14) { break 1; }
$t15 = $l1 + 548; $t16 = __shru64($l10, 32); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 16; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l10 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 24; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 296; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l1 + 288; $t22 = $l10; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$l4 = 0;
$l5 = 255;
break 2;
} while (false);
$l4 = 0;
$l5 = 255;
do {
do {
$t23 = $l1 + 296; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l10 = unpack('P', $__astroPHP_M, $t23)[1];
$l6 = (($l10 & 0xFFFFFFFF)) & 255;
$t24 = ($l6 + 4294967164) & 0xFFFFFFFF;
if ($t24 === 0) { break 3; } elseif ($t24 === 1) { break 2; } elseif ($t24 === 2) { break 3; } else { break 1; }
} while (false);
$t25 = $l6;
if ($t25) { break 1; }
$l4 = 0;
$l5 = 255;
break 2;
} while (false);
$l4 = 0;
$l5 = 255;
$t26 = (($l10 & 256) !== 0);
if ($t26) { break 1; }
$t27 = $l1 + 553; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l4 = ord($__astroPHP_M[$t27]);
$t28 = $l1 + 553; $t29 = $l4 | 1; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
C451::f451(($l2 + 8) & 0xFFFFFFFF, $l1);
$t30 = $l2 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 8; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l6 = ord($__astroPHP_M[$t31]);
$t32 = $l1 + 553; $t33 = $l4; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
C480::f480($l1);
$l4 = $l5;
$l5 = $l6;
} while (false);
$l5 = $l5;
$l6 = $l4;
do {
$t34 = $l1 + 553; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (ord($__astroPHP_M[$t34])) & 8;
if ($t35) { break 1; }
C1745::f1745($l2, $l3, 6);
$t36 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l2 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = C745::f745(unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1]);
$l7 = $t38;
do {
$t39 = $l1 + 328; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l1 + 320; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l4 !== (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t42 = $l1 + 324; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = (((unpack('V', $__astroPHP_M, $t42)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t44 = $l7; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 328; $t46 = ($l4 + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
$t47 = $l1 + 548; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
do {
do {
$t48 = $l1 + 544; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l8 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l4 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l4 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l9 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l9 >= 20);
if ($t51) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t52 = $l4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l9 < (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
$t54 = $l4 + 16; $t55 = $l9; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l1 = $l9;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t56 = $l4;
if ($t56) { break 1; }
$t57 = C1786::f1786($l8, 4, 20);
$l1 = $t57;
} while (false);
do {
$l1 = $l1;
$t58 = $l1;
if ($t58) { break 1; }
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t59 = $l1 + 16; $t60 = 4294967295; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1 + 12; $t62 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 8; $t64 = $l5; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l1 + 4; $t66 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1; $t68 = $l3; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = $l1; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0; $t72 = 12; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
