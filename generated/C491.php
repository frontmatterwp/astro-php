<?php
namespace AstroPHP\Internal\Generated;
final class C491 {
public static function f491($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l6 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l7 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l8 >= 8);
if ($t3) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t4 = $l7; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l8 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l7 + 16; $t7 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l9 = $l8;
} while (false);
$l7 = $l9;
$l9 = $l7;
do {
$t8 = $l7;
if ($t8) { break 1; }
$t9 = C1786::f1786($l6, 4, 8);
$l9 = $t9;
} while (false);
do {
do {
do {
$l9 = $l9;
$t10 = ($l9 === 0);
if ($t10) { break 1; }
$t11 = $l9 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l9; $t14 = $l3 & 255; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 28; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 20; $t18 = 4294967297; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l5 + 16; $t20 = $l9; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
$t21 = $l1 + 296; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = (((((unpack('P', $__astroPHP_M, $t21)[1]) & 0xFFFFFFFF)) & 255) !== 100);
if ($t22) { break 1; }
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l9 = ((__shru64((unpack('P', $__astroPHP_M, $t23)[1]), 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t24 = $l1 + 548; $t25 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l5 + 32) & 0xFFFFFFFF, $l1);
$t26 = $l5 + 32; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l10 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l5 + 40; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 296; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l10; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
C177::f177(($l5 + 8) & 0xFFFFFFFF, $l1, 1);
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l9 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l5 + 8; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l6 = ord($__astroPHP_M[$t33]);
do {
$t34 = $l5 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l5 + 24; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) !== $l7);
if ($t36) { break 1; }
$t37 = C153::f153(($l5 + 16) & 0xFFFFFFFF, $l7, 1);
$l7 = $t37 & 255;
$t38 = ($l7 !== 2);
if ($t38) { break 5; }
} while (false);
$t39 = $l5 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l5 + 20; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l7 = unpack('V', $__astroPHP_M, $t40)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t39)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t41 = $l4 + 4; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4; $t44 = $l6; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l5 + 20; $t46 = ($l7 + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 292; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l9 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 296; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = ((ord($__astroPHP_M[$t48])) === 100);
if ($t49) { continue 1; }
break;
}
} while (false);
$t50 = $l1 + 548; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 544; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l9 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l5 + 24; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l5 + 40; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l5 + 16; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l5 + 32; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
do {
do {
$t58 = $l9 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l6 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l6 + 16; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l4 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l4 >= 28);
if ($t60) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l4 = (($l4 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t61 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l4 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
$t63 = $l6 + 16; $t64 = $l4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l1 = $l4;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t65 = $l6;
if ($t65) { break 1; }
$t66 = C1786::f1786($l9, 4, 28);
$l1 = $t66;
} while (false);
$l1 = $l1;
$t67 = $l1;
if ($t67) { break 3; }
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = $l1 + 4; $t69 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1; $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 24; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5 + 32; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l1 + 8; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l5 + 40; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l1 + 16; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l0 + 4; $t81 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = 25; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$__astroPHP_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
