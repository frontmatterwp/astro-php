<?php
namespace AstroPHP\Internal\Generated;
final class C167 {
public static function f167($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$t0 = $l8 + 44; $t1 = $l7; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 40; $t3 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l8 + 56; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l8 + 48; $t7 = 4; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l8 + 60; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
do {
do {
do {
do {
$t11 = $l1 + 296; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l7 = ord($__astroPHP_M[$t11]);
$t12 = (($l2 & 255) === $l7);
if ($t12) { break 1; }
$t13 = ($l7 < 2);
if ($t13) { break 1; }
$t14 = $l1 + 312; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 0);
if ($t15) { break 2; }
} while (false);
$t16 = $l8 + 56; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l8 + 48; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
C168::f168(($l8 + 32) & 0xFFFFFFFF, ($l8 + 40) & 0xFFFFFFFF, $l1);
$t22 = $l8 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l8 + 32; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l6 = ord($__astroPHP_M[$t23]);
$t24 = C153::f153(($l8 + 48) & 0xFFFFFFFF, 0, 1);
$l9 = $t24 & 255;
$t25 = ($l9 !== 2);
if ($t25) { break 2; }
$t26 = $l8 + 48; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l8 + 52; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l9 = unpack('V', $__astroPHP_M, $t27)[1];
$l10 = ((unpack('V', $__astroPHP_M, $t26)[1]) + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l10 + 4; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l10; $t31 = $l6; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l8 + 52; $t33 = ($l9 + 1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
do {
$t34 = $l1 + 296; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l7 = ((unpack('P', $__astroPHP_M, $t34)[1]) & 0xFFFFFFFF);
$t35 = (($l2 & 255) === ($l7 & 255));
if ($t35) { break 1; }
$t36 = (($l7 & 255) < 2);
if ($t36) { break 1; }
$t37 = $l1 + 312; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = unpack('V', $__astroPHP_M, $t37)[1];
if ($t38) { break 1; }
$l11 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l7 = $l7;
$t39 = $l1 + 288; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l13 = unpack('P', $__astroPHP_M, $t39)[1];
$l6 = ($l13 & 0xFFFFFFFF);
$l9 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
$l6 = $l6;
do {
$l7 = $l7;
$t40 = (($l3 & 255) === ($l7 & 255));
if ($t40) { break 1; }
C154::f154(($l8 + 24) & 0xFFFFFFFF, $l2);
C154::f154(($l8 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l8 + 8) & 0xFFFFFFFF, $l7);
$t41 = $l8 + 24; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l8 + 28; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l8 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l8 + 20; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l8 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l8 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = C163::f163(unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1], unpack('V', $__astroPHP_M, $t43)[1], unpack('V', $__astroPHP_M, $t44)[1], unpack('V', $__astroPHP_M, $t45)[1], unpack('V', $__astroPHP_M, $t46)[1], $l6, $l9, $l4, $l5);
C144::f144($l1, $t47);
$t48 = $l8 + 56; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l0 + 8; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l8 + 48; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$l2 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t54 = $l11;
if ($t54) { break 1; }
$t55 = $l1 + 298; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = (((ord($__astroPHP_M[$t55])) & 1) === 0);
if ($t56) { break 1; }
C150::f150($l1, $l6, $l9);
} while (false);
$t57 = $l1 + 292; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 548; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C151::f151(($l8 + 64) & 0xFFFFFFFF, $l1);
$t60 = $l8 + 64; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l13 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l8 + 72; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$l14 = unpack('P', $__astroPHP_M, $t61)[1];
$t62 = $l1 + 296; $t63 = $l14; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l1 + 288; $t65 = $l13; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$l7 = $l2 & 255;
$t66 = ($l7 === ((($l14 & 0xFFFFFFFF)) & 255));
if ($t66) { break 3; }
C168::f168($l8, ($l8 + 40) & 0xFFFFFFFF, $l1);
$t67 = $l8 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l6 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l8; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$l9 = ord($__astroPHP_M[$t68]);
do {
$t69 = $l8 + 52; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l8 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l10 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ((unpack('V', $__astroPHP_M, $t69)[1]) !== $l10);
if ($t71) { break 1; }
$t72 = C153::f153(($l8 + 48) & 0xFFFFFFFF, $l10, 1);
$l10 = $t72 & 255;
$t73 = ($l10 !== 2);
if ($t73) { break 7; }
} while (false);
$t74 = $l8 + 48; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l8 + 52; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l10 = unpack('V', $__astroPHP_M, $t75)[1];
$l12 = ((unpack('V', $__astroPHP_M, $t74)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t76 = $l12 + 4; $t77 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l12; $t79 = $l9; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$t80 = $l8 + 52; $t81 = ($l10 + 1) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l1 + 296; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l9 = unpack('V', $__astroPHP_M, $t82)[1];
$l6 = $l9 & 255;
$t83 = ($l7 === $l6);
if ($t83) { break 2; }
$t84 = ($l6 < 2);
if ($t84) { break 2; }
$l7 = $l9;
$t85 = $l1 + 288; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$l13 = unpack('P', $__astroPHP_M, $t85)[1];
$l6 = ($l13 & 0xFFFFFFFF);
$l9 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
$t86 = $l1 + 312; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ((unpack('V', $__astroPHP_M, $t86)[1]) === 0);
if ($t87) { continue 1; }
break;
}
} while (false);
$t88 = $l8 + 56; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l0 + 8; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l8 + 48; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l0; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t94 = $l8 + 48; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
$t95 = $l0; $t96 = unpack('P', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l8 + 56; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l0 + 8; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l0 + 16; $t101 = 1; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$l2 = 20;
$t102 = $l1 + 548; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l1 = ((unpack('V', $__astroPHP_M, $t102)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t103 = (($l0 + $l2) & 0xFFFFFFFF); $t104 = $l1; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$__astroPHP_G0 = ($l8 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l9 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l10 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
