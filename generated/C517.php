<?php
namespace AstroPHP\Internal\Generated;
final class C517 {
public static function f517($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 1; }
} while (false);
C1871::f1871(1080188, 129, 1080252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l5 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l6 >= 32);
if ($t6) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = (($l6 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t7 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l6 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l5 + 16; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l7 = $l6;
} while (false);
$l5 = $l7;
$l7 = $l5;
do {
$t11 = $l5;
if ($t11) { break 1; }
$t12 = C1786::f1786($l4, 4, 32);
$l7 = $t12;
} while (false);
$l7 = $l7;
$t13 = ($l7 === 0);
if ($t13) { break 2; }
$t14 = $l3 + 72; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l7 + 24; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l3 + 64; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l7 + 16; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l3 + 56; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l7 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l3 + 48; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l7; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 544; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$l6 = 0;
$l8 = 0;
$l2 = 4;
$l4 = $l4;
$l9 = 1;
$l10 = 1;
$l7 = $l7;
break 7;
} while (false);
do {
do {
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l5 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l5 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l6 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l8 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l8 >= 8);
if ($t30) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t31 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l8 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l6 + 16; $t34 = $l8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l7 = $l8;
} while (false);
$l6 = $l7;
$l7 = $l6;
do {
$t35 = $l6;
if ($t35) { break 1; }
$t36 = C1786::f1786($l5, 4, 8);
$l7 = $t36;
} while (false);
$l7 = $l7;
$t37 = ($l7 === 0);
if ($t37) { break 1; }
$t38 = $l3 + 28; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 20; $t41 = 4294967296; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l3 + 16; $t43 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
do {
do {
$t44 = $l1 + 544; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l5 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l5 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l6 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l6 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l8 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l8 >= 64);
if ($t47) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l8 = (($l8 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t48 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l8 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l6 + 16; $t51 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l7 = $l8;
} while (false);
$l6 = $l7;
$l7 = $l6;
do {
$t52 = $l6;
if ($t52) { break 1; }
$t53 = C1786::f1786($l5, 4, 64);
$l7 = $t53;
} while (false);
$l7 = $l7;
$t54 = ($l7 === 0);
if ($t54) { break 1; }
$t55 = $l3 + 44; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 36; $t58 = 8589934592; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l3 + 32; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
$t61 = $l3 + 32; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 36; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l5 = unpack('V', $__astroPHP_M, $t62)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t61)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t63 = $l3 + 48; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l7; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l3 + 56; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l7 + 8; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l3 + 64; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l7 + 16; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l3 + 72; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l7 + 24; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l3 + 36; $t76 = ($l5 + 1) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 553; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$l7 = ord($__astroPHP_M[$t77]);
$t78 = $l1 + 553; $t79 = $l7 | 1; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
C451::f451(($l3 + 8) & 0xFFFFFFFF, $l1);
$t80 = $l3 + 8; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$l5 = ord($__astroPHP_M[$t80]);
$t81 = $l3 + 12; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l6 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l1 + 553; $t83 = $l7; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$t84 = $l3 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l3 + 20; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l7 = unpack('V', $__astroPHP_M, $t85)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t84)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t86 = $l8 + 4; $t87 = $l6; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l8; $t89 = $l5; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$t90 = $l3 + 20; $t91 = ($l7 + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
C478::f478($l1);
$t92 = $l1 + 312; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = unpack('V', $__astroPHP_M, $t92)[1];
if ($t93) { break 5; }
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t94 = $l1 + 296; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$l7 = ord($__astroPHP_M[$t94]);
$t95 = ($l7 === 164);
if ($t95) { break 1; }
$t96 = ($l7 === 165);
if ($t96) { break 3; }
C149::f149($l1, 165);
$t97 = $l1 + 292; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l1 + 548; $t99 = unpack('V', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l1);
$t100 = $l3 + 48; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$l12 = unpack('P', $__astroPHP_M, $t100)[1];
$t101 = $l3 + 56; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l1 + 296; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l1 + 288; $t105 = $l12; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
break 8;
} while (false);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t106 = $l3 + 36; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l3 + 40; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l7 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ((unpack('V', $__astroPHP_M, $t106)[1]) !== $l7);
if ($t108) { break 1; }
$t109 = C198::f198(($l3 + 32) & 0xFFFFFFFF, $l7, 1);
$l7 = $t109 & 255;
$t110 = ($l7 !== 2);
if ($t110) { break 5; }
} while (false);
$t111 = $l3 + 32; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l3 + 36; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l5 = unpack('V', $__astroPHP_M, $t112)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t111)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t113 = $l3 + 48; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$t114 = $l7; $t115 = unpack('P', $__astroPHP_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l3 + 56; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l7 + 8; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l3 + 64; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l7 + 16; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l3 + 72; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l7 + 24; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = $l3 + 36; $t126 = ($l5 + 1) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 553; if ($t127 < 0 || $t127 + 1 > $__astroPHP_N) __oob($t127);
$l7 = ord($__astroPHP_M[$t127]);
$t128 = $l1 + 553; $t129 = $l7 | 1; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255);
C451::f451($l3, $l1);
$t130 = $l3 + 4; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l5 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = $l3; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$l6 = ord($__astroPHP_M[$t131]);
$t132 = $l1 + 553; $t133 = $l7; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255);
do {
$t134 = $l3 + 20; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = $l3 + 24; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l7 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = ((unpack('V', $__astroPHP_M, $t134)[1]) !== $l7);
if ($t136) { break 1; }
$t137 = C153::f153(($l3 + 16) & 0xFFFFFFFF, $l7, 1);
$l7 = $t137 & 255;
$t138 = ($l7 !== 2);
if ($t138) { break 6; }
} while (false);
$t139 = $l3 + 16; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = $l3 + 20; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l7 = unpack('V', $__astroPHP_M, $t140)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t139)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t141 = $l8 + 4; $t142 = $l5; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l8; $t144 = $l6; if ($t143 < 0 || $t143 + 1 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255);
$t145 = $l3 + 20; $t146 = ($l7 + 1) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
C478::f478($l1);
$t147 = $l1 + 312; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = ((unpack('V', $__astroPHP_M, $t147)[1]) === 0);
if ($t148) { continue 1; }
break 7;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C529::f529(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t149 = $l3 + 36; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = $l3 + 40; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l7 = unpack('V', $__astroPHP_M, $t150)[1];
$t151 = ((unpack('V', $__astroPHP_M, $t149)[1]) !== $l7);
if ($t151) { break 1; }
$t152 = C198::f198(($l3 + 32) & 0xFFFFFFFF, $l7, 1);
$l7 = $t152 & 255;
$t153 = ($l7 !== 2);
if ($t153) { break 5; }
} while (false);
$t154 = $l3 + 32; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = $l3 + 36; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l5 = unpack('V', $__astroPHP_M, $t155)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t154)[1]) + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t156 = $l3 + 48; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$t157 = $l7; $t158 = unpack('P', $__astroPHP_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
$t159 = $l3 + 56; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l7 + 8; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l3 + 64; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
$t163 = $l7 + 16; $t164 = unpack('P', $__astroPHP_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
__st64($__astroPHP_M, $t163, $t164);
$t165 = $l3 + 72; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
$t166 = $l7 + 24; $t167 = unpack('P', $__astroPHP_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
__st64($__astroPHP_M, $t166, $t167);
$t168 = $l3 + 36; $t169 = ($l5 + 1) & 0xFFFFFFFF; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
break 5;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t170 = $l3 + 28; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l5 = unpack('V', $__astroPHP_M, $t170)[1];
$t171 = $l3 + 24; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l6 = unpack('V', $__astroPHP_M, $t171)[1];
$t172 = $l3 + 20; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l8 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = $l3 + 16; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l2 = unpack('V', $__astroPHP_M, $t173)[1];
$t174 = $l3 + 44; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l4 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l3 + 40; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l9 = unpack('V', $__astroPHP_M, $t175)[1];
$t176 = $l3 + 36; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l10 = unpack('V', $__astroPHP_M, $t176)[1];
$t177 = $l3 + 32; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l7 = unpack('V', $__astroPHP_M, $t177)[1];
} while (false);
$t178 = $l0 + 40; $t179 = 4294967295; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l0 + 36; $t181 = $l5; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l0 + 32; $t183 = $l6; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l0 + 28; $t185 = $l8; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l0 + 24; $t187 = $l2; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l0 + 20; $t189 = $l4; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l0 + 16; $t191 = $l9; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l0 + 12; $t193 = $l10; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l0 + 8; $t195 = $l7; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l0; $t197 = $l11; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroPHP_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroPHP_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l1 + 548; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = $l0 + 4; $t200 = unpack('V', $__astroPHP_M, $t198)[1]; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
