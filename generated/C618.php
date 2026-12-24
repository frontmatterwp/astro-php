<?php
namespace AstroPHP\Internal\Generated;
final class C618 {
public static function f618($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = ($l1 + 320) & 0xFFFFFFFF;
$l5 = $l4;
$l6 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l17 = unpack('P', $__astroPHP_M, $t2)[1];
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l6 = (((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF)) & 255;
$t4 = ($l6 === 80);
if ($t4) { break 1; }
$t5 = ($l6 !== 19);
if ($t5) { break 3; }
do {
do {
$t6 = $l7;
if ($t6) { break 1; }
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) === 0);
if ($t8) { break 2; }
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = C631::f631(($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1]);
$l8 = $t11;
do {
$t12 = $l1 + 328; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 320; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l6 !== (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
C201::f201($l4);
} while (false);
$t15 = $l1 + 324; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 328; $t19 = ($l6 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
$t20 = C632::f632(($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF));
$l8 = $t20;
do {
$t21 = $l1 + 328; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 320; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l6 !== (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C201::f201($l5);
} while (false);
$t24 = $l1 + 324; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (((unpack('V', $__astroPHP_M, $t24)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t26 = $l8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 328; $t28 = ($l6 + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
C628::f628(($l2 + 24) & 0xFFFFFFFF, $l1);
$t29 = $l2 + 24; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
continue 4;
} while (false);
do {
$t30 = $l2 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l6 === 0);
if ($t31) { break 1; }
$t32 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = C633::f633(($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1]);
$l9 = $t34;
do {
$t35 = $l1 + 328; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l8 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 320; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l8 !== (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
C201::f201($l5);
} while (false);
$t38 = $l1 + 324; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (((unpack('V', $__astroPHP_M, $t38)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t40 = $l9; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 328; $t42 = ($l8 + 1) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
$t43 = $l1 + 288; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l17 = unpack('P', $__astroPHP_M, $t43)[1];
$l10 = ((__shru64($l17, 32)) & 0xFFFFFFFF);
$l11 = ($l17 & 0xFFFFFFFF);
do {
$t44 = $l1 + 552; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ord($__astroPHP_M[$t44]);
if ($t45) { break 1; }
$t46 = C634::f634($l11, $l10);
$l9 = $t46;
do {
$t47 = $l1 + 328; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l8 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 320; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l8 !== (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
C201::f201($l5);
} while (false);
$t50 = $l1 + 324; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = (((unpack('V', $__astroPHP_M, $t50)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t52 = $l9; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1 + 328; $t54 = ($l8 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
do {
$t55 = ($l6 === 0);
if ($t55) { break 1; }
C635::f635(($l2 + 56) & 0xFFFFFFFF, $l1);
$t56 = $l2 + 56; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l6 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l2 + 60; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l12 = ($l6 + (__mul32((unpack('V', $__astroPHP_M, $t57)[1]), 24))) & 0xFFFFFFFF;
$t58 = $l2 + 84; $t59 = $l12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 80; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l17;
do {
do {
$l6 = $l6;
$t62 = ($l6 !== $l12);
if ($t62) { break 1; }
$l8 = 255;
$l17 = $l17;
$l6 = $l6;
break 2;
} while (false);
$l9 = ($l6 + 24) & 0xFFFFFFFF;
$t63 = $l2 + 80; $t64 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l6 + 8; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$l8 = ord($__astroPHP_M[$t65]);
$t66 = $l6; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$l17 = unpack('P', $__astroPHP_M, $t66)[1];
$t67 = $l6 + 16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l2 + 47; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l6 + 9; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l2 + 40; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$l8 = $l8;
$l17 = $l17;
$l6 = $l9;
} while (false);
$l9 = $l6;
$l17 = $l17;
do {
$l13 = $l8;
$t73 = (($l13 & 255) === 255);
if ($t73) { break 1; }
do {
$t74 = $l2 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l8 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l2 + 16; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l8 !== (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
C279::f279($l3, ($l2 + 80) & 0xFFFFFFFF);
} while (false);
$t77 = $l2 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l6 = ((unpack('V', $__astroPHP_M, $t77)[1]) + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t78 = $l6 + 8; $t79 = $l13; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$t80 = $l6; $t81 = $l17; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l2 + 40; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l6 + 9; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l2 + 47; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l6 + 16; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l2 + 12; $t89 = ($l8 + 1) & 0xFFFFFFFF; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l17 = $l17;
$l6 = $l9;
continue 2;
} while (false);
break;
}
$t90 = ($l9 === $l12);
if ($t90) { continue 2; }
$l6 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t91 = (($l6 + 8) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$t92 = ((ord($__astroPHP_M[$t91])) === 255);
if ($t92) { continue 3; }
$l8 = ($l6 + 24) & 0xFFFFFFFF;
$l6 = $l8;
$t93 = ($l8 === $l12);
if ($t93) { continue 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t94 = $l1 + 544; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l13 = unpack('V', $__astroPHP_M, $t94)[1];
C635::f635(($l2 + 40) & 0xFFFFFFFF, $l1);
$t95 = $l2 + 44; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l9 = unpack('V', $__astroPHP_M, $t95)[1];
$l17 = __mul64($l9, 24);
$t96 = ((__shru64($l17, 32)) & 0xFFFFFFFF);
if ($t96) { break 4; }
$l6 = ($l17 & 0xFFFFFFFF);
$t97 = (__s32($l6) <= __s32(4294967295));
if ($t97) { break 5; }
$t98 = $l2 + 40; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l8 = unpack('V', $__astroPHP_M, $t98)[1];
do {
do {
$t99 = $l6;
if ($t99) { break 1; }
$l6 = 4;
break 2;
} while (false);
$t100 = ($l6 >= 2147483645);
if ($t100) { break 7; }
$l14 = (($l6 > 2147483644)) ? 0 : 4;
$l12 = 0;
do {
$t101 = $l13 + 8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l15 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l15 + 16; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l16 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = ($l6 > $l16);
if ($t103) { break 1; }
$l12 = 0;
$l16 = (($l16 - $l6) & 0xFFFFFFFF) & ((0 - $l14) & 0xFFFFFFFF);
$t104 = $l15; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = ($l16 < (unpack('V', $__astroPHP_M, $t104)[1]));
if ($t105) { break 1; }
$t106 = $l15 + 16; $t107 = $l16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$l12 = $l16;
} while (false);
$l15 = $l12;
$l12 = $l15;
do {
$t108 = $l15;
if ($t108) { break 1; }
$t109 = C1786::f1786($l13, $l14, $l6);
$l12 = $t109;
} while (false);
$l12 = $l12;
$l6 = $l12;
$t110 = ($l12 === 0);
if ($t110) { break 8; }
} while (false);
$t111 = $l2 + 68; $t112 = $l13; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l2 + 64; $t114 = $l9; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l2 + 60; $t116 = 0; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l2 + 56; $t118 = $l6; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$l12 = ($l8 + (__mul32($l9, 24))) & 0xFFFFFFFF;
$t119 = $l2 + 76; $t120 = $l12; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 72; $t122 = $l8; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$l6 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l17;
do {
do {
$l6 = $l6;
$t123 = ($l6 !== $l12);
if ($t123) { break 1; }
$l8 = 255;
$l17 = $l17;
$l6 = $l6;
break 2;
} while (false);
$l9 = ($l6 + 24) & 0xFFFFFFFF;
$t124 = $l2 + 72; $t125 = $l9; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l6 + 8; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$l8 = ord($__astroPHP_M[$t126]);
$t127 = $l6; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$l17 = unpack('P', $__astroPHP_M, $t127)[1];
$t128 = $l6 + 16; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l2 + 87; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = $l6 + 9; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$t132 = $l2 + 80; $t133 = unpack('P', $__astroPHP_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
$l8 = $l8;
$l17 = $l17;
$l6 = $l9;
} while (false);
$l9 = $l6;
$l17 = $l17;
do {
$l13 = $l8;
$t134 = (($l13 & 255) === 255);
if ($t134) { break 1; }
do {
$t135 = $l2 + 60; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l8 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l2 + 64; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = ($l8 !== (unpack('V', $__astroPHP_M, $t136)[1]));
if ($t137) { break 1; }
C279::f279(($l2 + 56) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
} while (false);
$t138 = $l2 + 56; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l6 = ((unpack('V', $__astroPHP_M, $t138)[1]) + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t139 = $l6 + 8; $t140 = $l13; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255);
$t141 = $l6; $t142 = $l17; if ($t141 < 0 || $t141 + 8 > $__astroPHP_N) __oob($t141);
__st64($__astroPHP_M, $t141, $t142);
$t143 = $l2 + 80; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = $l6 + 9; $t145 = unpack('P', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l2 + 87; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$t147 = $l6 + 16; $t148 = unpack('P', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
__st64($__astroPHP_M, $t147, $t148);
$t149 = $l2 + 60; $t150 = ($l8 + 1) & 0xFFFFFFFF; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$l17 = $l17;
$l6 = $l9;
continue 2;
} while (false);
break;
}
do {
$t151 = ($l9 === $l12);
if ($t151) { break 1; }
$l6 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t152 = (($l6 + 8) & 0xFFFFFFFF); if ($t152 < 0 || $t152 + 1 > $__astroPHP_N) __oob($t152);
$t153 = ((ord($__astroPHP_M[$t152])) === 255);
if ($t153) { break 2; }
$l8 = ($l6 + 24) & 0xFFFFFFFF;
$l6 = $l8;
$t154 = ($l8 !== $l12);
if ($t154) { continue 1; }
break;
}
} while (false);
$t155 = $l2 + 64; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
$t156 = $l3 + 8; $t157 = unpack('P', $__astroPHP_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l2 + 56; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
$t159 = $l3; $t160 = unpack('P', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
__st64($__astroPHP_M, $t159, $t160);
$t161 = $l2 + 4; $t162 = $l10; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l2; $t164 = $l11; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t165 = $l2 + 36; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$t166 = $l0 + 12; $t167 = unpack('V', $__astroPHP_M, $t165)[1]; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l2 + 28; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
$t169 = $l0 + 4; $t170 = unpack('P', $__astroPHP_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
__st64($__astroPHP_M, $t169, $t170);
$t171 = $l2; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$t172 = $l0 + 16; $t173 = unpack('P', $__astroPHP_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
__st64($__astroPHP_M, $t172, $t173);
$t174 = $l2 + 8; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
$t175 = $l0 + 24; $t176 = unpack('P', $__astroPHP_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
__st64($__astroPHP_M, $t175, $t176);
$t177 = $l2 + 16; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$t178 = $l0 + 32; $t179 = unpack('P', $__astroPHP_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
__st64($__astroPHP_M, $t178, $t179);
$t180 = $l0; $t181 = $l7; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C435::f435();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1791::f1791();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1079948, 43, ($l2 + 95) & 0xFFFFFFFF, 1080008, 1081796);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
