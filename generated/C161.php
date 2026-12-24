<?php
namespace AstroPHP\Internal\Generated;
final class C161 {
public static function f161($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 56; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l7 + 48; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l7 + 60; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l7 + 56; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l7 + 48; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l9 = ord($__astroPHP_M[$t18]);
C162::f162(($l7 + 40) & 0xFFFFFFFF, $l1, $l9);
$t19 = $l7 + 44; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = C153::f153(($l7 + 48) & 0xFFFFFFFF, 0, 1);
$l6 = $t20 & 255;
$t21 = ($l6 !== 2);
if ($t21) { break 2; }
$t22 = $l7 + 48; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l7 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$l10 = ((unpack('V', $__astroPHP_M, $t22)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l10 + 4; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l10; $t27 = 0; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l7 + 52; $t29 = ($l6 + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
do {
do {
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l8 = ((unpack('P', $__astroPHP_M, $t30)[1]) & 0xFFFFFFFF);
$t31 = (($l2 & 255) === ($l8 & 255));
if ($t31) { break 1; }
$t32 = (($l8 & 255) < 2);
if ($t32) { break 1; }
$t33 = $l1 + 312; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = unpack('V', $__astroPHP_M, $t33)[1];
if ($t34) { break 1; }
$l11 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l8 = $l8;
$t35 = $l1 + 288; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l13 = unpack('P', $__astroPHP_M, $t35)[1];
$l6 = ($l13 & 0xFFFFFFFF);
$l10 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l6 = $l6;
do {
$l8 = $l8;
$t36 = (($l3 & 255) === ($l8 & 255));
if ($t36) { break 1; }
C154::f154(($l7 + 32) & 0xFFFFFFFF, $l2);
C154::f154(($l7 + 24) & 0xFFFFFFFF, $l3);
C154::f154(($l7 + 16) & 0xFFFFFFFF, $l8);
$t37 = $l7 + 32; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l7 + 36; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l7 + 24; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l7 + 28; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l7 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l7 + 20; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = C163::f163(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1], unpack('V', $__astroPHP_M, $t39)[1], unpack('V', $__astroPHP_M, $t40)[1], unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1], $l6, $l10, $l4, $l5);
C144::f144($l1, $t43);
$t44 = $l7 + 56; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l7 + 48; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$l2 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t50 = $l11;
if ($t50) { break 1; }
$t51 = $l1 + 298; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (((ord($__astroPHP_M[$t51])) & 1) === 0);
if ($t52) { break 1; }
C150::f150($l1, $l6, $l10);
} while (false);
$t53 = $l1 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151(($l7 + 64) & 0xFFFFFFFF, $l1);
$t56 = $l7 + 64; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l13 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l7 + 72; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l14 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l1 + 296; $t59 = $l14; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l1 + 288; $t61 = $l13; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$l8 = $l2 & 255;
$t62 = ($l8 === ((($l14 & 0xFFFFFFFF)) & 255));
if ($t62) { break 3; }
C162::f162(($l7 + 8) & 0xFFFFFFFF, $l1, $l9);
$t63 = $l7 + 12; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l6 = unpack('V', $__astroPHP_M, $t63)[1];
do {
$t64 = $l7 + 52; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l7 + 56; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l10 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ((unpack('V', $__astroPHP_M, $t64)[1]) !== $l10);
if ($t66) { break 1; }
$t67 = C153::f153(($l7 + 48) & 0xFFFFFFFF, $l10, 1);
$l10 = $t67 & 255;
$t68 = ($l10 !== 2);
if ($t68) { break 7; }
} while (false);
$t69 = $l7 + 48; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l7 + 52; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l10 = unpack('V', $__astroPHP_M, $t70)[1];
$l12 = ((unpack('V', $__astroPHP_M, $t69)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t71 = $l12 + 4; $t72 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l12; $t74 = 0; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255);
$t75 = $l7 + 52; $t76 = ($l10 + 1) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 296; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l10 = unpack('V', $__astroPHP_M, $t77)[1];
$l6 = $l10 & 255;
$t78 = ($l8 === $l6);
if ($t78) { break 2; }
$t79 = ($l6 < 2);
if ($t79) { break 2; }
$l8 = $l10;
$t80 = $l1 + 288; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$l13 = unpack('P', $__astroPHP_M, $t80)[1];
$l6 = ($l13 & 0xFFFFFFFF);
$l10 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
$t81 = $l1 + 312; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ((unpack('V', $__astroPHP_M, $t81)[1]) === 0);
if ($t82) { continue 1; }
break;
}
} while (false);
$t83 = $l7 + 56; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l0 + 8; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l7 + 48; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l0; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t89 = $l7 + 48; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$t90 = $l0; $t91 = unpack('P', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l7 + 56; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l0 + 16; $t96 = 1; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l2 = 20;
$t97 = $l1 + 548; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l1 = ((unpack('V', $__astroPHP_M, $t97)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t98 = (($l0 + $l2) & 0xFFFFFFFF); $t99 = $l1; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$__astroPHP_G0 = ($l7 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l10 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
