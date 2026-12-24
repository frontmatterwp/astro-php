<?php
namespace AstroPHP\Internal\Generated;
final class C148 {
public static function f148($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (($l2 & 255) === (ord($__astroPHP_M[$t1])));
if ($t2) { break 1; }
C149::f149($l1, $l2);
} while (false);
do {
$t3 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t3) { break 1; }
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l10 = unpack('P', $__astroPHP_M, $t6)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t7 = $l1 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 48; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l10 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l4 + 56; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l10; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4 + 40; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 32; $t19 = 4; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 44; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l10 = unpack('P', $__astroPHP_M, $t23)[1];
$l5 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l2 = ($l10 & 0xFFFFFFFF);
do {
do {
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
$l7 = $l6 & 255;
$l8 = (int)((($l3 & 255) === $l7));
$t25 = $l8;
if ($t25) { break 1; }
$t26 = ($l7 < 2);
if ($t26) { break 1; }
$l2 = $l2;
$l7 = $l5;
$l5 = $l6;
$l6 = $l8;
$t27 = $l1 + 312; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = unpack('V', $__astroPHP_M, $t27)[1];
if ($t28) { break 2; }
while (true) {
\AstroPHP\Internal\Budget::tick();
C152::f152(($l4 + 24) & 0xFFFFFFFF, $l1, 0);
$t29 = $l4 + 28; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l2 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l4 + 24; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l5 = ord($__astroPHP_M[$t30]);
do {
$t31 = $l4 + 36; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l4 + 40; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l6 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) !== $l6);
if ($t33) { break 1; }
$t34 = C153::f153(($l4 + 32) & 0xFFFFFFFF, $l6, 1);
$l6 = $t34 & 255;
$t35 = ($l6 === 2);
if ($t35) { break 1; }
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = $l4 + 32; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l4 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = unpack('V', $__astroPHP_M, $t37)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t36)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t38 = $l7 + 4; $t39 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l7; $t41 = $l5; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l4 + 36; $t43 = ($l6 + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 288; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l10 = unpack('P', $__astroPHP_M, $t44)[1];
do {
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l5 = ((unpack('P', $__astroPHP_M, $t45)[1]) & 0xFFFFFFFF);
$l2 = $l5 & 255;
$l6 = (int)((($l3 & 255) === $l2));
$t46 = $l6;
if ($t46) { break 1; }
$t47 = ($l2 < 2);
if ($t47) { break 1; }
$t48 = $l1 + 312; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ((unpack('V', $__astroPHP_M, $t48)[1]) === 0);
if ($t49) { continue 2; }
} while (false);
break;
}
$l2 = ($l10 & 0xFFFFFFFF);
$l7 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l5 = $l5;
$l6 = $l6;
break 2;
} while (false);
$l2 = $l2;
$l7 = $l5;
$l5 = $l6;
$l6 = $l8;
} while (false);
$l5 = $l5;
$l7 = $l7;
$l2 = $l2;
do {
$t50 = $l6;
if ($t50) { break 1; }
C154::f154(($l4 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l4 + 8) & 0xFFFFFFFF, $l5);
$t51 = $l4 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l4 + 20; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l4 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l4 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = C155::f155(unpack('V', $__astroPHP_M, $t51)[1], unpack('V', $__astroPHP_M, $t52)[1], unpack('V', $__astroPHP_M, $t53)[1], unpack('V', $__astroPHP_M, $t54)[1], $l2, $l7, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t55);
} while (false);
do {
$t56 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t56) { break 1; }
$t57 = $l1 + 298; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = (((ord($__astroPHP_M[$t57])) & 1) === 0);
if ($t58) { break 1; }
$t59 = $l1 + 288; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l10 = unpack('P', $__astroPHP_M, $t59)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t60 = $l1 + 292; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 548; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t63 = $l4 + 48; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$l10 = unpack('P', $__astroPHP_M, $t63)[1];
$t64 = $l4 + 56; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 296; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l1 + 288; $t68 = $l10; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l4 + 32; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l0; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l4 + 40; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l0 + 8; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
