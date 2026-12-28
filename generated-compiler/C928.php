<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C928 {
public static function f928($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 496) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C767::f767(($l3 + 16) & 0xFFFFFFFF, 1);
$t0 = $l2 + 124; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 128; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
__copy($__astroCompiler_M, ($l3 + 360) & 0xFFFFFFFF, $l2, 136);
C10439::f10439(($l3 + 28) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF);
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = ((unpack('V', $__astroCompiler_M, $t2)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t3 = $l1 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t4 = ($l6 === 0);
if ($t4) { break 1; }
C8874::f8874(($l3 + 360) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF, 1086416, 2);
$t5 = $l3 + 360; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l2 === 4294967294);
if ($t6) { break 2; }
$t7 = $l3 + 388; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 28; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 380; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 20; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 372; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 12; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 364; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 4; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
break 3;
} while (false);
do {
$t19 = $l1 + 93; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 2);
if ($t20) { break 1; }
C1196::f1196(($l3 + 360) & 0xFFFFFFFF, 1084444);
$t21 = 0 + 1079824; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l3 + 264; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = 0 + 1079832; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l3 + 272; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l3 + 368; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 288; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l3 + 360; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 280; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
C10513::f10513(($l3 + 360) & 0xFFFFFFFF, ($l1 + 60) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF, $l4, $l5, ($l3 + 264) & 0xFFFFFFFF, ($l1 + 108) & 0xFFFFFFFF);
$l2 = ($l3 + 164) & 0xFFFFFFFF;
C252::f252($l2);
__copy($__astroCompiler_M, $l2, ($l3 + 360) & 0xFFFFFFFF, 48);
C80::f80(($l3 + 360) & 0xFFFFFFFF, $l1, ($l3 + 28) & 0xFFFFFFFF);
do {
$t33 = $l3 + 360; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l2 === 4294967294);
if ($t34) { break 1; }
$t35 = $l3 + 388; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 28; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 380; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 20; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l3 + 372; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 12; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l3 + 364; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 4; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
break 9;
} while (false);
C8876::f8876(($l3 + 360) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
do {
$t47 = $l3 + 360; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l2 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = ($l2 === 4294967294);
if ($t48) { break 1; }
$t49 = $l3 + 388; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 28; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 380; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 20; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l3 + 372; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 12; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l3 + 364; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 4; $t60 = unpack('P', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
__st64($__astroCompiler_M, $t59, $t60);
break 9;
} while (false);
$t61 = $l3 + 220; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l3 + 304; $t63 = unpack('V', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 212; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l3 + 296; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l3 + 164; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l2 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = ($l2 === 4294967295);
if ($t68) { break 4; }
$t69 = $l3 + 312; $t70 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
__copy($__astroCompiler_M, ($l3 + 316) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 44);
$t71 = $l3 + 344; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = ((unpack('V', $__astroCompiler_M, $t71)[1]) === 0);
if ($t72) { break 5; }
$t73 = $l3 + 340; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l2 = unpack('V', $__astroCompiler_M, $t73)[1];
C1196::f1196(($l3 + 360) & 0xFFFFFFFF, 1084444);
$t74 = $l3 + 360; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$l8 = unpack('P', $__astroCompiler_M, $t74)[1];
$t75 = $l3 + 368; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
$l9 = unpack('P', $__astroCompiler_M, $t75)[1];
$t76 = $l2; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$l10 = unpack('P', $__astroCompiler_M, $t76)[1];
$t77 = 0 + 1079824; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l2; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l2 + 8; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
$l11 = unpack('P', $__astroCompiler_M, $t80)[1];
$t81 = 0 + 1079832; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 8; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l2 + 24; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$l12 = unpack('P', $__astroCompiler_M, $t84)[1];
$t85 = $l2 + 24; $t86 = $l9; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l2 + 16; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$l9 = unpack('P', $__astroCompiler_M, $t87)[1];
$t88 = $l2 + 16; $t89 = $l8; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 360; $t91 = $l10; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l3 + 368; $t93 = $l11; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l3 + 376; $t95 = $l9; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 384; $t97 = $l12; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l3 + 16; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
$t99 = $l3 + 436; $t100 = unpack('P', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__st64($__astroCompiler_M, $t99, $t100);
$t101 = $l3 + 24; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$t102 = $l3 + 444; $t103 = unpack('V', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 288; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
$t105 = $l3 + 416; $t106 = unpack('P', $__astroCompiler_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
$t107 = $l3 + 280; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
$t108 = $l3 + 408; $t109 = unpack('P', $__astroCompiler_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
__st64($__astroCompiler_M, $t108, $t109);
$t110 = $l3 + 272; if ($t110 < 0 || $t110 + 8 > $__astroCompiler_N) __oob($t110);
$t111 = $l3 + 400; $t112 = unpack('P', $__astroCompiler_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
__st64($__astroCompiler_M, $t111, $t112);
$t113 = $l3 + 264; if ($t113 < 0 || $t113 + 8 > $__astroCompiler_N) __oob($t113);
$t114 = $l3 + 392; $t115 = unpack('P', $__astroCompiler_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
__st64($__astroCompiler_M, $t114, $t115);
$t116 = $l3 + 304; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l3 + 432; $t118 = unpack('V', $__astroCompiler_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 296; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l3 + 424; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
__copy($__astroCompiler_M, $l0, ($l3 + 360) & 0xFFFFFFFF, 88);
C267::f267(($l3 + 312) & 0xFFFFFFFF);
C278::f278(((($l3 + 28) & 0xFFFFFFFF) + 44) & 0xFFFFFFFF);
break 10;
} while (false);
C80::f80(($l3 + 360) & 0xFFFFFFFF, $l1, ($l3 + 28) & 0xFFFFFFFF);
do {
$t122 = $l3 + 360; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l2 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l2 === 4294967294);
if ($t123) { break 1; }
$t124 = $l3 + 388; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 28; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 380; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 20; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l3 + 372; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l0 + 12; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l3 + 364; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l0 + 4; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l0 + 76; $t137 = 4294967295; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0; $t139 = $l2; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
break 9;
} while (false);
C8876::f8876(($l3 + 360) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
do {
$t140 = $l3 + 360; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l2 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = ($l2 === 4294967294);
if ($t141) { break 1; }
$t142 = $l3 + 388; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l0 + 28; $t144 = unpack('V', $__astroCompiler_M, $t142)[1]; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l3 + 380; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
$t146 = $l0 + 20; $t147 = unpack('P', $__astroCompiler_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroCompiler_N) __oob($t146);
__st64($__astroCompiler_M, $t146, $t147);
$t148 = $l3 + 372; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
$t149 = $l0 + 12; $t150 = unpack('P', $__astroCompiler_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
__st64($__astroCompiler_M, $t149, $t150);
$t151 = $l3 + 364; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
$t152 = $l0 + 4; $t153 = unpack('P', $__astroCompiler_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
$t154 = $l0 + 76; $t155 = 4294967295; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l0; $t157 = $l2; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
break 9;
} while (false);
$t158 = $l3 + 220; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 72; $t160 = unpack('V', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 212; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 64; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l3 + 16; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
$t165 = $l0 + 76; $t166 = unpack('P', $__astroCompiler_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
$t167 = $l3 + 24; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 84; $t169 = unpack('V', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l0 + 32; $t171 = 0; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l0; $t173 = 0; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
C278::f278(($l3 + 72) & 0xFFFFFFFF);
C252::f252(($l3 + 164) & 0xFFFFFFFF);
break 9;
} while (false);
C244::f244(($l3 + 8) & 0xFFFFFFFF, $l7);
$t174 = $l3 + 8; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$t175 = $l3 + 12; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
C753::f753(($l3 + 360) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t174)[1], unpack('V', $__astroCompiler_M, $t175)[1]);
do {
$t176 = $l3 + 360; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l2 = unpack('V', $__astroCompiler_M, $t176)[1];
$t177 = ($l2 === 4294967294);
if ($t177) { break 1; }
$t178 = $l3 + 388; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$t179 = $l0 + 28; $t180 = unpack('V', $__astroCompiler_M, $t178)[1]; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l3 + 380; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 20; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l3 + 372; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
$t185 = $l0 + 12; $t186 = unpack('P', $__astroCompiler_M, $t184)[1]; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
__st64($__astroCompiler_M, $t185, $t186);
$t187 = $l3 + 364; if ($t187 < 0 || $t187 + 8 > $__astroCompiler_N) __oob($t187);
$t188 = $l0 + 4; $t189 = unpack('P', $__astroCompiler_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
__st64($__astroCompiler_M, $t188, $t189);
break 2;
} while (false);
C753::f753(($l3 + 360) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF, 1086418, 3);
$t190 = $l3 + 360; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$l2 = unpack('V', $__astroCompiler_M, $t190)[1];
$t191 = ($l2 === 4294967294);
if ($t191) { break 4; }
$t192 = $l3 + 388; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 28; $t194 = unpack('V', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l3 + 380; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 20; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l3 + 372; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 12; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l3 + 364; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 4; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
} while (false);
$t204 = $l0 + 76; $t205 = 4294967295; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l0; $t207 = $l2; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$__astroCompiler_M[$t206] = chr($t207 & 255); $__astroCompiler_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroCompiler_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroCompiler_M[$t206 + 3] = chr(($t207 >> 24) & 255);
C247::f247(($l3 + 28) & 0xFFFFFFFF);
C20::f20(($l3 + 16) & 0xFFFFFFFF);
break 7;
} while (false);
C11809::f11809(1086384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779(0, 0, 1086400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t208 = $l0 + 76; $t209 = 4294967295; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$__astroCompiler_M[$t208] = chr($t209 & 255); $__astroCompiler_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroCompiler_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroCompiler_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l0; $t211 = $l2; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
C929::f929(($l3 + 264) & 0xFFFFFFFF);
} while (false);
C247::f247(($l3 + 28) & 0xFFFFFFFF);
C20::f20(($l3 + 16) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 496) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
