<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9113 {
public static function f9113($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 36; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 40; $t9 = ($l5 + (__mul32($l6, 12))) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = ((unpack('V', $__astroCompiler_M, $t10)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t11 = $l1 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l9 = __mul32((unpack('V', $__astroCompiler_M, $t12)[1]), 12);
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l10 = unpack('V', $__astroCompiler_M, $t13)[1];
$l11 = 0;
do {
$t14 = ($l6 === 0);
if ($t14) { break 1; }
$t15 = $l4 + 36; $t16 = ($l5 + 12) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l11 = $l5;
} while (false);
$l12 = ($l1 + 48) & 0xFFFFFFFF;
$l6 = ($l8 + $l7) & 0xFFFFFFFF;
$l9 = ($l10 + $l9) & 0xFFFFFFFF;
$t17 = $l4 + 44; $t18 = $l11; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l13 = 0;
$l7 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t19 = $l11;
if ($t19) { break 1; }
$t20 = ($l10 === $l9);
if ($t20) { break 5; }
$t21 = $l10 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l10 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = (((($l8 > 1)) ? (unpack('V', $__astroCompiler_M, $t21)[1]) : $l8) === 0);
if ($t23) { break 5; }
C7427::f7427(($l4 + 48) & 0xFFFFFFFF, $l2);
do {
$t24 = $l4 + 48; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l11 === 4294967294);
if ($t25) { break 1; }
$t26 = $l4 + 76; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 28; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 68; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 20; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l4 + 60; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 12; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l4 + 52; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 4; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
break 7;
} while (false);
C9114::f9114($l4, $l10);
$t38 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l4 + 4; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C9115::f9115(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1], $l2);
$t40 = $l4 + 48; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l11 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l11 === 4294967294);
if ($t41) { break 5; }
$t42 = $l4 + 76; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 28; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 68; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 20; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l4 + 60; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 12; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l4 + 52; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 4; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
break 6;
} while (false);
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
do {
$t54 = ($l10 === $l9);
if ($t54) { break 1; }
$l14 = ($l10 + 12) & 0xFFFFFFFF;
$t55 = $l2 + 228; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$l11 = ord($__astroCompiler_M[$t55]);
$t56 = $l10 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$t57 = $l10 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l5 = unpack('V', $__astroCompiler_M, $t57)[1];
$l5 = (($l5 > 1)) ? (unpack('V', $__astroCompiler_M, $t56)[1]) : $l5;
$t58 = ($l5 === 0);
if ($t58) { break 2; }
$t59 = $l11 & 1;
if ($t59) { break 5; }
$t60 = ($l5 === 2);
if ($t60) { break 3; }
$t61 = $l7 & 1;
if ($t61) { break 5; }
do {
$t62 = $l13 & 1;
if ($t62) { break 1; }
$t63 = $l2 + 231; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 231; $t65 = ((ord($__astroCompiler_M[$t63])) + $l3) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255);
} while (false);
C8876::f8876(($l4 + 48) & 0xFFFFFFFF, $l2);
$t66 = $l4 + 48; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l11 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l11 === 4294967294);
if ($t67) { break 4; }
$t68 = $l4 + 76; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 28; $t70 = unpack('V', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l4 + 68; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l4 + 60; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l4 + 52; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 4; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
break 16;
} while (false);
$t80 = $l2 + 228; if ($t80 < 0 || $t80 + 1 > $__astroCompiler_N) __oob($t80);
$t81 = ((($l7 | (ord($__astroCompiler_M[$t80]))) & 1) === 0);
if ($t81) { break 8; }
break 9;
} while (false);
$t82 = ($l7 | $l11) & 1;
if ($t82) { break 6; }
do {
$t83 = $l13 & 1;
if ($t83) { break 1; }
$t84 = $l2 + 231; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$t85 = $l2 + 231; $t86 = ((ord($__astroCompiler_M[$t84])) + $l3) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 1 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255);
} while (false);
C8876::f8876(($l4 + 48) & 0xFFFFFFFF, $l2);
$t87 = $l4 + 48; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l11 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = ($l11 === 4294967294);
if ($t88) { break 5; }
$t89 = $l4 + 76; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 28; $t91 = unpack('V', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l4 + 68; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 20; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l4 + 60; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 12; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l4 + 52; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 4; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
break 14;
} while (false);
C7427::f7427(($l4 + 48) & 0xFFFFFFFF, $l2);
do {
$t101 = $l4 + 48; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l11 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = ($l11 === 4294967294);
if ($t102) { break 1; }
$t103 = $l4 + 76; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 28; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l4 + 68; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 20; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l4 + 60; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
$t110 = $l0 + 12; $t111 = unpack('P', $__astroCompiler_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
__st64($__astroCompiler_M, $t110, $t111);
$t112 = $l4 + 52; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 4; $t114 = unpack('P', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
__st64($__astroCompiler_M, $t113, $t114);
break 14;
} while (false);
C9116::f9116(($l4 + 24) & 0xFFFFFFFF, $l10, 0, 1, 1204440);
$t115 = $l4 + 24; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$t116 = $l4 + 28; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
C9115::f9115(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t115)[1], unpack('V', $__astroCompiler_M, $t116)[1], $l2);
do {
$t117 = $l4 + 48; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$l11 = unpack('V', $__astroCompiler_M, $t117)[1];
$t118 = ($l11 === 4294967294);
if ($t118) { break 1; }
$t119 = $l4 + 76; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 28; $t121 = unpack('V', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l4 + 68; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
$t123 = $l0 + 20; $t124 = unpack('P', $__astroCompiler_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
__st64($__astroCompiler_M, $t123, $t124);
$t125 = $l4 + 60; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 12; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l4 + 52; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 4; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
break 14;
} while (false);
do {
$t131 = $l2 + 228; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$t132 = ord($__astroCompiler_M[$t131]);
if ($t132) { break 1; }
do {
$t133 = $l13 & 1;
if ($t133) { break 1; }
$t134 = $l2 + 231; if ($t134 < 0 || $t134 + 1 > $__astroCompiler_N) __oob($t134);
$t135 = $l2 + 231; $t136 = ((ord($__astroCompiler_M[$t134])) + $l3) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 1 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255);
} while (false);
C8876::f8876(($l4 + 48) & 0xFFFFFFFF, $l2);
do {
$t137 = $l4 + 48; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l11 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = ($l11 === 4294967294);
if ($t138) { break 1; }
$t139 = $l4 + 76; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$t140 = $l0 + 28; $t141 = unpack('V', $__astroCompiler_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l4 + 68; if ($t142 < 0 || $t142 + 8 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 20; $t144 = unpack('P', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
__st64($__astroCompiler_M, $t143, $t144);
$t145 = $l4 + 60; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 12; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l4 + 52; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 4; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
break 15;
} while (false);
$l13 = 1;
} while (false);
C9117::f9117(($l4 + 16) & 0xFFFFFFFF, $l10, 1, 1204456);
$t151 = $l4 + 16; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$t152 = $l4 + 20; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
C9115::f9115(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t151)[1], unpack('V', $__astroCompiler_M, $t152)[1], $l2);
$t153 = $l4 + 48; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l11 = unpack('V', $__astroCompiler_M, $t153)[1];
$t154 = ($l11 === 4294967294);
if ($t154) { break 3; }
$t155 = $l4 + 76; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 28; $t157 = unpack('V', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l4 + 68; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 20; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l4 + 60; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 12; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l4 + 52; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 4; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
break 13;
} while (false);
$l13 = 1;
} while (false);
C9114::f9114(($l4 + 8) & 0xFFFFFFFF, $l10);
$t167 = $l4 + 8; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = $l4 + 12; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
C9115::f9115(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t167)[1], unpack('V', $__astroCompiler_M, $t168)[1], $l2);
$t169 = $l4 + 48; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$l11 = unpack('V', $__astroCompiler_M, $t169)[1];
$t170 = ($l11 === 4294967294);
if ($t170) { break 1; }
$t171 = $l4 + 76; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 28; $t173 = unpack('V', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l4 + 68; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 20; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l4 + 60; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 12; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l4 + 52; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 4; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
break 11;
} while (false);
C7427::f7427(($l4 + 48) & 0xFFFFFFFF, $l2);
$t183 = $l4 + 48; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l11 = unpack('V', $__astroCompiler_M, $t183)[1];
$t184 = ($l11 === 4294967294);
if ($t184) { break 2; }
$t185 = $l4 + 76; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$t186 = $l0 + 28; $t187 = unpack('V', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l4 + 68; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l0 + 20; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l4 + 60; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l0 + 12; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l4 + 52; if ($t194 < 0 || $t194 + 8 > $__astroCompiler_N) __oob($t194);
$t195 = $l0 + 4; $t196 = unpack('P', $__astroCompiler_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
__st64($__astroCompiler_M, $t195, $t196);
break 10;
} while (false);
$l13 = 1;
} while (false);
$l10 = $l14;
break 3;
} while (false);
do {
$t197 = $l13 & 1;
if ($t197) { break 1; }
$t198 = $l2 + 231; if ($t198 < 0 || $t198 + 1 > $__astroCompiler_N) __oob($t198);
$t199 = $l2 + 231; $t200 = ((ord($__astroCompiler_M[$t198])) + $l3) & 0xFFFFFFFF; if ($t199 < 0 || $t199 + 1 > $__astroCompiler_N) __oob($t199);
$__astroCompiler_M[$t199] = chr($t200 & 255);
} while (false);
C8876::f8876(($l4 + 48) & 0xFFFFFFFF, $l2);
do {
$t201 = $l4 + 48; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l11 = unpack('V', $__astroCompiler_M, $t201)[1];
$t202 = ($l11 === 4294967294);
if ($t202) { break 1; }
$t203 = $l4 + 76; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$t204 = $l0 + 28; $t205 = unpack('V', $__astroCompiler_M, $t203)[1]; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l4 + 68; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
$t207 = $l0 + 20; $t208 = unpack('P', $__astroCompiler_M, $t206)[1]; if ($t207 < 0 || $t207 + 8 > $__astroCompiler_N) __oob($t207);
__st64($__astroCompiler_M, $t207, $t208);
$t209 = $l4 + 60; if ($t209 < 0 || $t209 + 8 > $__astroCompiler_N) __oob($t209);
$t210 = $l0 + 12; $t211 = unpack('P', $__astroCompiler_M, $t209)[1]; if ($t210 < 0 || $t210 + 8 > $__astroCompiler_N) __oob($t210);
__st64($__astroCompiler_M, $t210, $t211);
$t212 = $l4 + 52; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$t213 = $l0 + 4; $t214 = unpack('P', $__astroCompiler_M, $t212)[1]; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
break 8;
} while (false);
$l13 = 1;
} while (false);
$l10 = $l9;
} while (false);
C9111::f9111(($l4 + 48) & 0xFFFFFFFF, $l12, $l2, ($l4 + 36) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
do {
$t215 = $l4 + 48; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$l11 = unpack('V', $__astroCompiler_M, $t215)[1];
$t216 = ($l11 === 4294967294);
if ($t216) { break 1; }
$t217 = $l4 + 76; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = $l0 + 28; $t219 = unpack('V', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l4 + 68; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
$t221 = $l0 + 20; $t222 = unpack('P', $__astroCompiler_M, $t220)[1]; if ($t221 < 0 || $t221 + 8 > $__astroCompiler_N) __oob($t221);
__st64($__astroCompiler_M, $t221, $t222);
$t223 = $l4 + 60; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
$t224 = $l0 + 12; $t225 = unpack('P', $__astroCompiler_M, $t223)[1]; if ($t224 < 0 || $t224 + 8 > $__astroCompiler_N) __oob($t224);
__st64($__astroCompiler_M, $t224, $t225);
$t226 = $l4 + 52; if ($t226 < 0 || $t226 + 8 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 4; $t228 = unpack('P', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroCompiler_N) __oob($t227);
__st64($__astroCompiler_M, $t227, $t228);
break 6;
} while (false);
$l5 = $l6;
do {
$t229 = ($l8 === $l6);
if ($t229) { break 1; }
$t230 = $l4 + 56; $t231 = 54; if ($t230 < 0 || $t230 + 4 > $__astroCompiler_N) __oob($t230);
$__astroCompiler_M[$t230] = chr($t231 & 255); $__astroCompiler_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroCompiler_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroCompiler_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l4 + 48; $t233 = 240518168575; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$l5 = ($l8 + 32) & 0xFFFFFFFF;
$t234 = C9118::f9118($l8, ($l4 + 48) & 0xFFFFFFFF);
$l11 = $t234;
C9119::f9119(($l4 + 48) & 0xFFFFFFFF);
$t235 = ($l11 === 0);
if ($t235) { break 1; }
C7427::f7427(($l4 + 48) & 0xFFFFFFFF, $l2);
do {
$t236 = $l4 + 48; if ($t236 < 0 || $t236 + 4 > $__astroCompiler_N) __oob($t236);
$l11 = unpack('V', $__astroCompiler_M, $t236)[1];
$t237 = ($l11 === 4294967294);
if ($t237) { break 1; }
$t238 = $l4 + 76; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$t239 = $l0 + 28; $t240 = unpack('V', $__astroCompiler_M, $t238)[1]; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l4 + 68; if ($t241 < 0 || $t241 + 8 > $__astroCompiler_N) __oob($t241);
$t242 = $l0 + 20; $t243 = unpack('P', $__astroCompiler_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
__st64($__astroCompiler_M, $t242, $t243);
$t244 = $l4 + 60; if ($t244 < 0 || $t244 + 8 > $__astroCompiler_N) __oob($t244);
$t245 = $l0 + 12; $t246 = unpack('P', $__astroCompiler_M, $t244)[1]; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
__st64($__astroCompiler_M, $t245, $t246);
$t247 = $l4 + 52; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 4; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
break 7;
} while (false);
do {
$t250 = $l8; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$t251 = ((unpack('V', $__astroCompiler_M, $t250)[1]) !== 4294967295);
if ($t251) { break 1; }
C9120::f9120(($l4 + 48) & 0xFFFFFFFF, ($l8 + 4) & 0xFFFFFFFF, $l2);
$t252 = $l4 + 48; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$l11 = unpack('V', $__astroCompiler_M, $t252)[1];
$t253 = ($l11 === 4294967294);
if ($t253) { break 2; }
$t254 = $l4 + 76; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$t255 = $l0 + 28; $t256 = unpack('V', $__astroCompiler_M, $t254)[1]; if ($t255 < 0 || $t255 + 4 > $__astroCompiler_N) __oob($t255);
$__astroCompiler_M[$t255] = chr($t256 & 255); $__astroCompiler_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroCompiler_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroCompiler_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = $l4 + 68; if ($t257 < 0 || $t257 + 8 > $__astroCompiler_N) __oob($t257);
$t258 = $l0 + 20; $t259 = unpack('P', $__astroCompiler_M, $t257)[1]; if ($t258 < 0 || $t258 + 8 > $__astroCompiler_N) __oob($t258);
__st64($__astroCompiler_M, $t258, $t259);
$t260 = $l4 + 60; if ($t260 < 0 || $t260 + 8 > $__astroCompiler_N) __oob($t260);
$t261 = $l0 + 12; $t262 = unpack('P', $__astroCompiler_M, $t260)[1]; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
__st64($__astroCompiler_M, $t261, $t262);
$t263 = $l4 + 52; if ($t263 < 0 || $t263 + 8 > $__astroCompiler_N) __oob($t263);
$t264 = $l0 + 4; $t265 = unpack('P', $__astroCompiler_M, $t263)[1]; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
__st64($__astroCompiler_M, $t264, $t265);
break 7;
} while (false);
C11753::f11753(1204335, 40, 1204472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$t266 = $l4 + 44; if ($t266 < 0 || $t266 + 4 > $__astroCompiler_N) __oob($t266);
$l11 = unpack('V', $__astroCompiler_M, $t266)[1];
$l8 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1204488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t267 = C9121::f9121($l1, 1204412);
$t268 = ($t267 === 0);
if ($t268) { break 1; }
$t269 = C9121::f9121(($l1 + 24) & 0xFFFFFFFF, 1204412);
$t270 = $t269;
if ($t270) { break 2; }
} while (false);
C8755::f8755(($l4 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
$t271 = $l4 + 48; if ($t271 < 0 || $t271 + 4 > $__astroCompiler_N) __oob($t271);
$l10 = unpack('V', $__astroCompiler_M, $t271)[1];
$t272 = ($l10 === 4294967294);
if ($t272) { break 1; }
$t273 = $l4 + 76; if ($t273 < 0 || $t273 + 4 > $__astroCompiler_N) __oob($t273);
$t274 = $l0 + 28; $t275 = unpack('V', $__astroCompiler_M, $t273)[1]; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l4 + 68; if ($t276 < 0 || $t276 + 8 > $__astroCompiler_N) __oob($t276);
$t277 = $l0 + 20; $t278 = unpack('P', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 8 > $__astroCompiler_N) __oob($t277);
__st64($__astroCompiler_M, $t277, $t278);
$t279 = $l4 + 60; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
$t280 = $l0 + 12; $t281 = unpack('P', $__astroCompiler_M, $t279)[1]; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
__st64($__astroCompiler_M, $t280, $t281);
$t282 = $l4 + 52; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
$t283 = $l0 + 4; $t284 = unpack('P', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
__st64($__astroCompiler_M, $t283, $t284);
$t285 = $l0; $t286 = $l10; if ($t285 < 0 || $t285 + 4 > $__astroCompiler_N) __oob($t285);
$__astroCompiler_M[$t285] = chr($t286 & 255); $__astroCompiler_M[$t285 + 1] = chr(($t286 >> 8) & 255); $__astroCompiler_M[$t285 + 2] = chr(($t286 >> 16) & 255); $__astroCompiler_M[$t285 + 3] = chr(($t286 >> 24) & 255);
break 6;
} while (false);
C7476::f7476(($l4 + 48) & 0xFFFFFFFF, $l2, 47, 1);
do {
$t287 = $l4 + 48; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$l10 = unpack('V', $__astroCompiler_M, $t287)[1];
$t288 = ($l10 === 4294967294);
if ($t288) { break 1; }
$t289 = $l4 + 76; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$t290 = $l0 + 28; $t291 = unpack('V', $__astroCompiler_M, $t289)[1]; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$__astroCompiler_M[$t290] = chr($t291 & 255); $__astroCompiler_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroCompiler_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroCompiler_M[$t290 + 3] = chr(($t291 >> 24) & 255);
$t292 = $l4 + 68; if ($t292 < 0 || $t292 + 8 > $__astroCompiler_N) __oob($t292);
$t293 = $l0 + 20; $t294 = unpack('P', $__astroCompiler_M, $t292)[1]; if ($t293 < 0 || $t293 + 8 > $__astroCompiler_N) __oob($t293);
__st64($__astroCompiler_M, $t293, $t294);
$t295 = $l4 + 60; if ($t295 < 0 || $t295 + 8 > $__astroCompiler_N) __oob($t295);
$t296 = $l0 + 12; $t297 = unpack('P', $__astroCompiler_M, $t295)[1]; if ($t296 < 0 || $t296 + 8 > $__astroCompiler_N) __oob($t296);
__st64($__astroCompiler_M, $t296, $t297);
$t298 = $l4 + 52; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
$t299 = $l0 + 4; $t300 = unpack('P', $__astroCompiler_M, $t298)[1]; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
__st64($__astroCompiler_M, $t299, $t300);
$t301 = $l0; $t302 = $l10; if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$__astroCompiler_M[$t301] = chr($t302 & 255); $__astroCompiler_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroCompiler_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroCompiler_M[$t301 + 3] = chr(($t302 >> 24) & 255);
break 6;
} while (false);
C8755::f8755(($l4 + 48) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t303 = $l4 + 48; if ($t303 < 0 || $t303 + 4 > $__astroCompiler_N) __oob($t303);
$l2 = unpack('V', $__astroCompiler_M, $t303)[1];
$t304 = ($l2 === 4294967294);
if ($t304) { break 4; }
$t305 = $l4 + 76; if ($t305 < 0 || $t305 + 4 > $__astroCompiler_N) __oob($t305);
$t306 = $l0 + 28; $t307 = unpack('V', $__astroCompiler_M, $t305)[1]; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$__astroCompiler_M[$t306] = chr($t307 & 255); $__astroCompiler_M[$t306 + 1] = chr(($t307 >> 8) & 255); $__astroCompiler_M[$t306 + 2] = chr(($t307 >> 16) & 255); $__astroCompiler_M[$t306 + 3] = chr(($t307 >> 24) & 255);
$t308 = $l4 + 68; if ($t308 < 0 || $t308 + 8 > $__astroCompiler_N) __oob($t308);
$t309 = $l0 + 20; $t310 = unpack('P', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 8 > $__astroCompiler_N) __oob($t309);
__st64($__astroCompiler_M, $t309, $t310);
$t311 = $l4 + 60; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
$t312 = $l0 + 12; $t313 = unpack('P', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
__st64($__astroCompiler_M, $t312, $t313);
$t314 = $l4 + 52; if ($t314 < 0 || $t314 + 8 > $__astroCompiler_N) __oob($t314);
$t315 = $l0 + 4; $t316 = unpack('P', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
__st64($__astroCompiler_M, $t315, $t316);
$t317 = $l0; $t318 = $l2; if ($t317 < 0 || $t317 + 4 > $__astroCompiler_N) __oob($t317);
$__astroCompiler_M[$t317] = chr($t318 & 255); $__astroCompiler_M[$t317 + 1] = chr(($t318 >> 8) & 255); $__astroCompiler_M[$t317 + 2] = chr(($t318 >> 16) & 255); $__astroCompiler_M[$t317 + 3] = chr(($t318 >> 24) & 255);
break 5;
} while (false);
C8874::f8874(($l4 + 48) & 0xFFFFFFFF, $l2, 1204436, 4);
$t319 = $l4 + 48; if ($t319 < 0 || $t319 + 4 > $__astroCompiler_N) __oob($t319);
$l2 = unpack('V', $__astroCompiler_M, $t319)[1];
$t320 = ($l2 === 4294967294);
if ($t320) { break 3; }
$t321 = $l4 + 76; if ($t321 < 0 || $t321 + 4 > $__astroCompiler_N) __oob($t321);
$t322 = $l0 + 28; $t323 = unpack('V', $__astroCompiler_M, $t321)[1]; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$__astroCompiler_M[$t322] = chr($t323 & 255); $__astroCompiler_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroCompiler_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroCompiler_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$t324 = $l4 + 68; if ($t324 < 0 || $t324 + 8 > $__astroCompiler_N) __oob($t324);
$t325 = $l0 + 20; $t326 = unpack('P', $__astroCompiler_M, $t324)[1]; if ($t325 < 0 || $t325 + 8 > $__astroCompiler_N) __oob($t325);
__st64($__astroCompiler_M, $t325, $t326);
$t327 = $l4 + 60; if ($t327 < 0 || $t327 + 8 > $__astroCompiler_N) __oob($t327);
$t328 = $l0 + 12; $t329 = unpack('P', $__astroCompiler_M, $t327)[1]; if ($t328 < 0 || $t328 + 8 > $__astroCompiler_N) __oob($t328);
__st64($__astroCompiler_M, $t328, $t329);
$t330 = $l4 + 52; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
$t331 = $l0 + 4; $t332 = unpack('P', $__astroCompiler_M, $t330)[1]; if ($t331 < 0 || $t331 + 8 > $__astroCompiler_N) __oob($t331);
__st64($__astroCompiler_M, $t331, $t332);
$t333 = $l0; $t334 = $l2; if ($t333 < 0 || $t333 + 4 > $__astroCompiler_N) __oob($t333);
$__astroCompiler_M[$t333] = chr($t334 & 255); $__astroCompiler_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroCompiler_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroCompiler_M[$t333 + 3] = chr(($t334 >> 24) & 255);
break 4;
} while (false);
do {
$t335 = $l1 + 24; if ($t335 < 0 || $t335 + 4 > $__astroCompiler_N) __oob($t335);
$t336 = ((unpack('V', $__astroCompiler_M, $t335)[1]) === 4294967295);
if ($t336) { break 1; }
C8876::f8876(($l4 + 48) & 0xFFFFFFFF, $l2);
do {
$t337 = $l4 + 48; if ($t337 < 0 || $t337 + 4 > $__astroCompiler_N) __oob($t337);
$l11 = unpack('V', $__astroCompiler_M, $t337)[1];
$t338 = ($l11 === 4294967294);
if ($t338) { break 1; }
$t339 = $l4 + 76; if ($t339 < 0 || $t339 + 4 > $__astroCompiler_N) __oob($t339);
$t340 = $l0 + 28; $t341 = unpack('V', $__astroCompiler_M, $t339)[1]; if ($t340 < 0 || $t340 + 4 > $__astroCompiler_N) __oob($t340);
$__astroCompiler_M[$t340] = chr($t341 & 255); $__astroCompiler_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroCompiler_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroCompiler_M[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l4 + 68; if ($t342 < 0 || $t342 + 8 > $__astroCompiler_N) __oob($t342);
$t343 = $l0 + 20; $t344 = unpack('P', $__astroCompiler_M, $t342)[1]; if ($t343 < 0 || $t343 + 8 > $__astroCompiler_N) __oob($t343);
__st64($__astroCompiler_M, $t343, $t344);
$t345 = $l4 + 60; if ($t345 < 0 || $t345 + 8 > $__astroCompiler_N) __oob($t345);
$t346 = $l0 + 12; $t347 = unpack('P', $__astroCompiler_M, $t345)[1]; if ($t346 < 0 || $t346 + 8 > $__astroCompiler_N) __oob($t346);
__st64($__astroCompiler_M, $t346, $t347);
$t348 = $l4 + 52; if ($t348 < 0 || $t348 + 8 > $__astroCompiler_N) __oob($t348);
$t349 = $l0 + 4; $t350 = unpack('P', $__astroCompiler_M, $t348)[1]; if ($t349 < 0 || $t349 + 8 > $__astroCompiler_N) __oob($t349);
__st64($__astroCompiler_M, $t349, $t350);
break 3;
} while (false);
C7476::f7476(($l4 + 48) & 0xFFFFFFFF, $l2, 47, 0);
do {
$t351 = $l4 + 48; if ($t351 < 0 || $t351 + 4 > $__astroCompiler_N) __oob($t351);
$l11 = unpack('V', $__astroCompiler_M, $t351)[1];
$t352 = ($l11 === 4294967294);
if ($t352) { break 1; }
$t353 = $l4 + 76; if ($t353 < 0 || $t353 + 4 > $__astroCompiler_N) __oob($t353);
$t354 = $l0 + 28; $t355 = unpack('V', $__astroCompiler_M, $t353)[1]; if ($t354 < 0 || $t354 + 4 > $__astroCompiler_N) __oob($t354);
$__astroCompiler_M[$t354] = chr($t355 & 255); $__astroCompiler_M[$t354 + 1] = chr(($t355 >> 8) & 255); $__astroCompiler_M[$t354 + 2] = chr(($t355 >> 16) & 255); $__astroCompiler_M[$t354 + 3] = chr(($t355 >> 24) & 255);
$t356 = $l4 + 68; if ($t356 < 0 || $t356 + 8 > $__astroCompiler_N) __oob($t356);
$t357 = $l0 + 20; $t358 = unpack('P', $__astroCompiler_M, $t356)[1]; if ($t357 < 0 || $t357 + 8 > $__astroCompiler_N) __oob($t357);
__st64($__astroCompiler_M, $t357, $t358);
$t359 = $l4 + 60; if ($t359 < 0 || $t359 + 8 > $__astroCompiler_N) __oob($t359);
$t360 = $l0 + 12; $t361 = unpack('P', $__astroCompiler_M, $t359)[1]; if ($t360 < 0 || $t360 + 8 > $__astroCompiler_N) __oob($t360);
__st64($__astroCompiler_M, $t360, $t361);
$t362 = $l4 + 52; if ($t362 < 0 || $t362 + 8 > $__astroCompiler_N) __oob($t362);
$t363 = $l0 + 4; $t364 = unpack('P', $__astroCompiler_M, $t362)[1]; if ($t363 < 0 || $t363 + 8 > $__astroCompiler_N) __oob($t363);
__st64($__astroCompiler_M, $t363, $t364);
break 3;
} while (false);
C9122::f9122(($l4 + 48) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t365 = $l4 + 48; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$l11 = unpack('V', $__astroCompiler_M, $t365)[1];
$t366 = ($l11 === 4294967294);
if ($t366) { break 1; }
$t367 = $l4 + 76; if ($t367 < 0 || $t367 + 4 > $__astroCompiler_N) __oob($t367);
$t368 = $l0 + 28; $t369 = unpack('V', $__astroCompiler_M, $t367)[1]; if ($t368 < 0 || $t368 + 4 > $__astroCompiler_N) __oob($t368);
$__astroCompiler_M[$t368] = chr($t369 & 255); $__astroCompiler_M[$t368 + 1] = chr(($t369 >> 8) & 255); $__astroCompiler_M[$t368 + 2] = chr(($t369 >> 16) & 255); $__astroCompiler_M[$t368 + 3] = chr(($t369 >> 24) & 255);
$t370 = $l4 + 68; if ($t370 < 0 || $t370 + 8 > $__astroCompiler_N) __oob($t370);
$t371 = $l0 + 20; $t372 = unpack('P', $__astroCompiler_M, $t370)[1]; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
__st64($__astroCompiler_M, $t371, $t372);
$t373 = $l4 + 60; if ($t373 < 0 || $t373 + 8 > $__astroCompiler_N) __oob($t373);
$t374 = $l0 + 12; $t375 = unpack('P', $__astroCompiler_M, $t373)[1]; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
__st64($__astroCompiler_M, $t374, $t375);
$t376 = $l4 + 52; if ($t376 < 0 || $t376 + 8 > $__astroCompiler_N) __oob($t376);
$t377 = $l0 + 4; $t378 = unpack('P', $__astroCompiler_M, $t376)[1]; if ($t377 < 0 || $t377 + 8 > $__astroCompiler_N) __oob($t377);
__st64($__astroCompiler_M, $t377, $t378);
break 2;
} while (false);
$t379 = (($l13 & 1) === 0);
if ($t379) { break 2; }
$t380 = $l2 + 231; if ($t380 < 0 || $t380 + 1 > $__astroCompiler_N) __oob($t380);
$t381 = $l2 + 231; $t382 = ((ord($__astroCompiler_M[$t380])) - $l3) & 0xFFFFFFFF; if ($t381 < 0 || $t381 + 1 > $__astroCompiler_N) __oob($t381);
$__astroCompiler_M[$t381] = chr($t382 & 255);
break 2;
} while (false);
$t383 = $l0; $t384 = $l11; if ($t383 < 0 || $t383 + 4 > $__astroCompiler_N) __oob($t383);
$__astroCompiler_M[$t383] = chr($t384 & 255); $__astroCompiler_M[$t383 + 1] = chr(($t384 >> 8) & 255); $__astroCompiler_M[$t383 + 2] = chr(($t384 >> 16) & 255); $__astroCompiler_M[$t383 + 3] = chr(($t384 >> 24) & 255);
break 2;
} while (false);
$t385 = $l0; $t386 = 4294967294; if ($t385 < 0 || $t385 + 4 > $__astroCompiler_N) __oob($t385);
$__astroCompiler_M[$t385] = chr($t386 & 255); $__astroCompiler_M[$t385 + 1] = chr(($t386 >> 8) & 255); $__astroCompiler_M[$t385 + 2] = chr(($t386 >> 16) & 255); $__astroCompiler_M[$t385 + 3] = chr(($t386 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
