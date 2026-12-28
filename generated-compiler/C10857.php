<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10857 {
public static function f10857($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroCompiler_G0 - 256) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C10856::f10856(($l2 + 56) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 4294967294);
if ($t6) { break 1; }
$l4 = ((($l2 + 56) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
$t7 = $l2 + 72; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) !== 255);
if ($t8) { break 1; }
$t9 = $l1 + 5; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 28; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 24; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 20; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 48; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('P', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 40; $t23 = $l9; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$l5 = ($l9 & 0xFFFFFFFF);
C10853::f10853(($l2 + 176) & 0xFFFFFFFF, $l1, ($l5 & 255) ? 7 : 6);
$t24 = $l2 + 176; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
__copy($__astroCompiler_M, ($l2 + 136) & 0xFFFFFFFF, ((($l2 + 176) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t25 = ($l3 !== 4294967294);
if ($t25) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t26 = $l0; $t27 = 4294967294; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 11;
} while (false);
$t28 = $l2 + 216; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l6 = unpack('V', $__astroCompiler_M, $t28)[1];
__copy($__astroCompiler_M, ($l2 + 96) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t29 = $l2 + 132; $t30 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 92; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C10851::f10851(($l2 + 176) & 0xFFFFFFFF, $l1, 0);
$t33 = $l2 + 180; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l3 = ord($__astroCompiler_M[$t33]);
do {
$t34 = $l2 + 176; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l6 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l6 === 4294967294);
if ($t35) { break 1; }
$t36 = $l2 + 204; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 32; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l2 + 197; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 25; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l2 + 189; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 17; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l2 + 181; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 9; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0 + 8; $t49 = $l3; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l0 + 4; $t51 = $l6; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = 4294967294; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 10;
} while (false);
C10856::f10856(($l2 + 176) & 0xFFFFFFFF, $l1);
$t54 = $l2 + 180; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l2 + 136; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l2 + 188; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 144; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
do {
$t60 = $l2 + 176; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l6 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = ($l6 === 4294967294);
if ($t61) { break 1; }
$t62 = $l2 + 204; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 32; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l2 + 196; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 24; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l2 + 144; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
$t69 = $l0 + 16; $t70 = unpack('P', $__astroCompiler_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroCompiler_N) __oob($t69);
__st64($__astroCompiler_M, $t69, $t70);
$t71 = $l2 + 136; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 8; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l0 + 4; $t75 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = 4294967294; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
break 10;
} while (false);
$t78 = $l2 + 144; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = $l2 + 184; $t80 = unpack('V', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 136; if ($t81 < 0 || $t81 + 8 > $__astroCompiler_N) __oob($t81);
$t82 = $l2 + 176; $t83 = unpack('P', $__astroCompiler_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
C9487::f9487(($l2 + 176) & 0xFFFFFFFF);
do {
$t84 = $l5 & 255;
if ($t84) { break 1; }
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t85 = $l2 + 8; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l0 + 32; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l0; $t89 = 120259084286; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
break 10;
} while (false);
$t90 = $l1 + 5; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$l6 = ord($__astroCompiler_M[$t90]);
$t91 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$l5 = unpack('V', $__astroCompiler_M, $t91)[1];
$t92 = $l5 + 28; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l7 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l5 + 24; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l8 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l5 + 20; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l5 = unpack('V', $__astroCompiler_M, $t94)[1];
C10851::f10851(($l2 + 220) & 0xFFFFFFFF, $l1, 0);
do {
$t95 = $l2 + 220; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = ((unpack('V', $__astroCompiler_M, $t95)[1]) === 4294967294);
if ($t96) { break 1; }
$t97 = $l1 + 5; $t98 = $l6; if ($t97 < 0 || $t97 + 1 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255);
$t99 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l6 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l6 + 28; $t101 = $l7; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l6 + 24; $t103 = $l8; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l6 + 20; $t105 = $l5; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
} while (false);
do {
do {
$t106 = $l2 + 220; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$t107 = ((unpack('V', $__astroCompiler_M, $t106)[1]) === 4294967294);
if ($t107) { break 1; }
$t108 = ($l3 === 255);
if ($t108) { break 6; }
$t109 = $l2 + 176; $t110 = $l3; if ($t109 < 0 || $t109 + 1 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255);
$t111 = C730::f730(($l2 + 176) & 0xFFFFFFFF);
$l1 = $t111;
$t112 = $l4 + 8; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l0 + 56; $t114 = unpack('V', $__astroCompiler_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l4; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
$t116 = $l0 + 48; $t117 = unpack('P', $__astroCompiler_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroCompiler_N) __oob($t116);
__st64($__astroCompiler_M, $t116, $t117);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 44);
$t118 = $l0 + 60; $t119 = $l1 & 255; if ($t118 < 0 || $t118 + 1 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255);
$t120 = $l0; $t121 = 15; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
break 2;
} while (false);
$t122 = ($l3 === 255);
if ($t122) { break 6; }
$t123 = $l2 + 224; if ($t123 < 0 || $t123 + 1 > $__astroCompiler_N) __oob($t123);
$l5 = ord($__astroCompiler_M[$t123]);
$t124 = (($l5 & 255) === 255);
if ($t124) { break 7; }
do {
do {
do {
do {
do {
$t125 = $l3;
if ($t125 === 0) { break 13; } elseif ($t125 === 1) { break 4; } elseif ($t125 === 2) { break 1; } elseif ($t125 === 3) { break 2; } elseif ($t125 === 4) { break 3; } else { break 13; }
} while (false);
$t126 = (((($l5 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t126) { break 12; }
break 4;
} while (false);
$t127 = (($l5 & 255) <= 2);
if ($t127) { break 11; }
break 3;
} while (false);
$t128 = (($l5 & 255) > 2);
if ($t128) { break 2; }
break 10;
} while (false);
$t129 = (((($l5 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t129) { break 9; }
} while (false);
C10853::f10853(($l2 + 176) & 0xFFFFFFFF, $l1, 7);
$t130 = $l2 + 176; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l1 = unpack('V', $__astroCompiler_M, $t130)[1];
__copy($__astroCompiler_M, ($l2 + 136) & 0xFFFFFFFF, ((($l2 + 176) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t131 = ($l1 !== 4294967294);
if ($t131) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t132 = $l0; $t133 = 4294967294; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
break 10;
} while (false);
$t134 = $l2 + 216; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$l6 = unpack('V', $__astroCompiler_M, $t134)[1];
__copy($__astroCompiler_M, ($l0 + 48) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t135 = $l4 + 8; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$t136 = $l0 + 96; $t137 = unpack('V', $__astroCompiler_M, $t135)[1]; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l4; if ($t138 < 0 || $t138 + 8 > $__astroCompiler_N) __oob($t138);
$t139 = $l0 + 88; $t140 = unpack('P', $__astroCompiler_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__st64($__astroCompiler_M, $t139, $t140);
__copy($__astroCompiler_M, $l0, ($l2 + 92) & 0xFFFFFFFF, 44);
$t141 = $l0 + 101; $t142 = $l5; if ($t141 < 0 || $t141 + 1 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255);
$t143 = $l0 + 100; $t144 = $l3; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255);
$t145 = $l0 + 84; $t146 = $l6; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l0 + 44; $t148 = $l1; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
} while (false);
C7435::f7435(($l2 + 220) & 0xFFFFFFFF);
break 11;
} while (false);
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t149 = $l2 + 24; if ($t149 < 0 || $t149 + 8 > $__astroCompiler_N) __oob($t149);
$t150 = $l0 + 32; $t151 = unpack('P', $__astroCompiler_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
__st64($__astroCompiler_M, $t150, $t151);
$t152 = $l0; $t153 = 120259084286; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
__st64($__astroCompiler_M, $t152, $t153);
C9487::f9487($l4);
break 10;
} while (false);
C9486::f9486(($l2 + 56) & 0xFFFFFFFF);
$t154 = C7580::f7580($l1);
$t155 = ($t154 === 0);
if ($t155) { continue 1; }
break;
}
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t156 = $l2 + 32; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l0 + 32; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
$t159 = $l0; $t160 = 120259084286; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
break 8;
} while (false);
C11809::f11809(1215332);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1215300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1215316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t161 = $l2 + 16; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 32; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
$t164 = $l0; $t165 = 120259084286; if ($t164 < 0 || $t164 + 8 > $__astroCompiler_N) __oob($t164);
__st64($__astroCompiler_M, $t164, $t165);
} while (false);
C9377::f9377(($l2 + 92) & 0xFFFFFFFF);
C9487::f9487($l4);
C7435::f7435(($l2 + 220) & 0xFFFFFFFF);
break 3;
} while (false);
C9377::f9377(($l2 + 92) & 0xFFFFFFFF);
} while (false);
C9487::f9487(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 256) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
