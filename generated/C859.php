<?php
namespace AstroPHP\Internal\Generated;
final class C859 {
public static function f859($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 208) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 232; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 232; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 224; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 228; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 224; $t6 = 68719476736; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$l6 = ($l5 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t7 = $l2 + 28; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 24; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 20; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 16; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l7 = ($l0 + 312) & 0xFFFFFFFF;
$l8 = ($l2 + 148) & 0xFFFFFFFF;
$l9 = ($l2 + 108) & 0xFFFFFFFF;
$l3 = $l5;
$l5 = $l5;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l4;
$l4 = $l3;
do {
do {
$l3 = $l5;
$t15 = ($l3 !== $l6);
if ($t15) { break 1; }
$l4 = $l4;
$l5 = $l10;
$l11 = 4294967295;
$l3 = $l3;
break 2;
} while (false);
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l3 + 4; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l15 = unpack('P', $__astroPHP_M, $t17)[1];
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l16 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l3 + 20; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l17 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l3 + 28; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 40; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l3 + 52; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 48; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l3 + 60; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 56; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l3 + 32; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l10 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l3 + 68; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 64; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l3 + 76; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l2 + 72; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l3 + 84; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l2 + 80; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l3 + 92; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l2 + 88; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 120; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 112; $t46 = $l17; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l2 + 104; $t48 = $l16; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l2 + 96; $t50 = $l15; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l3 + 36; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l2 + 32; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$l3 = ($l3 + 96) & 0xFFFFFFFF;
$l4 = $l3;
$l5 = $l5;
$l11 = $l10;
$l3 = $l3;
} while (false);
$l12 = $l3;
$l10 = $l5;
$l13 = $l4;
do {
$l3 = $l11;
$t54 = ($l3 === 4294967295);
if ($t54) { break 1; }
$t55 = $l2 + 88; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l8 + 56; $t57 = unpack('V', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 80; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l8 + 48; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l2 + 72; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l8 + 40; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l2 + 64; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l8 + 32; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l2 + 56; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l8 + 24; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l2 + 32; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l8; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l2 + 40; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l8 + 8; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l2 + 48; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l8 + 16; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l2 + 144; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l9 + 8; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l2 + 136; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l9; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l2 + 128; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l2 + 196; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l11 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l2 + 192; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l14 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l2 + 204; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l4 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l2 + 200; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l3 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l2 + 176; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$l15 = unpack('P', $__astroPHP_M, $t91)[1];
$t92 = $l2 + 184; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$l16 = unpack('P', $__astroPHP_M, $t92)[1];
C207::f207($l0, ($l2 + 128) & 0xFFFFFFFF);
$t93 = $l0 + 296; $t94 = $l16; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l0 + 288; $t96 = $l15; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l0 + 548; $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
do {
$t99 = $l0 + 328; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l5 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l5 < $l4);
if ($t100) { break 1; }
$t101 = $l0 + 328; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = ($l5 === $l4);
if ($t103) { break 1; }
$t104 = $l0 + 324; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l3 = ((unpack('V', $__astroPHP_M, $t104)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l5 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C208::f208($l3);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t105 = $l5;
if ($t105) { continue 1; }
break;
}
} while (false);
do {
$t106 = $l7; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ((unpack('V', $__astroPHP_M, $t106)[1]) === 0);
if ($t107) { break 1; }
C208::f208($l7);
} while (false);
$t108 = $l0 + 316; $t109 = $l11; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 312; $t111 = $l14; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 553; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$l3 = ord($__astroPHP_M[$t112]);
$t113 = $l0 + 553; $t114 = $l3 | 4; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255);
C152::f152(($l2 + 8) & 0xFFFFFFFF, $l0, 0);
$t115 = $l2 + 12; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l4 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l2 + 8; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$l5 = ord($__astroPHP_M[$t116]);
$t117 = $l0 + 553; $t118 = $l3; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255);
do {
$t119 = $l1 + 4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = ($l10 >= (unpack('V', $__astroPHP_M, $t119)[1]));
if ($t120) { break 1; }
C1615::f1615($l2, $l1);
$t121 = $l2 + 4; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l3 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = ($l10 >= $l3);
if ($t122) { break 4; }
$t123 = $l2; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l3 = ((unpack('V', $__astroPHP_M, $t123)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t124 = $l3 + 4; $t125 = $l4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3; $t127 = $l5; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255);
} while (false);
$l3 = $l13;
$l4 = $l10;
$l5 = $l12;
continue 2;
} while (false);
break;
}
$t128 = $l2 + 20; $t129 = $l13; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
C862::f862(($l2 + 16) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 208) & 0xFFFFFFFF;
return;
} while (false);
$t130 = $l2 + 20; $t131 = $l13; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
C1881::f1881($l10, $l3, 1081852);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
