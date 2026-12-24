<?php
namespace AstroPHP\Internal\Generated;
final class C897 {
public static function f897($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 40; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 44; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l6 = ($l1 + 320) & 0xFFFFFFFF;
$l7 = 1;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l8;
$l7 = $l7;
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l10 = ((unpack('P', $__astroPHP_M, $t9)[1]) & 0xFFFFFFFF);
$l8 = $l10 & 255;
$t10 = ($l8 < 2);
if ($t10) { break 5; }
$t11 = ($l8 === 133);
if ($t11) { break 5; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = unpack('V', $__astroPHP_M, $t12)[1];
if ($t13) { break 5; }
do {
do {
$t14 = $l7 & 1;
if ($t14) { break 1; }
$t15 = $l1 + 288; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l14 = unpack('P', $__astroPHP_M, $t15)[1];
$t16 = ($l8 !== 100);
if ($t16) { break 2; }
$t17 = $l1 + 292; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 548; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151(($l5 + 64) & 0xFFFFFFFF, $l1);
$t20 = $l5 + 64; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l15 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l5 + 72; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l16 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 296; $t23 = $l16; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l15; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = (((($l16 & 0xFFFFFFFF)) & 255) !== 133);
if ($t26) { break 1; }
do {
$t27 = $l9;
if ($t27) { break 1; }
$l1 = 0;
break 9;
} while (false);
$t28 = $l1 + 553; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (ord($__astroPHP_M[$t28])) & 64;
if ($t29) { break 7; }
$t30 = C200::f200(1088839, 35, ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF));
$l7 = $t30;
do {
$t31 = $l1 + 328; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l8 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 320; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l8 !== (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t34 = $l1 + 324; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (((unpack('V', $__astroPHP_M, $t34)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 328; $t38 = ($l8 + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 7;
} while (false);
do {
$t39 = ($l9 === 0);
if ($t39) { break 1; }
$t40 = $l9 + 44; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
C244::f244(($l5 + 8) & 0xFFFFFFFF, (unpack('V', $__astroPHP_M, $t40)[1]) ? (($l9 + 44) & 0xFFFFFFFF) : 0, ($l5 + 44) & 0xFFFFFFFF, ($l5 + 44) & 0xFFFFFFFF);
$t41 = $l5 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l5 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = C900::f900(unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1]);
C144::f144($l1, $t43);
break 7;
} while (false);
$t44 = $l1 + 288; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l9 = unpack('V', $__astroPHP_M, $t44)[1];
C496::f496(($l5 + 48) & 0xFFFFFFFF, $l1);
do {
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) === 102);
if ($t46) { break 1; }
$t47 = $l5 + 56; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l5 + 120; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l5 + 48; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l5 + 112; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
C901::f901(($l5 + 64) & 0xFFFFFFFF, $l1, $l2, $l9, ($l5 + 112) & 0xFFFFFFFF);
do {
$t53 = $l5 + 32; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l5 + 36; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l8 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) !== $l8);
if ($t55) { break 1; }
$t56 = C902::f902(($l5 + 28) & 0xFFFFFFFF, $l8, 1);
$l8 = $t56 & 255;
$t57 = ($l8 !== 2);
if ($t57) { break 6; }
} while (false);
$t58 = $l5 + 28; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l5 + 32; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l9 = unpack('V', $__astroPHP_M, $t59)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t58)[1]) + (__mul32($l9, 48))) & 0xFFFFFFFF;
$t60 = $l5 + 64; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l8; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l5 + 72; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l8 + 8; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l5 + 80; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l8 + 16; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l5 + 88; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l8 + 24; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l5 + 96; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l8 + 32; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l5 + 104; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l8 + 40; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l5 + 32; $t79 = ($l9 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l7 = 0;
continue 4;
} while (false);
C717::f717(($l5 + 64) & 0xFFFFFFFF, $l1);
$l8 = 0;
do {
$t80 = $l1 + 552; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = ((ord($__astroPHP_M[$t80])) === 0);
if ($t81) { break 1; }
$t82 = C602::f602($l1);
$l8 = $t82;
} while (false);
$l11 = $l8;
do {
do {
$t83 = (($l2 & 255) > 1);
if ($t83) { break 1; }
$t84 = $l1 + 552; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = (ord($__astroPHP_M[$t84])) & 1;
if ($t85) { break 2; }
} while (false);
C1615::f1615($l5, ($l5 + 48) & 0xFFFFFFFF);
$t86 = $l5 + 4; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l8 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = ($l8 === 0);
if ($t87) { break 1; }
$l8 = __mul32($l8, 20);
$t88 = $l5; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l7 = unpack('V', $__astroPHP_M, $t88)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l8;
$l7 = $l7;
$t89 = $l7; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = (($l7 + 4) & 0xFFFFFFFF); if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = C646::f646(unpack('V', $__astroPHP_M, $t89)[1], unpack('V', $__astroPHP_M, $t90)[1]);
$l12 = $t91;
do {
$t92 = $l1 + 328; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l8 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l1 + 320; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = ($l8 !== (unpack('V', $__astroPHP_M, $t93)[1]));
if ($t94) { break 1; }
C201::f201($l6);
} while (false);
$t95 = $l1 + 324; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = (((unpack('V', $__astroPHP_M, $t95)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t97 = $l12; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 328; $t99 = ($l8 + 1) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$l10 = ($l10 + 4294967276) & 0xFFFFFFFF;
$l8 = $l10;
$l7 = ($l7 + 20) & 0xFFFFFFFF;
$t100 = $l10;
if ($t100) { continue 1; }
break;
}
} while (false);
$t101 = $l1 + 548; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l12 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l1 + 544; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l7 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l5 + 56; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l5 + 120; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l5 + 48; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l5 + 112; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
do {
do {
$t109 = $l7 + 8; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l10 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = $l10 + 16; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l13 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = ($l13 >= 52);
if ($t111) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l13 = (($l13 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t112 = $l10; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = ($l13 < (unpack('V', $__astroPHP_M, $t112)[1]));
if ($t113) { break 1; }
$t114 = $l10 + 16; $t115 = $l13; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$l8 = $l13;
} while (false);
$l10 = $l8;
$l8 = $l10;
do {
$t116 = $l10;
if ($t116) { break 1; }
$t117 = C1786::f1786($l7, 4, 52);
$l8 = $t117;
} while (false);
$l8 = $l8;
$t118 = ($l8 === 0);
if ($t118) { break 5; }
$t119 = $l8 + 4; $t120 = $l12; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l8; $t122 = $l9; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l5 + 112; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l8 + 8; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l5 + 120; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l8 + 16; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$t129 = $l8 + 48; $t130 = 4294967295; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l8 + 44; $t132 = $l11; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l5 + 64; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
$t134 = $l8 + 24; $t135 = unpack('P', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l5 + 72; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l8 + 32; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = $l5 + 80; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = $l8 + 40; $t141 = unpack('V', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l5 + 44; $t143 = $l8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$l7 = 0;
$l8 = $l8;
continue 2;
} while (false);
break;
}
break;
}
C154::f154(($l5 + 16) & 0xFFFFFFFF, $l10);
$t144 = $l5 + 16; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = $l5 + 20; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = C163::f163(1081287, 1, 1081235, 1, unpack('V', $__astroPHP_M, $t144)[1], unpack('V', $__astroPHP_M, $t145)[1], ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF), $l3, $l4);
C144::f144($l1, $t146);
break 3;
} while (false);
C1790::f1790($l8 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l9;
} while (false);
$t147 = $l5 + 36; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l0 + 8; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l5 + 28; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l0; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l0 + 16; $t154 = $l1; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
