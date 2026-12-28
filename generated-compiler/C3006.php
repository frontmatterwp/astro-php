<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3006 {
public static function f3006($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l3 = ($__astroCompiler_G0 - 288) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 80; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 84; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l4 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 80; $t4 = ($l4 + 4294967264) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 24; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 144; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 136; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 8; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 128; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 120; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l3 + 148; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) === 0);
if ($t18) { break 6; }
do {
do {
$l5 = ($l1 + 8) & 0xFFFFFFFF;
$t19 = C2729::f2729($l5);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = $l1 + 84; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C5931::f5931(($l3 + 112) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t21)[1]) + 8) & 0xFFFFFFFF);
$t22 = $l3 + 112; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 116; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l7 = ($l6 + (((unpack('V', $__astroCompiler_M, $t23)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l6;
$t24 = ($l4 === $l7);
if ($t24) { break 3; }
$l6 = ($l4 + 8) & 0xFFFFFFFF;
$t25 = $l4; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) !== 1);
if ($t26) { continue 1; }
$t27 = $l4 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 41; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = C6174::f6174(ord($__astroCompiler_M[$t28]));
$t30 = ($t29 === 0);
if ($t30) { continue 1; }
$t31 = $l4 + 32; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = (unpack('V', $__astroCompiler_M, $t31)[1]) + 44; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
C5931::f5931(($l3 + 104) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t32)[1]) + 8) & 0xFFFFFFFF);
$t33 = $l3 + 108; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = __mul32((unpack('V', $__astroCompiler_M, $t33)[1]), 48);
$t34 = $l3 + 104; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t35 = ($l4 === 0);
if ($t35) { continue 2; }
$l4 = ($l4 + 4294967248) & 0xFFFFFFFF;
$l9 = ($l8 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 48) & 0xFFFFFFFF;
$t36 = C2729::f2729($l9);
$t37 = $t36;
if ($t37) { continue 1; }
break;
}
break;
}
} while (false);
$t38 = $l3 + 144; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l3 + 176; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 136; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l3 + 168; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l3 + 128; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 160; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l3 + 120; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 152; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
do {
do {
$t50 = $l1 + 32; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l8 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = ($l8 === 0);
if ($t51) { break 1; }
$l4 = ($l1 + 32) & 0xFFFFFFFF;
$t52 = $l4 + 8; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 280; $t54 = unpack('V', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l4; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l3 + 272; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$l9 = ($l2 + 224) & 0xFFFFFFFF;
$t58 = C3007::f3007($l1);
C3432::f3432(($l3 + 232) & 0xFFFFFFFF, $l9, ($l3 + 272) & 0xFFFFFFFF, $t58, 8);
$t59 = $l1 + 48; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l4 = unpack('V', $__astroCompiler_M, $t59)[1];
$t60 = $l3 + 244; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l1 + 48; $t62 = unpack('V', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = ($l4 === 0);
if ($t63) { break 5; }
$t64 = C2562::f2562($l9, $l4);
$t65 = $t64; $t66 = 2; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 36; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$l12 = unpack('P', $__astroCompiler_M, $t67)[1];
$t68 = $l3 + 252; $t69 = 0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l3 + 244; $t71 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 + 236; $t73 = $l12; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 232; $t75 = $l8; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l3 + 248; $t77 = $l2; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 84; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
C2060::f2060(($l3 + 232) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t78)[1]);
$t79 = $l3 + 260; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l3 + 192; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l3 + 252; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
$t83 = $l3 + 184; $t84 = unpack('P', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
__st64($__astroCompiler_M, $t83, $t84);
$l9 = ($l1 + 84) & 0xFFFFFFFF;
break 2;
} while (false);
$t85 = $l3 + 184; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l9 = ($l1 + 84) & 0xFFFFFFFF;
} while (false);
$t87 = $l3 + 164; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l7 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l3 + 128; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l3 + 208; $t90 = unpack('V', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l3 + 120; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l3 + 200; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 181; if ($t94 < 0 || $t94 + 1 > $__astroCompiler_N) __oob($t94);
$l6 = ord($__astroCompiler_M[$t94]);
do {
do {
$t95 = ($l8 === 0);
if ($t95) { break 1; }
$t96 = $l3 + 228; $t97 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 220; $t99 = $l12; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l3 + 216; $t101 = $l8; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
break 2;
} while (false);
do {
$t102 = ($l7 === 0);
if ($t102) { break 1; }
$t103 = $l3 + 216; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 136; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l3 + 220; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 144; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l3 + 228; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
break 2;
} while (false);
C1126::f1126(($l3 + 216) & 0xFFFFFFFF, $l2, 1096229, 7, 8);
} while (false);
$t111 = $l3 + 184; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l10 = unpack('V', $__astroCompiler_M, $t111)[1];
$l7 = ($l10) ? (($l3 + 184) & 0xFFFFFFFF) : 0;
$t112 = $l9; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$l4 = unpack('V', $__astroCompiler_M, $t112)[1];
$t113 = $l4 + 12; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$l8 = ((unpack('V', $__astroCompiler_M, $t113)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t114 = $l4 + 8; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l4 = unpack('V', $__astroCompiler_M, $t114)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t115 = ($l8 === 0);
if ($t115) { break 2; }
do {
do {
$t116 = $l4; if ($t116 < 0 || $t116 + 1 > $__astroCompiler_N) __oob($t116);
$t117 = ((ord($__astroCompiler_M[$t116])) !== 1);
if ($t117) { break 1; }
$t118 = (($l4 + 4) & 0xFFFFFFFF); if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$t119 = (unpack('V', $__astroCompiler_M, $t118)[1]) + 41; if ($t119 < 0 || $t119 + 1 > $__astroCompiler_N) __oob($t119);
$t120 = C6174::f6174(ord($__astroCompiler_M[$t119]));
$t121 = $t120;
if ($t121) { break 2; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t122 = $l4; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
C3381::f3381($l5, ((unpack('V', $__astroCompiler_M, $t122)[1]) + 8) & 0xFFFFFFFF, 4);
$t123 = $l4; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
C3008::f3008(($l3 + 96) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t123)[1], $l2);
$t124 = $l3 + 96; if ($t124 < 0 || $t124 + 1 > $__astroCompiler_N) __oob($t124);
$t125 = $l3 + 100; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
C2717::f2717(($l3 + 88) & 0xFFFFFFFF, ord($__astroCompiler_M[$t124]), unpack('V', $__astroCompiler_M, $t125)[1], 1101000, 22, 1101024);
$t126 = $l3 + 92; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l8 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = $l3 + 88; if ($t127 < 0 || $t127 + 1 > $__astroCompiler_N) __oob($t127);
$l5 = ord($__astroCompiler_M[$t127]);
break 2;
} while (false);
$t128 = $l1 + 12; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l4 = unpack('V', $__astroCompiler_M, $t128)[1];
$t129 = $l1 + 12; $t130 = 0; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l3 + 248; $t132 = 0; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l3 + 240; $t134 = $l5; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l3 + 244; $t136 = $l4; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l1 + 8; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$l8 = unpack('V', $__astroCompiler_M, $t137)[1];
$t138 = $l3 + 232; $t139 = $l8; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l3 + 236; $t141 = ($l8 + (__mul32($l4, 20))) & 0xFFFFFFFF; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
C1181::f1181(($l3 + 80) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, $l2);
$t142 = $l3 + 84; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$l8 = unpack('V', $__astroCompiler_M, $t142)[1];
$l5 = 10;
} while (false);
$t143 = $l2 + 352; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l4 = unpack('V', $__astroCompiler_M, $t143)[1];
C1075::f1075(($l3 + 72) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l2);
$t144 = $l3 + 240; $t145 = 7; if ($t144 < 0 || $t144 + 1 > $__astroCompiler_N) __oob($t144);
$__astroCompiler_M[$t144] = chr($t145 & 255);
$t146 = $l3 + 236; $t147 = $l8; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 232; $t149 = $l5; if ($t148 < 0 || $t148 + 1 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255);
$t150 = $l3 + 76; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l3 + 244; $t152 = unpack('V', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
$__astroCompiler_M[$t151] = chr($t152 & 255); $__astroCompiler_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroCompiler_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroCompiler_M[$t151 + 3] = chr(($t152 >> 24) & 255);
C1141::f1141(($l3 + 272) & 0xFFFFFFFF, $l4, ($l3 + 232) & 0xFFFFFFFF);
$l5 = 0;
C1414::f1414(($l3 + 64) & 0xFFFFFFFF, 24, 0, 0, ($l3 + 272) & 0xFFFFFFFF, $l2);
$t153 = $l3 + 68; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l4 = unpack('V', $__astroCompiler_M, $t153)[1];
C1069::f1069(($l3 + 56) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF, $l2);
$t154 = $l3 + 60; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$l8 = unpack('V', $__astroCompiler_M, $t154)[1];
C3009::f3009(($l3 + 48) & 0xFFFFFFFF, 15, $l4, $l7, $l2);
$t155 = $l2 + 352; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$t156 = $l3 + 48; if ($t156 < 0 || $t156 + 1 > $__astroCompiler_N) __oob($t156);
$t157 = $l3 + 52; if ($t157 < 0 || $t157 + 4 > $__astroCompiler_N) __oob($t157);
C1394::f1394(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t155)[1], 0, 0, 0, $l8, ord($__astroCompiler_M[$t156]), unpack('V', $__astroCompiler_M, $t157)[1]);
$t158 = $l2 + 352; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = $l3 + 44; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
C1395::f1395(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t158)[1], 0, 0, 12, unpack('V', $__astroCompiler_M, $t159)[1]);
$t160 = $l3 + 36; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$l11 = unpack('V', $__astroCompiler_M, $t160)[1];
$l7 = 255;
$t161 = $l2 + 219; if ($t161 < 0 || $t161 + 1 > $__astroCompiler_N) __oob($t161);
$t162 = ord($__astroCompiler_M[$t161]);
if ($t162) { break 5; }
do {
$t163 = $l10;
if ($t163) { break 1; }
$l4 = 1;
break 7;
} while (false);
$t164 = $l9; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t164)[1]) + 8) & 0xFFFFFFFF);
$t165 = $l3 + 28; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l8 = ((unpack('V', $__astroCompiler_M, $t165)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t166 = $l3 + 24; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l4 = unpack('V', $__astroCompiler_M, $t166)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t167 = ($l8 === 0);
if ($t167) { break 6; }
do {
do {
do {
$t168 = $l4; if ($t168 < 0 || $t168 + 1 > $__astroCompiler_N) __oob($t168);
$t169 = ord($__astroCompiler_M[$t168]);
if ($t169 === 0) { break 3; } elseif ($t169 === 1) { break 2; } elseif ($t169 === 2) { break 1; } else { break 2; }
} while (false);
$t170 = (($l4 + 4) & 0xFFFFFFFF); if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$t171 = (unpack('V', $__astroCompiler_M, $t170)[1]) + 50; if ($t171 < 0 || $t171 + 1 > $__astroCompiler_N) __oob($t171);
$t172 = ord($__astroCompiler_M[$t171]);
if ($t172) { break 2; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l4 = 0;
$t173 = $l2 + 352; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$l8 = unpack('V', $__astroCompiler_M, $t173)[1];
C2471::f2471(($l3 + 16) & 0xFFFFFFFF, $l8, 0, 0);
$t174 = $l3 + 20; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = C2657::f2657(($l3 + 184) & 0xFFFFFFFF, 27, unpack('V', $__astroCompiler_M, $t174)[1], $l2);
C1395::f1395(($l3 + 8) & 0xFFFFFFFF, $l8, 0, 0, 12, $t175);
$t176 = $l2 + 352; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$t177 = $l3 + 12; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
C1155::f1155(($l3 + 232) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t176)[1], 6, unpack('V', $__astroCompiler_M, $t177)[1]);
$t178 = C3442::f3442(($l2 + 224) & 0xFFFFFFFF, 16);
$l8 = $t178;
$t179 = $l2 + 352; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
C2758::f2758($l3, unpack('V', $__astroCompiler_M, $t179)[1], ($l3 + 232) & 0xFFFFFFFF, $l8);
$t180 = $l3 + 4; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$l5 = unpack('V', $__astroCompiler_M, $t180)[1];
$l7 = 0;
break 6;
} while (false);
$t181 = $l3 + 128; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$t182 = ((unpack('V', $__astroCompiler_M, $t181)[1]) === 0);
if ($t182) { break 6; }
$t183 = $l3 + 149; if ($t183 < 0 || $t183 + 1 > $__astroCompiler_N) __oob($t183);
$l8 = ord($__astroCompiler_M[$t183]);
$t184 = $l3 + 144; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
$l9 = unpack('V', $__astroCompiler_M, $t184)[1];
$t185 = $l3 + 136; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$l12 = unpack('P', $__astroCompiler_M, $t185)[1];
$t186 = $l3 + 132; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$l4 = unpack('V', $__astroCompiler_M, $t186)[1];
$t187 = $l3 + 128; if ($t187 < 0 || $t187 + 4 > $__astroCompiler_N) __oob($t187);
$t188 = $l3 + 160; $t189 = unpack('V', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l3 + 120; if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
$t191 = $l3 + 152; $t192 = unpack('P', $__astroCompiler_M, $t190)[1]; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
__st64($__astroCompiler_M, $t191, $t192);
$t193 = ($l4 === 0);
if ($t193) { break 3; }
do {
$t194 = $l1 + 32; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = unpack('V', $__astroCompiler_M, $t194)[1];
if ($t195) { break 1; }
$t196 = $l1 + 48; $t197 = $l9; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l1 + 44; $t199 = 4294967295; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l1 + 36; $t201 = $l12; if ($t200 < 0 || $t200 + 8 > $__astroCompiler_N) __oob($t200);
__st64($__astroCompiler_M, $t200, $t201);
$t202 = $l1 + 32; $t203 = $l4; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l1 + 24; $t205 = 0; if ($t204 < 0 || $t204 + 8 > $__astroCompiler_N) __oob($t204);
__st64($__astroCompiler_M, $t204, $t205);
} while (false);
do {
do {
do {
$t206 = $l8 & 1;
if ($t206) { break 1; }
$t207 = $l2 + 340; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$l4 = unpack('V', $__astroCompiler_M, $t207)[1];
$t208 = $l4; if ($t208 < 0 || $t208 + 2 > $__astroCompiler_N) __oob($t208);
$l8 = (ord($__astroCompiler_M[$t208]) | (ord($__astroCompiler_M[$t208 + 1]) << 8));
$t209 = ($l8 + 4294967134) & 0xFFFFFFFF;
if ($t209 === 0) { break 2; } elseif ($t209 === 1) { break 3; } elseif ($t209 === 2) { break 3; } elseif ($t209 === 3) { break 3; } elseif ($t209 === 4) { break 2; } else { break 3; }
} while (false);
C3010::f3010($l1, ($l3 + 120) & 0xFFFFFFFF, $l2);
break 9;
} while (false);
$t210 = $l4 + 4; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l3 + 236; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 232; $t214 = $l8; if ($t213 < 0 || $t213 + 2 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255);
$t215 = C2853::f2853(($l3 + 232) & 0xFFFFFFFF);
$l1 = $t215;
} while (false);
C3011::f3011(($l3 + 232) & 0xFFFFFFFF, ($l0 + 64) & 0xFFFFFFFF, $l1);
$t216 = C1323::f1323(($l3 + 232) & 0xFFFFFFFF);
C3012::f3012($t216, ($l3 + 152) & 0xFFFFFFFF);
C899::f899(($l3 + 152) & 0xFFFFFFFF);
break 7;
} while (false);
C7241::f7241();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11812::f11812(1096680, 28, 1096708);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1101040, 389, 1101236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
do {
do {
do {
do {
$t217 = $l6 & 1;
if ($t217) { break 1; }
$t218 = $l2 + 340; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$l8 = unpack('V', $__astroCompiler_M, $t218)[1];
$t219 = $l8; if ($t219 < 0 || $t219 + 2 > $__astroCompiler_N) __oob($t219);
$l2 = (ord($__astroCompiler_M[$t219]) | (ord($__astroCompiler_M[$t219 + 1]) << 8));
$t220 = ($l2 + 4294967134) & 0xFFFFFFFF;
if ($t220 === 0) { break 2; } elseif ($t220 === 1) { break 3; } elseif ($t220 === 2) { break 3; } elseif ($t220 === 3) { break 3; } elseif ($t220 === 4) { break 2; } else { break 3; }
} while (false);
$t221 = $l3 + 208; $t222 = 0; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l3 + 200; $t224 = 17179869184; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
__st64($__astroCompiler_M, $t223, $t224);
C3010::f3010($l1, ($l3 + 152) & 0xFFFFFFFF, $l2);
break 3;
} while (false);
$t225 = $l8 + 4; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = $l3 + 236; $t227 = unpack('V', $__astroCompiler_M, $t225)[1]; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$__astroCompiler_M[$t226] = chr($t227 & 255); $__astroCompiler_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroCompiler_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroCompiler_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l3 + 232; $t229 = $l2; if ($t228 < 0 || $t228 + 2 > $__astroCompiler_N) __oob($t228);
$__astroCompiler_M[$t228] = chr($t229 & 255); $__astroCompiler_M[$t228 + 1] = chr(($t229 >> 8) & 255);
$t230 = C2853::f2853(($l3 + 232) & 0xFFFFFFFF);
$l1 = $t230;
} while (false);
C2642::f2642(($l3 + 200) & 0xFFFFFFFF, 6, $l11);
C3011::f3011(($l3 + 232) & 0xFFFFFFFF, ($l0 + 64) & 0xFFFFFFFF, $l1);
$t231 = C1323::f1323(($l3 + 232) & 0xFFFFFFFF);
C3012::f3012($t231, ($l3 + 200) & 0xFFFFFFFF);
$l8 = 0;
do {
$t232 = ($l4 === 0);
if ($t232) { break 1; }
$t233 = $l3 + 196; if ($t233 < 0 || $t233 + 4 > $__astroCompiler_N) __oob($t233);
$t234 = $l3 + 240; $t235 = unpack('V', $__astroCompiler_M, $t233)[1]; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$__astroCompiler_M[$t234] = chr($t235 & 255); $__astroCompiler_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroCompiler_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroCompiler_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l3 + 188; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
$t237 = $l3 + 232; $t238 = unpack('P', $__astroCompiler_M, $t236)[1]; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
__st64($__astroCompiler_M, $t237, $t238);
$l8 = $l10;
} while (false);
$t239 = $l3 + 224; if ($t239 < 0 || $t239 + 8 > $__astroCompiler_N) __oob($t239);
$t240 = $l0 + 100; $t241 = unpack('P', $__astroCompiler_M, $t239)[1]; if ($t240 < 0 || $t240 + 8 > $__astroCompiler_N) __oob($t240);
__st64($__astroCompiler_M, $t240, $t241);
$t242 = $l3 + 216; if ($t242 < 0 || $t242 + 8 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 92; $t244 = unpack('P', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
__st64($__astroCompiler_M, $t243, $t244);
$t245 = $l0 + 108; $t246 = $l8; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$t247 = $l3 + 232; if ($t247 < 0 || $t247 + 8 > $__astroCompiler_N) __oob($t247);
$t248 = $l0 + 112; $t249 = unpack('P', $__astroCompiler_M, $t247)[1]; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
__st64($__astroCompiler_M, $t248, $t249);
$t250 = $l3 + 240; if ($t250 < 0 || $t250 + 4 > $__astroCompiler_N) __oob($t250);
$t251 = $l0 + 120; $t252 = unpack('V', $__astroCompiler_M, $t250)[1]; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$__astroCompiler_M[$t251] = chr($t252 & 255); $__astroCompiler_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroCompiler_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroCompiler_M[$t251 + 3] = chr(($t252 >> 24) & 255);
} while (false);
do {
$t253 = $l4;
if ($t253) { break 1; }
$t254 = $l9; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
C2730::f2730(((unpack('V', $__astroCompiler_M, $t254)[1]) + 8) & 0xFFFFFFFF, 0, $l7, $l5);
} while (false);
C899::f899(($l3 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
C899::f899(($l3 + 120) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 288) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
