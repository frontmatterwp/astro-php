<?php
namespace AstroPHP\Internal\Generated;
final class C156 {
public static function f156($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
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
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 32; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l10 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l4 + 40; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l10; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4 + 24; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 16; $t19 = 4; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 28; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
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
C157::f157(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
$t29 = $l4 + 20; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l4 + 24; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ((unpack('V', $__astroPHP_M, $t29)[1]) !== $l2);
if ($t31) { break 1; }
$t32 = C158::f158(($l4 + 16) & 0xFFFFFFFF, $l2, 1);
$l2 = $t32 & 255;
$t33 = ($l2 === 2);
if ($t33) { break 1; }
C1790::f1790($l2 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l4 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l4 + 20; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l5 = unpack('V', $__astroPHP_M, $t35)[1];
$l2 = ((unpack('V', $__astroPHP_M, $t34)[1]) + (__mul32($l5, 36))) & 0xFFFFFFFF;
$t36 = $l4 + 32; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l2; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l4 + 40; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l2 + 8; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l4 + 48; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l2 + 16; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l4 + 56; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l2 + 24; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l4 + 64; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 32; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l4 + 20; $t52 = ($l5 + 1) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 288; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l10 = unpack('P', $__astroPHP_M, $t53)[1];
do {
$t54 = $l1 + 296; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l5 = ((unpack('P', $__astroPHP_M, $t54)[1]) & 0xFFFFFFFF);
$l2 = $l5 & 255;
$l6 = (int)((($l3 & 255) === $l2));
$t55 = $l6;
if ($t55) { break 1; }
$t56 = ($l2 < 2);
if ($t56) { break 1; }
$t57 = $l1 + 312; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) === 0);
if ($t58) { continue 2; }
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
$t59 = $l6;
if ($t59) { break 1; }
C154::f154(($l4 + 8) & 0xFFFFFFFF, $l3);
C154::f154($l4, $l5);
$t60 = $l4 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l4 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l4 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = C155::f155(unpack('V', $__astroPHP_M, $t60)[1], unpack('V', $__astroPHP_M, $t61)[1], unpack('V', $__astroPHP_M, $t62)[1], unpack('V', $__astroPHP_M, $t63)[1], $l2, $l7, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t64);
} while (false);
do {
$t65 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t65) { break 1; }
$t66 = $l1 + 298; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = (((ord($__astroPHP_M[$t66])) & 1) === 0);
if ($t67) { break 1; }
$t68 = $l1 + 288; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$l10 = unpack('P', $__astroPHP_M, $t68)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t69 = $l1 + 292; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 548; $t71 = unpack('V', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C151::f151(($l4 + 32) & 0xFFFFFFFF, $l1);
$t72 = $l4 + 32; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$l10 = unpack('P', $__astroPHP_M, $t72)[1];
$t73 = $l4 + 40; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 296; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l1 + 288; $t77 = $l10; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l4 + 16; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l0; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l4 + 24; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 8; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
