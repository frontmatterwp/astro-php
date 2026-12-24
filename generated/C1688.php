<?php
namespace AstroPHP\Internal\Generated;
final class C1688 {
public static function f1688($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 >= (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 93);
if ($t5) { break 1; }
do {
$t6 = $l1 + 49; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ord($__astroPHP_M[$t6]);
if ($t7) { break 1; }
$t8 = $l2 + 40; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 32; $t11 = 4; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 52; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 44; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = $l1 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
C1657::f1657(($l2 + 8) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
do {
do {
do {
do {
do {
do {
do {
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l5 = ord($__astroPHP_M[$t17]);
$t18 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 3; } else { break 2; }
} while (false);
$t19 = $l0; $t20 = 255; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 17;
} while (false);
$t23 = $l1 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l6 >= (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 2; }
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l7 = ((unpack('V', $__astroPHP_M, $t26)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = $l7 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ((unpack('V', $__astroPHP_M, $t27)[1]) !== 45);
if ($t28) { break 2; }
$t29 = $l1 + 24; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l8 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l7 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l9 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 24; $t32 = $l9; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 20; $t34 = ($l6 + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 56; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 52; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l10 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l10 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l11 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l11 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l12 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l12 >= 16);
if ($t39) { break 3; }
$l6 = 0;
break 4;
} while (false);
$t40 = $l0; $t41 = 0; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l2 + 32; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l2 + 11; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l2 + 8; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 1; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l2 + 40; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 19; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l2 + 16; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 9; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l2 + 23; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 16; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 15;
} while (false);
do {
$t57 = $l2 + 36; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l2 + 40; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ((unpack('V', $__astroPHP_M, $t57)[1]) === $l4);
if ($t59) { break 1; }
$l5 = $l5;
$l3 = $l3;
break 4;
} while (false);
$l5 = $l5;
$l3 = $l3;
$t60 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t60 & 255;
$t61 = ($l4 === 2);
if ($t61) { break 3; }
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
$l12 = (($l12 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t62 = $l11; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ($l12 < (unpack('V', $__astroPHP_M, $t62)[1]));
if ($t63) { break 1; }
$t64 = $l11 + 16; $t65 = $l12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l6 = $l12;
} while (false);
$l11 = $l6;
$l6 = $l11;
do {
$t66 = $l11;
if ($t66) { break 1; }
$t67 = C1786::f1786($l10, 4, 16);
$l6 = $t67;
} while (false);
$l6 = $l6;
$t68 = ($l6 === 0);
if ($t68) { break 6; }
$t69 = $l6 + 12; $t70 = 8; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$t71 = $l6 + 8; $t72 = 45; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l6 + 4; $t74 = ($l7 + $l9) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l6; $t76 = ($l7 + $l8) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
C1657::f1657(($l2 + 8) & 0xFFFFFFFF, $l1);
$t77 = $l2 + 12; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l7 = unpack('V', $__astroPHP_M, $t77)[1];
do {
do {
do {
do {
do {
$t78 = $l2 + 8; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$l11 = ord($__astroPHP_M[$t78]);
$t79 = ($l11 + 4294967042) & 0xFFFFFFFF;
if ($t79 === 0) { break 1; } elseif ($t79 === 1) { break 3; } else { break 2; }
} while (false);
$t80 = $l0; $t81 = 255; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l0 + 4; $t83 = $l7; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 16;
} while (false);
do {
$t84 = ($l5 !== 3);
if ($t84) { break 1; }
$t85 = ($l11 === 3);
if ($t85) { break 3; }
} while (false);
$t86 = $l1 + 48; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$t87 = ord($__astroPHP_M[$t86]);
if ($t87) { break 6; }
$t88 = $l2 + 36; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l2 + 40; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l4 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) !== $l4);
if ($t90) { break 3; }
$t91 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t91 & 255;
$t92 = ($l4 === 2);
if ($t92) { break 3; }
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t93 = $l2 + 36; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l2 + 40; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l4 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ((unpack('V', $__astroPHP_M, $t93)[1]) !== $l4);
if ($t95) { break 1; }
$t96 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t96 & 255;
$t97 = ($l4 !== 2);
if ($t97) { break 10; }
} while (false);
$t98 = $l2 + 32; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l2 + 36; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l4 = unpack('V', $__astroPHP_M, $t99)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t98)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t100 = $l7 + 4; $t101 = $l3; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l7; $t103 = $l5; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t104 = $l2 + 36; $t105 = $l3; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
do {
$t106 = $l2 + 40; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l4 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = ($l3 === $l4);
if ($t107) { break 1; }
$l5 = 3;
$l3 = $l6;
break 4;
} while (false);
$l5 = 3;
$l3 = $l6;
$t108 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t108 & 255;
$t109 = ($l4 === 2);
if ($t109) { break 3; }
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t110 = $l7 + 8; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l5 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = $l3 + 8; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = ($l5 < (unpack('V', $__astroPHP_M, $t111)[1]));
if ($t112) { break 1; }
$t113 = $l3; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l3 + 4; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l7; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l7 + 4; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
C1744::f1744($l2, unpack('V', $__astroPHP_M, $t113)[1], unpack('V', $__astroPHP_M, $t114)[1], unpack('V', $__astroPHP_M, $t115)[1], unpack('V', $__astroPHP_M, $t116)[1]);
$t117 = $l2 + 4; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l4 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l2; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l6 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l3 + 8; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l2 + 72; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l3; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l2 + 64; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = $l7 + 8; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$t126 = $l2 + 56; $t127 = unpack('P', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l7; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l2 + 48; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
do {
do {
$t131 = $l1 + 52; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l8 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = $l8 + 8; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l5 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = $l5 + 16; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l7 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = ($l7 >= 40);
if ($t134) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l7 = (($l7 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t135 = $l5; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = ($l7 < (unpack('V', $__astroPHP_M, $t135)[1]));
if ($t136) { break 1; }
$t137 = $l5 + 16; $t138 = $l7; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$l3 = $l7;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t139 = $l5;
if ($t139) { break 1; }
$t140 = C1786::f1786($l8, 4, 40);
$l3 = $t140;
} while (false);
$l3 = $l3;
$t141 = ($l3 === 0);
if ($t141) { break 8; }
$t142 = $l2 + 64; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l2 + 8; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l2 + 72; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l2 + 16; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l2 + 48; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l2 + 80; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l2 + 56; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
$t152 = $l2 + 88; $t153 = unpack('P', $__astroPHP_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
$t154 = $l3; $t155 = $l6; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 4; $t157 = $l4; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l2 + 8; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
$t159 = $l3 + 8; $t160 = unpack('P', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
__st64($__astroPHP_M, $t159, $t160);
$t161 = $l2 + 16; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
$t162 = $l3 + 16; $t163 = unpack('P', $__astroPHP_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
$t164 = $l2 + 80; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
$t165 = $l3 + 24; $t166 = unpack('P', $__astroPHP_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
__st64($__astroPHP_M, $t165, $t166);
$t167 = $l2 + 88; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$t168 = $l3 + 32; $t169 = unpack('P', $__astroPHP_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
__st64($__astroPHP_M, $t168, $t169);
do {
$t170 = $l2 + 36; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = $l2 + 40; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l4 = unpack('V', $__astroPHP_M, $t171)[1];
$t172 = ((unpack('V', $__astroPHP_M, $t170)[1]) === $l4);
if ($t172) { break 1; }
$l5 = 0;
$l3 = $l3;
break 4;
} while (false);
$l5 = 0;
$l3 = $l3;
$t173 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t173 & 255;
$t174 = ($l4 === 2);
if ($t174) { break 3; }
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t175 = $l1 + 56; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l3 = unpack('V', $__astroPHP_M, $t175)[1];
$t176 = $l1 + 24; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l1 = ($l3 + (unpack('V', $__astroPHP_M, $t176)[1])) & 0xFFFFFFFF;
$l3 = ($l3 + $l8) & 0xFFFFFFFF;
do {
$t177 = ($l5 !== 45);
if ($t177) { break 1; }
$t178 = C1689::f1689($l3, $l1);
$l1 = $t178;
$t179 = $l0; $t180 = 255; if ($t179 < 0 || $t179 + 1 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255);
$t181 = $l0 + 4; $t182 = $l1; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
break 14;
} while (false);
$t183 = C1690::f1690($l3, $l1, 1117106, 10);
$l1 = $t183;
$t184 = $l0; $t185 = 255; if ($t184 < 0 || $t184 + 1 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255);
$t186 = $l0 + 4; $t187 = $l1; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
break 13;
} while (false);
$t188 = $l2 + 32; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = $l2 + 36; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l4 = unpack('V', $__astroPHP_M, $t189)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t188)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t190 = $l8 + 4; $t191 = $l3; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l8; $t193 = $l5; if ($t192 < 0 || $t192 + 1 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255);
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t194 = $l2 + 36; $t195 = $l3; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
do {
$t196 = $l2 + 40; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$l5 = unpack('V', $__astroPHP_M, $t196)[1];
$t197 = ($l3 !== $l5);
if ($t197) { break 1; }
$t198 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l5, 1);
$l3 = $t198 & 255;
$t199 = ($l3 !== 2);
if ($t199) { break 9; }
} while (false);
$t200 = $l2 + 32; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$t201 = $l2 + 36; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$l3 = unpack('V', $__astroPHP_M, $t201)[1];
$l5 = ((unpack('V', $__astroPHP_M, $t200)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t202 = $l5 + 4; $t203 = $l6; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l5; $t205 = 3; if ($t204 < 0 || $t204 + 1 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t206 = $l2 + 36; $t207 = $l3; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
do {
$t208 = $l2 + 40; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l4 = unpack('V', $__astroPHP_M, $t208)[1];
$t209 = ($l3 === $l4);
if ($t209) { break 1; }
$l5 = $l11;
$l3 = $l7;
break 2;
} while (false);
$l5 = $l11;
$l3 = $l7;
$t210 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t210 & 255;
$t211 = ($l4 !== 2);
if ($t211) { break 9; }
} while (false);
$t212 = $l2 + 32; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$t213 = $l2 + 36; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l4 = unpack('V', $__astroPHP_M, $t213)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t212)[1]) + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t214 = $l6 + 4; $t215 = $l3; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroPHP_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroPHP_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$t216 = $l6; $t217 = $l5; if ($t216 < 0 || $t216 + 1 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255);
$t218 = $l2 + 36; $t219 = ($l4 + 1) & 0xFFFFFFFF; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t220 = $l1 + 56; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$l3 = unpack('V', $__astroPHP_M, $t220)[1];
$t221 = $l1 + 24; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$t222 = C1691::f1691(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t221)[1])) & 0xFFFFFFFF);
$l1 = $t222;
$t223 = $l0; $t224 = 255; if ($t223 < 0 || $t223 + 1 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255);
$t225 = $l0 + 4; $t226 = $l1; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
break 9;
} while (false);
C1692::f1692(($l2 + 8) & 0xFFFFFFFF, $l1);
$t227 = $l2 + 12; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$l3 = unpack('V', $__astroPHP_M, $t227)[1];
do {
do {
do {
$t228 = $l2 + 8; if ($t228 < 0 || $t228 + 1 > $__astroPHP_N) __oob($t228);
$l5 = ord($__astroPHP_M[$t228]);
$t229 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t229 === 0) { break 1; } elseif ($t229 === 1) { break 3; } else { break 2; }
} while (false);
$t230 = $l0; $t231 = 255; if ($t230 < 0 || $t230 + 1 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255);
$t232 = $l0 + 4; $t233 = $l3; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
break 10;
} while (false);
C1693::f1693($l0, $l1, $l5, $l3);
break 9;
} while (false);
C1694::f1694(($l2 + 8) & 0xFFFFFFFF, $l1);
$t234 = $l2 + 12; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$l3 = unpack('V', $__astroPHP_M, $t234)[1];
do {
do {
$t235 = $l2 + 8; if ($t235 < 0 || $t235 + 1 > $__astroPHP_N) __oob($t235);
$l5 = ord($__astroPHP_M[$t235]);
$t236 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t236 === 0) { break 1; } elseif ($t236 === 1) { break 8; } else { break 2; }
} while (false);
$t237 = $l0; $t238 = 255; if ($t237 < 0 || $t237 + 1 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255);
$t239 = $l0 + 4; $t240 = $l3; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
break 9;
} while (false);
do {
do {
$t241 = $l1 + 20; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l4 = unpack('V', $__astroPHP_M, $t241)[1];
$t242 = $l1 + 8; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$l6 = unpack('V', $__astroPHP_M, $t242)[1];
$t243 = ($l4 >= $l6);
if ($t243) { break 1; }
do {
$t244 = $l1 + 4; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$l7 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t245 = (((unpack('V', $__astroPHP_M, $t244)[1]) + $l7) & 0xFFFFFFFF) + 8; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$t246 = ((unpack('V', $__astroPHP_M, $t245)[1]) !== 38);
if ($t246) { break 1; }
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$t247 = ($l8 >= $l6);
if ($t247) { break 1; }
$t248 = $l1 + 4; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$t249 = (((unpack('V', $__astroPHP_M, $t248)[1]) + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = ((unpack('V', $__astroPHP_M, $t249)[1]) === 38);
if ($t250) { break 10; }
} while (false);
$t251 = $l1 + 4; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$t252 = (((unpack('V', $__astroPHP_M, $t251)[1]) + $l7) & 0xFFFFFFFF) + 8; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$t253 = ((unpack('V', $__astroPHP_M, $t252)[1]) !== 45);
if ($t253) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t254 = ($l4 >= $l6);
if ($t254) { break 1; }
$t255 = $l1 + 4; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$t256 = (((unpack('V', $__astroPHP_M, $t255)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$t257 = ((unpack('V', $__astroPHP_M, $t256)[1]) === 45);
if ($t257) { break 2; }
} while (false);
C1693::f1693($l0, $l1, $l5, $l3);
break 9;
} while (false);
C1695::f1695($l0, $l1, $l5, $l3);
break 8;
} while (false);
$t258 = $l0 + 12; $t259 = 0; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
$t260 = $l0 + 4; $t261 = 4; if ($t260 < 0 || $t260 + 8 > $__astroPHP_N) __oob($t260);
__st64($__astroPHP_M, $t260, $t261);
$t262 = $l0; $t263 = 0; if ($t262 < 0 || $t262 + 1 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255);
$t264 = $l1 + 52; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$t265 = $l0 + 16; $t266 = unpack('V', $__astroPHP_M, $t264)[1]; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255); $__astroPHP_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroPHP_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroPHP_M[$t265 + 3] = chr(($t266 >> 24) & 255);
break 7;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l3 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t267 = $l1 + 56; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$t268 = $l1 + 24; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l1 = ((unpack('V', $__astroPHP_M, $t267)[1]) + (unpack('V', $__astroPHP_M, $t268)[1])) & 0xFFFFFFFF;
$t269 = C1696::f1696($l1, $l1);
$l1 = $t269;
$t270 = $l0; $t271 = 255; if ($t270 < 0 || $t270 + 1 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255);
$t272 = $l0 + 4; $t273 = $l1; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
break 2;
} while (false);
C1697::f1697($l0, $l1, $l5, $l3);
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
