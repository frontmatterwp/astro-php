<?php
namespace AstroPHP\Internal\Generated;
final class C593 {
public static function f593($l0, $l1, $l2) {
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
$l13 = 0;
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ($l11 & 0xFFFFFFFF);
$l5 = 3;
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) !== 5);
if ($t2) { break 1; }
do {
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 1);
if ($t4) { break 1; }
C150::f150($l1, $l4, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t8 = $l3 + 32; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 40; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 296; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l5 = 4;
} while (false);
$l6 = $l5;
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 75);
if ($t15) { break 1; }
C149::f149($l1, 75);
} while (false);
do {
$t16 = $l1 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
$t18 = $l1 + 288; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l11 = unpack('P', $__astroPHP_M, $t18)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t19 = $l1 + 292; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 548; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C151::f151(($l3 + 32) & 0xFFFFFFFF, $l1);
$t22 = $l3 + 32; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l11 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = $l3 + 40; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 296; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 288; $t27 = $l11; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l3 + 24; $t29 = 0; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 16; $t31 = 4; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 544; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l3 + 28; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l8 = ($l3 + 40) & 0xFFFFFFFF;
$l9 = (int)((($l2 & 255) !== 6));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
C595::f595(($l3 + 32) & 0xFFFFFFFF, $l1, $l9, $l6);
do {
$t35 = $l3 + 40; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) === 0);
if ($t36) { break 1; }
C1504::f1504(($l3 + 8) & 0xFFFFFFFF, $l8);
$t37 = $l3 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l3 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = C596::f596(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1]);
$l2 = $t39;
do {
$t40 = $l1 + 328; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l5 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 320; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ($l5 !== (unpack('V', $__astroPHP_M, $t41)[1]));
if ($t42) { break 1; }
C201::f201($l7);
} while (false);
$t43 = $l1 + 324; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = (((unpack('V', $__astroPHP_M, $t43)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t45 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 328; $t47 = ($l5 + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
do {
$t48 = $l3 + 20; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l3 + 24; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l5 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ((unpack('V', $__astroPHP_M, $t48)[1]) !== $l5);
if ($t50) { break 1; }
$t51 = C158::f158(($l3 + 16) & 0xFFFFFFFF, $l5, 1);
$l5 = $t51 & 255;
$t52 = ($l5 !== 2);
if ($t52) { break 3; }
} while (false);
$t53 = $l3 + 64; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l2 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l3 + 56; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l11 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l3 + 48; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l12 = unpack('P', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 40; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l13 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l3 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l3 + 20; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = unpack('V', $__astroPHP_M, $t58)[1];
$l5 = ((unpack('V', $__astroPHP_M, $t57)[1]) + (__mul32($l10, 36))) & 0xFFFFFFFF;
$t59 = $l3 + 32; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l5; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l5 + 8; $t63 = $l13; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l5 + 16; $t65 = $l12; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l5 + 24; $t67 = $l11; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l5 + 32; $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l3 + 20; $t71 = ($l10 + 1) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
do {
$t72 = $l1 + 296; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = (((((unpack('P', $__astroPHP_M, $t72)[1]) & 0xFFFFFFFF)) & 255) !== 100);
if ($t73) { break 1; }
$t74 = $l1 + 288; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l1 + 548; $t76 = __shru64((unpack('P', $__astroPHP_M, $t74)[1]), 32); if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
C151::f151(($l3 + 80) & 0xFFFFFFFF, $l1);
$t77 = $l3 + 80; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$l11 = unpack('P', $__astroPHP_M, $t77)[1];
$t78 = $l3 + 88; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l1 + 296; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l1 + 288; $t82 = $l11; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
continue 2;
} while (false);
break;
}
$t83 = $l3 + 16; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l0 + 8; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l3 + 24; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l0 + 16; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l0 + 29; $t90 = 0; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = $l0 + 28; $t92 = $l6; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255);
$t93 = $l0 + 24; $t94 = 4294967295; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = $l4; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l1 + 548; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l0 + 4; $t99 = unpack('V', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
