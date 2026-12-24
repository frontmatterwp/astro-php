<?php
namespace AstroPHP\Internal\Generated;
final class C768 {
public static function f768($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l9 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 24; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 16; $t5 = 4; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 28; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 44; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 40; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 32; $t14 = 4; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t15 = (((($l9 & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } else { break 1; }
} while (false);
C1871::f1871(1080188, 129, 1080536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
$t16 = C198::f198(($l3 + 32) & 0xFFFFFFFF, 0, 1);
$l4 = $t16 & 255;
$t17 = ($l4 !== 2);
if ($t17) { break 2; }
$t18 = $l3 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 36; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t18)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = $l3 + 48; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l4; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l3 + 56; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l4 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l3 + 64; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l4 + 16; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l3 + 72; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l4 + 24; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l3 + 36; $t33 = ($l5 + 1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 8;
} while (false);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
$t34 = C198::f198(($l3 + 32) & 0xFFFFFFFF, 0, 1);
$l4 = $t34 & 255;
$t35 = ($l4 !== 2);
if ($t35) { break 2; }
$t36 = $l3 + 32; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l3 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t36)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t38 = $l3 + 48; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l4; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l3 + 56; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l4 + 8; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l3 + 64; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l4 + 16; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l3 + 72; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l4 + 24; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l3 + 36; $t51 = ($l5 + 1) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C184::f184(($l3 + 8) & 0xFFFFFFFF, $l1);
$t52 = $l3 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l3 + 8; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$l5 = ord($__astroPHP_M[$t53]);
$t54 = C153::f153(($l3 + 16) & 0xFFFFFFFF, 0, 1);
$l6 = $t54 & 255;
$t55 = ($l6 !== 2);
if ($t55) { break 3; }
$t56 = $l3 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l3 + 20; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l6 = unpack('V', $__astroPHP_M, $t57)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t56)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t58 = $l7 + 4; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l7; $t61 = $l5; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l3 + 20; $t63 = ($l6 + 1) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C478::f478($l1);
$t64 = $l1 + 312; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = unpack('V', $__astroPHP_M, $t64)[1];
if ($t65) { break 7; }
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t66 = $l1 + 296; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$l4 = ord($__astroPHP_M[$t66]);
$t67 = ($l4 + 4294967132) & 0xFFFFFFFF;
if ($t67 === 0) { break 2; } elseif ($t67 === 1) { break 5; } else { break 1; }
} while (false);
do {
$t68 = ($l4 === 0);
if ($t68) { break 1; }
C184::f184($l3, $l1);
$t69 = $l3 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l4 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l3; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$l5 = ord($__astroPHP_M[$t70]);
do {
$t71 = $l3 + 20; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l3 + 24; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l6 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ((unpack('V', $__astroPHP_M, $t71)[1]) !== $l6);
if ($t73) { break 1; }
$t74 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l6, 1);
$l6 = $t74 & 255;
$t75 = ($l6 !== 2);
if ($t75) { break 10; }
} while (false);
$t76 = $l3 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l3 + 20; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l6 = unpack('V', $__astroPHP_M, $t77)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t76)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t78 = $l7 + 4; $t79 = $l4; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l7; $t81 = $l5; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l3 + 20; $t83 = ($l6 + 1) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C478::f478($l1);
break 3;
} while (false);
C149::f149($l1, 165);
$t84 = $l1 + 292; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l1 + 548; $t86 = unpack('V', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
$t87 = $l3 + 48; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$l9 = unpack('P', $__astroPHP_M, $t87)[1];
$t88 = $l3 + 56; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l1 + 296; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l1 + 288; $t92 = $l9; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
break 11;
} while (false);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t93 = $l3 + 36; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l3 + 40; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l4 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ((unpack('V', $__astroPHP_M, $t93)[1]) !== $l4);
if ($t95) { break 1; }
$t96 = C198::f198(($l3 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t96 & 255;
$t97 = ($l4 !== 2);
if ($t97) { break 9; }
} while (false);
$t98 = $l3 + 32; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l3 + 36; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l5 = unpack('V', $__astroPHP_M, $t99)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t98)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t100 = $l3 + 48; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l4; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l3 + 56; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l4 + 8; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l3 + 64; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l4 + 16; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l3 + 72; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l4 + 24; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l3 + 36; $t113 = ($l5 + 1) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
} while (false);
$t114 = $l1 + 312; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = unpack('V', $__astroPHP_M, $t114)[1];
if ($t115) { break 9; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t116 = $l3 + 36; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l3 + 40; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l4 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = ((unpack('V', $__astroPHP_M, $t116)[1]) !== $l4);
if ($t118) { break 1; }
$t119 = C198::f198(($l3 + 32) & 0xFFFFFFFF, $l4, 1);
$l4 = $t119 & 255;
$t120 = ($l4 !== 2);
if ($t120) { break 7; }
} while (false);
$t121 = $l3 + 32; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l3 + 36; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l5 = unpack('V', $__astroPHP_M, $t122)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t121)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t123 = $l3 + 48; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l4; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l3 + 56; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l4 + 8; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$t129 = $l3 + 64; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l4 + 16; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l3 + 72; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$t133 = $l4 + 24; $t134 = unpack('P', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l3 + 36; $t136 = ($l5 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
break 7;
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t137 = $l1 + 548; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l2 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = $l1 + 544; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l4 = unpack('V', $__astroPHP_M, $t138)[1];
$t139 = $l3 + 40; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l3 + 88; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l3 + 32; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l3 + 80; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l3 + 24; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l3 + 56; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l3 + 16; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l3 + 48; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
do {
do {
$t151 = $l4 + 8; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l5 = unpack('V', $__astroPHP_M, $t151)[1];
$t152 = $l5 + 16; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l6 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = ($l6 >= 44);
if ($t153) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l6 = (($l6 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t154 = $l5; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = ($l6 < (unpack('V', $__astroPHP_M, $t154)[1]));
if ($t155) { break 1; }
$t156 = $l5 + 16; $t157 = $l6; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$l1 = $l6;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t158 = $l5;
if ($t158) { break 1; }
$t159 = C1786::f1786($l4, 4, 44);
$l1 = $t159;
} while (false);
do {
$l1 = $l1;
$t160 = ($l1 === 0);
if ($t160) { break 1; }
$t161 = $l1 + 4; $t162 = $l2; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l1; $t164 = $l8; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 80; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
$t166 = $l1 + 8; $t167 = unpack('P', $__astroPHP_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
__st64($__astroPHP_M, $t166, $t167);
$t168 = $l1 + 40; $t169 = 4294967295; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l3 + 88; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
$t171 = $l1 + 16; $t172 = unpack('P', $__astroPHP_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
__st64($__astroPHP_M, $t171, $t172);
$t173 = $l3 + 48; if ($t173 < 0 || $t173 + 8 > $__astroPHP_N) __oob($t173);
$t174 = $l1 + 24; $t175 = unpack('P', $__astroPHP_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
__st64($__astroPHP_M, $t174, $t175);
$t176 = $l3 + 56; if ($t176 < 0 || $t176 + 8 > $__astroPHP_N) __oob($t176);
$t177 = $l1 + 32; $t178 = unpack('P', $__astroPHP_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
__st64($__astroPHP_M, $t177, $t178);
$t179 = $l0 + 4; $t180 = $l1; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l0; $t182 = 26; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
