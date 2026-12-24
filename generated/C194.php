<?php
namespace AstroPHP\Internal\Generated;
final class C194 {
public static function f194($l0, $l1, $l2, $l3) {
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
$l11 = 0;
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
do {
do {
$l5 = $l3 & 255;
$t23 = $l1 + 296; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l2 = ((unpack('P', $__astroPHP_M, $t23)[1]) & 0xFFFFFFFF);
$t24 = ($l5 === ($l2 & 255));
if ($t24) { break 1; }
$l2 = $l2;
$t25 = $l1 + 288; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l6 = ((__shru64((unpack('P', $__astroPHP_M, $t25)[1]), 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l2 = $l2 & 255;
$t26 = ($l2 < 2);
if ($t26) { break 2; }
$t27 = $l1 + 312; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = unpack('V', $__astroPHP_M, $t27)[1];
if ($t28) { break 2; }
do {
do {
$t29 = ($l2 !== 134);
if ($t29) { break 1; }
$t30 = $l1 + 548; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t32 = $l4 + 48; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l10 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = $l4 + 56; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l11 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 296; $t35 = $l11; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l1 + 288; $t37 = $l10; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
do {
$t38 = (((($l11 & 0xFFFFFFFF)) & 255) !== 134);
if ($t38) { break 1; }
$l2 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t39 = $l1 + 548; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t41 = $l4 + 48; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l10 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l4 + 56; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l11 = unpack('P', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 296; $t44 = $l11; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l1 + 288; $t46 = $l10; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$l2 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$t47 = (((($l11 & 0xFFFFFFFF)) & 255) === 134);
if ($t47) { continue 1; }
break;
}
} while (false);
$t48 = $l1 + 296; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = ((ord($__astroPHP_M[$t48])) !== 132);
if ($t49) { break 1; }
$l2 = 0;
$l6 = 255;
break 2;
} while (false);
C195::f195(($l4 + 24) & 0xFFFFFFFF, $l1);
$t50 = $l4 + 28; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l2 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l4 + 24; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$l6 = ord($__astroPHP_M[$t51]);
} while (false);
$l2 = $l2;
$l6 = $l6;
$t52 = (($l6 & 255) === 255);
if ($t52) { break 2; }
do {
$t53 = $l4 + 36; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l4 + 40; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l7 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) !== $l7);
if ($t55) { break 1; }
$t56 = C153::f153(($l4 + 32) & 0xFFFFFFFF, $l7, 1);
$l7 = $t56 & 255;
$t57 = ($l7 !== 2);
if ($t57) { break 4; }
} while (false);
$t58 = $l4 + 32; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l4 + 36; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l7 = unpack('V', $__astroPHP_M, $t59)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t58)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t60 = $l8 + 4; $t61 = $l2; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l8; $t63 = $l6; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$t64 = $l4 + 36; $t65 = ($l7 + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 296; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l7 = unpack('V', $__astroPHP_M, $t66)[1];
$l2 = $l7;
$t67 = $l1 + 292; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l6 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ($l5 !== ($l7 & 255));
if ($t68) { continue 1; }
break;
}
} while (false);
do {
$t69 = $l1 + 296; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$l2 = ((unpack('P', $__astroPHP_M, $t69)[1]) & 0xFFFFFFFF);
$t70 = ($l5 === ($l2 & 255));
if ($t70) { break 1; }
C154::f154(($l4 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l4 + 8) & 0xFFFFFFFF, $l2);
$t71 = $l4 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l4 + 20; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l4 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l4 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l1 + 288; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l10 = unpack('P', $__astroPHP_M, $t75)[1];
$t76 = C155::f155(unpack('V', $__astroPHP_M, $t71)[1], unpack('V', $__astroPHP_M, $t72)[1], unpack('V', $__astroPHP_M, $t73)[1], unpack('V', $__astroPHP_M, $t74)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t76);
} while (false);
do {
$t77 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t77) { break 1; }
$t78 = $l1 + 298; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$t79 = (((ord($__astroPHP_M[$t78])) & 1) === 0);
if ($t79) { break 1; }
$t80 = $l1 + 288; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$l10 = unpack('P', $__astroPHP_M, $t80)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t81 = $l1 + 292; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l1 + 548; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t84 = $l4 + 48; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$l10 = unpack('P', $__astroPHP_M, $t84)[1];
$t85 = $l4 + 56; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l1 + 296; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l1 + 288; $t89 = $l10; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l4 + 32; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l0; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l4 + 40; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 8; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
