<?php
namespace AstroPHP\Internal\Generated;
final class C648 {
public static function f648($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 2 > $__astroPHP_N) __oob($t0);
$l4 = (ord($__astroPHP_M[$t0]) | (ord($__astroPHP_M[$t0 + 1]) << 8));
$t1 = (($l4 & 3584) === 0);
if ($t1) { break 1; }
C391::f391($l1, $l2, 57855, 0);
} while (false);
do {
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l11 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = (((($l11 & 0xFFFFFFFF)) & 255) !== 166);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l12 = unpack('P', $__astroPHP_M, $t4)[1];
C468::f468(($l3 + 8) & 0xFFFFFFFF, $l1, $l12, $l11);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = (((((((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t8) { break 1; }
$t9 = $l1 + 298; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((ord($__astroPHP_M[$t9])) & 1) === 0);
if ($t10) { break 1; }
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l11 = unpack('P', $__astroPHP_M, $t11)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t12 = $l1 + 292; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 548; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l1);
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l11 = unpack('P', $__astroPHP_M, $t15)[1];
$t16 = $l3 + 24; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 296; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 288; $t20 = $l11; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$l11 = __shru64($l12, 32);
$t21 = C249::f249($l6, $l5);
$l7 = $t21;
$t22 = (($l4 & 14) === 0);
if ($t22) { break 3; }
$t23 = $l1 + 552; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (ord($__astroPHP_M[$t23])) & 1;
if ($t24) { break 2; }
break 3;
} while (false);
C649::f649($l0, $l1);
break 3;
} while (false);
C413::f413($l1, $l2, 61425, 0);
} while (false);
$l4 = ($l11 & 0xFFFFFFFF);
$l8 = ($l12 & 0xFFFFFFFF);
$l2 = $l6;
do {
$t25 = ($l5 !== 11);
if ($t25) { break 1; }
$t26 = $l2; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = (($l6 + 3) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = (((int)(((((unpack('P', $__astroPHP_M, $t26)[1]) ^ 7166760226508402531) | ((unpack('P', $__astroPHP_M, $t27)[1]) ^ 8245937413259687027)) === 0))) === 0);
if ($t28) { break 1; }
$t29 = C650::f650($l8, $l4);
$l9 = $t29;
do {
$t30 = $l1 + 328; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 320; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l6 !== (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t33 = $l1 + 324; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (((unpack('V', $__astroPHP_M, $t33)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t35 = $l9; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 328; $t37 = ($l6 + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l10 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l10 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l6 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l9 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l9 >= 24);
if ($t41) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t42 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l9 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l6 + 16; $t45 = $l9; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l1 = $l9;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t46 = $l6;
if ($t46) { break 1; }
$t47 = C1786::f1786($l10, 4, 24);
$l1 = $t47;
} while (false);
$l1 = $l1;
$t48 = ($l1 === 0);
if ($t48) { break 2; }
$t49 = $l1 + 20; $t50 = 4294967295; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 16; $t52 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 12; $t54 = $l5; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 8; $t56 = $l2; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 4; $t58 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1; $t60 = $l8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 8; $t62 = 0; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$t63 = $l0 + 4; $t64 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0; $t66 = 65; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
