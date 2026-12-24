<?php
namespace AstroPHP\Internal\Generated;
final class C807 {
public static function f807($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C235::f235(($l3 + 48) & 0xFFFFFFFF, $l0);
$t0 = $l3 + 72; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l3 + 40; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = $l3 + 64; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 32; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l3 + 56; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l3 + 48; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
do {
do {
do {
$t12 = $l0 + 296; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = (((((unpack('P', $__astroPHP_M, $t12)[1]) & 0xFFFFFFFF)) & 255) === 109);
if ($t13) { break 1; }
C480::f480($l0);
$l4 = 0;
$l5 = 2;
break 2;
} while (false);
$t14 = $l0 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l10 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 292; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 548; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l0);
$t18 = $l3 + 48; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l11 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l3 + 56; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 296; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0 + 288; $t23 = $l11; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 553; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l4 = ord($__astroPHP_M[$t24]);
$t25 = $l0 + 553; $t26 = $l4 & 127; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
C750::f750(($l3 + 96) & 0xFFFFFFFF, $l0);
$t27 = $l0 + 553; $t28 = $l4; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l3 + 120; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l3 + 88; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l3 + 112; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l3 + 80; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
do {
$t35 = $l0 + 296; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) === 132);
if ($t36) { break 1; }
C149::f149($l0, 132);
} while (false);
$t37 = $l0 + 292; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 548; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C151::f151(($l3 + 48) & 0xFFFFFFFF, $l0);
$t40 = $l3 + 48; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l11 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l3 + 56; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0 + 296; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0 + 288; $t45 = $l11; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l0 + 548; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l6 = unpack('V', $__astroPHP_M, $t46)[1];
do {
do {
$t47 = $l0 + 544; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l7 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l5 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l8 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l8 >= 44);
if ($t50) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t51 = $l5; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l8 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
$t53 = $l5 + 16; $t54 = $l8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l4 = $l8;
} while (false);
$l5 = $l4;
$l4 = $l5;
do {
$t55 = $l5;
if ($t55) { break 1; }
$t56 = C1786::f1786($l7, 4, 44);
$l4 = $t56;
} while (false);
$l4 = $l4;
$t57 = ($l4 === 0);
if ($t57) { break 2; }
$t58 = $l4 + 4; $t59 = $l6; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4; $t61 = ($l10 & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 96; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l4 + 8; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l4 + 40; $t66 = 4294967295; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 104; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l4 + 16; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l3 + 80; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l4 + 24; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l3 + 88; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l4 + 32; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$l4 = $l4;
$l5 = 1;
} while (false);
$l5 = $l5;
$l6 = $l4;
do {
$t76 = $l2 + 16; if ($t76 < 0 || $t76 + 2 > $__astroPHP_N) __oob($t76);
$l8 = (ord($__astroPHP_M[$t76]) | (ord($__astroPHP_M[$t76 + 1]) << 8));
$t77 = (($l8 & 61438) === 0);
if ($t77) { break 1; }
C401::f401($l0, $l2, 1, 1);
} while (false);
$t78 = $l0 + 548; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l2 = unpack('V', $__astroPHP_M, $t78)[1];
do {
do {
$t79 = $l0 + 544; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l9 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l9 + 8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l4 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l4 + 16; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l7 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l7 >= 64);
if ($t82) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l7 = (($l7 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t83 = $l4; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = ($l7 < (unpack('V', $__astroPHP_M, $t83)[1]));
if ($t84) { break 1; }
$t85 = $l4 + 16; $t86 = $l7; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l0 = $l7;
} while (false);
$l4 = $l0;
$l0 = $l4;
do {
$t87 = $l4;
if ($t87) { break 1; }
$t88 = C1786::f1786($l9, 4, 64);
$l0 = $t88;
} while (false);
$l0 = $l0;
$t89 = ($l0 === 0);
if ($t89) { break 1; }
$t90 = $l0 + 4; $t91 = $l2; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 8; $t95 = 1; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
$t96 = $l0 + 60; $t97 = 0; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255);
$t98 = $l0 + 52; $t99 = 4294967295; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l0 + 48; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0 + 44; $t103 = $l5; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
$t104 = $l0 + 61; $t105 = $l8 & 1; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l3 + 13; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l0 + 9; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l3 + 21; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l0 + 17; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l3 + 29; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l0 + 25; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l3 + 37; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l0 + 33; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l3 + 44; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l0 + 40; $t120 = unpack('V', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 128) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
