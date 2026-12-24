<?php
namespace AstroPHP\Internal\Generated;
final class C98 {
public static function f98($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
C94::f94($l6, $l1, $l2, $l3);
do {
do {
do {
do {
do {
$t0 = $l6; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l6; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l6 + 88; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l6 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l6 + 96; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l6 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l6 + 104; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l6 + 24; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l6 + 112; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l6 + 32; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l6 + 120; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l6 + 60; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l6 + 56; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l8 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l6 + 64; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l9 = unpack('V', $__astroPHP_M, $t19)[1];
$l10 = ($l6 + 104) & 0xFFFFFFFF;
$t20 = $l6 + 40; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l6 + 44; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l6 + 48; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l3 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l6 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l11 = unpack('V', $__astroPHP_M, $t23)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l11;
$l3 = $l3;
$l1 = $l1;
do {
do {
$l2 = $l2;
$t24 = $l2 + 264; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l13 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l13 === 0);
if ($t25) { break 1; }
$t26 = $l2 + 400; if ($t26 < 0 || $t26 + 2 > $__astroPHP_N) __oob($t26);
$l11 = (ord($__astroPHP_M[$t26]) | (ord($__astroPHP_M[$t26 + 1]) << 8));
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = $l13;
break 2;
} while (false);
$l11 = $l1;
$l2 = $l2;
$l1 = 0;
} while (false);
$l2 = $l2;
$l11 = $l11;
do {
$l1 = $l1;
$t27 = $l1;
if ($t27) { break 1; }
do {
do {
$t28 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l11 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l11 === 0);
if ($t30) { break 1; }
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l13 = unpack('V', $__astroPHP_M, $t31)[1];
C87::f87();
$t32 = C83::f83(456, 8);
$l2 = $t32;
$t33 = ($l2 === 0);
if ($t33) { break 6; }
$t34 = $l2 + 408; $t35 = $l11; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 402; $t37 = 0; if ($t36 < 0 || $t36 + 2 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255);
$t38 = $l2 + 264; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l10 = ($l13 + 1) & 0xFFFFFFFF;
$t40 = ($l10 === 0);
if ($t40) { break 7; }
$t41 = $l11 + 400; $t42 = 0; if ($t41 < 0 || $t41 + 2 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255);
$t43 = $l11 + 264; $t44 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 4; $t46 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1; $t48 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = ($l12 !== $l13);
if ($t49) { break 8; }
$t50 = $l2 + 402; if ($t50 < 0 || $t50 + 2 > $__astroPHP_N) __oob($t50);
$l1 = (ord($__astroPHP_M[$t50]) | (ord($__astroPHP_M[$t50 + 1]) << 8));
$t51 = ($l1 < 11);
if ($t51) { break 2; }
C1867::f1867(1060976, 32, 1061088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060912);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l1 + 1) & 0xFFFFFFFF;
$t52 = $l2 + 402; $t53 = $l11; if ($t52 < 0 || $t52 + 2 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255);
$l12 = ($l2 + (__mul32($l1, 12))) & 0xFFFFFFFF;
$t54 = $l6 + 96; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l12 + 276; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l6 + 88; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l12 + 268; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$l1 = ($l2 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t60 = $l6 + 104; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l1; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l6 + 112; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l1 + 8; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l6 + 120; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 16; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = (((($l2 + 408) & 0xFFFFFFFF) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 8; $t72 = $l9; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 4; $t74 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = $l8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l3 + 400; $t78 = $l11; if ($t77 < 0 || $t77 + 2 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255);
$t79 = $l3 + 264; $t80 = $l2; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 7;
} while (false);
$t81 = $l6 + 84; $t82 = $l11; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l6 + 80; $t84 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l6 + 76; $t86 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
C96::f96($l6, ($l6 + 76) & 0xFFFFFFFF, ($l6 + 88) & 0xFFFFFFFF, $l10, $l3, $l12);
do {
$t87 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ((unpack('V', $__astroPHP_M, $t87)[1]) === 4294967295);
if ($t88) { break 1; }
$t89 = $l6; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$t90 = $l6 + 88; $t91 = unpack('P', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l6 + 8; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l6 + 96; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l6 + 16; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l6 + 104; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l6 + 24; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l6 + 112; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l6 + 32; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l6 + 120; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l6 + 40; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l2 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l6 + 44; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l1 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l6 + 48; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l3 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l6 + 52; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l11 = unpack('V', $__astroPHP_M, $t107)[1];
continue 2;
} while (false);
break;
}
$t108 = $l0 + 8; $t109 = $l9; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 4; $t111 = $l7; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0; $t113 = $l8; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
break 5;
} while (false);
$t114 = $l6 + 64; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l0 + 8; $t116 = unpack('V', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l6 + 56; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l0; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
break 4;
} while (false);
C1855::f1855(8, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1061024, 48, 1061072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
