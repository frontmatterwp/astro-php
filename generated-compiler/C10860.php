<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10860 {
public static function f10860($l0, $l1) {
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
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 352) & 0xFFFFFFFF;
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
C10859::f10859(($l2 + 56) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 56; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) !== 4294967294);
if ($t6) { break 1; }
$l4 = ($l2 + 60) & 0xFFFFFFFF;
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
$l10 = unpack('P', $__astroCompiler_M, $t21)[1];
$t22 = $l2 + 40; $t23 = $l10; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$l3 = 7;
do {
$l5 = ($l10 & 0xFFFFFFFF);
$t24 = $l5 & 255;
if ($t24) { break 1; }
$t25 = $l2 + 41; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l3 = ((__shru64(6618544603136, ((((ord($__astroCompiler_M[$t25])) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
C10853::f10853(($l2 + 216) & 0xFFFFFFFF, $l1, $l3);
$t26 = $l2 + 216; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
__copy($__astroCompiler_M, ($l2 + 136) & 0xFFFFFFFF, ((($l2 + 216) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t27 = ($l3 !== 4294967294);
if ($t27) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t28 = $l0; $t29 = 4294967294; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 11;
} while (false);
$t30 = $l2 + 256; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
__copy($__astroCompiler_M, ((($l2 + 92) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 36);
$t31 = $l2 + 132; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 92; $t34 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C10851::f10851(($l2 + 216) & 0xFFFFFFFF, $l1, 0);
$t35 = $l2 + 220; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l3 = ord($__astroCompiler_M[$t35]);
do {
$t36 = $l2 + 216; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l6 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l6 === 4294967294);
if ($t37) { break 1; }
$t38 = $l2 + 244; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 32; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l2 + 237; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 25; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l2 + 229; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 17; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l2 + 221; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l0 + 9; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0 + 8; $t51 = $l3; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l0 + 4; $t53 = $l6; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0; $t55 = 4294967294; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 10;
} while (false);
C10859::f10859(($l2 + 216) & 0xFFFFFFFF, $l1);
$t56 = $l2 + 220; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l2 + 136; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l2 + 228; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l2 + 144; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
do {
$t62 = $l2 + 216; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l6 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l6 === 4294967294);
if ($t63) { break 1; }
$t64 = $l2 + 244; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 32; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l2 + 236; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 24; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l2 + 144; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 16; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l2 + 136; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 8; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l0 + 4; $t77 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0; $t79 = 4294967294; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 10;
} while (false);
$t80 = $l2 + 144; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l2 + 224; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 136; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l2 + 216; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
C9487::f9487(($l2 + 216) & 0xFFFFFFFF);
$l6 = 7;
do {
do {
do {
$l7 = $l5 & 255;
$t86 = $l7;
if ($t86) { break 1; }
$l6 = 0;
do {
$t87 = $l2 + 41; if ($t87 < 0 || $t87 + 1 > $__astroCompiler_N) __oob($t87);
$t88 = ord($__astroCompiler_M[$t87]);
if ($t88 === 0) { break 2; } elseif ($t88 === 1) { break 2; } elseif ($t88 === 2) { break 2; } elseif ($t88 === 3) { break 2; } elseif ($t88 === 4) { break 1; } elseif ($t88 === 5) { break 3; } else { break 2; }
} while (false);
$l6 = 5;
} while (false);
$t89 = $l7;
if ($t89) { break 2; }
$t90 = $l2 + 92; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l7 = unpack('V', $__astroCompiler_M, $t90)[1];
$l7 = ((__s32($l7) > __s32(5))) ? (($l7 + 4294967290) & 0xFFFFFFFF) : 7;
$t91 = ($l7 === 7);
if ($t91) { break 2; }
$t92 = ($l6 === $l7);
if ($t92) { break 2; }
} while (false);
C7511::f7511(($l2 + 16) & 0xFFFFFFFF, $l1);
$t93 = $l2 + 16; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 32; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l0; $t97 = 120259084286; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
break 10;
} while (false);
$t98 = $l1 + 5; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$l7 = ord($__astroCompiler_M[$t98]);
$t99 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l6 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l6 + 28; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l8 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = $l6 + 24; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l9 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = $l6 + 20; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$l6 = unpack('V', $__astroCompiler_M, $t102)[1];
C10851::f10851(($l2 + 316) & 0xFFFFFFFF, $l1, 0);
do {
$t103 = $l2 + 316; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = ((unpack('V', $__astroCompiler_M, $t103)[1]) === 4294967294);
if ($t104) { break 1; }
$t105 = $l1 + 5; $t106 = $l7; if ($t105 < 0 || $t105 + 1 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255);
$t107 = $l1; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l7 = unpack('V', $__astroCompiler_M, $t107)[1];
$t108 = $l7 + 28; $t109 = $l8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l7 + 24; $t111 = $l9; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l7 + 20; $t113 = $l6; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
} while (false);
do {
do {
$t114 = $l2 + 316; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = ((unpack('V', $__astroCompiler_M, $t114)[1]) === 4294967294);
if ($t115) { break 1; }
$t116 = ($l3 === 255);
if ($t116) { break 6; }
$t117 = $l2 + 216; $t118 = $l3; if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255);
$t119 = C730::f730(($l2 + 216) & 0xFFFFFFFF);
$l1 = $t119;
$t120 = $l4 + 8; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 56; $t122 = unpack('V', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l4; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 48; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 44);
$t126 = $l0 + 60; $t127 = $l1 & 255; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255);
$t128 = $l0; $t129 = 15; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
break 2;
} while (false);
$t130 = ($l3 === 255);
if ($t130) { break 6; }
$t131 = $l2 + 320; if ($t131 < 0 || $t131 + 1 > $__astroCompiler_N) __oob($t131);
$l6 = ord($__astroCompiler_M[$t131]);
$t132 = (($l6 & 255) === 255);
if ($t132) { break 7; }
do {
do {
do {
do {
do {
$t133 = $l3;
if ($t133 === 0) { break 13; } elseif ($t133 === 1) { break 4; } elseif ($t133 === 2) { break 1; } elseif ($t133 === 3) { break 2; } elseif ($t133 === 4) { break 3; } else { break 13; }
} while (false);
$t134 = (((($l6 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t134) { break 12; }
break 4;
} while (false);
$t135 = (($l6 & 255) <= 2);
if ($t135) { break 11; }
break 3;
} while (false);
$t136 = (($l6 & 255) > 2);
if ($t136) { break 2; }
break 10;
} while (false);
$t137 = (((($l6 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t137) { break 9; }
} while (false);
$l7 = 7;
do {
$t138 = $l5 & 255;
if ($t138) { break 1; }
$t139 = $l2 + 41; if ($t139 < 0 || $t139 + 1 > $__astroCompiler_N) __oob($t139);
$l7 = ((__shru64(6618544603136, ((((ord($__astroCompiler_M[$t139])) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
C10853::f10853(($l2 + 216) & 0xFFFFFFFF, $l1, $l7);
$t140 = $l2 + 216; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l7 = unpack('V', $__astroCompiler_M, $t140)[1];
__copy($__astroCompiler_M, ($l2 + 180) & 0xFFFFFFFF, ((($l2 + 216) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t141 = ($l7 !== 4294967294);
if ($t141) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, 36);
$t142 = $l0; $t143 = 4294967294; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$__astroCompiler_M[$t142] = chr($t143 & 255); $__astroCompiler_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroCompiler_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroCompiler_M[$t142 + 3] = chr(($t143 >> 24) & 255);
break 10;
} while (false);
$t144 = $l2 + 256; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$l8 = unpack('V', $__astroCompiler_M, $t144)[1];
__copy($__astroCompiler_M, ((($l2 + 136) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, 36);
$t145 = $l2 + 176; $t146 = $l8; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l2 + 136; $t148 = $l7; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$__astroCompiler_M[$t147] = chr($t148 & 255); $__astroCompiler_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroCompiler_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroCompiler_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$l8 = 7;
do {
$l5 = $l5 & 255;
$t149 = $l5;
if ($t149) { break 1; }
$t150 = $l2 + 41; if ($t150 < 0 || $t150 + 1 > $__astroCompiler_N) __oob($t150);
$l8 = ((__shru64(6618544603136, ((((ord($__astroCompiler_M[$t150])) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
do {
$t151 = $l5;
if ($t151) { break 1; }
$l5 = ((__s32($l7) > __s32(5))) ? (($l7 + 4294967290) & 0xFFFFFFFF) : 7;
$t152 = ($l5 === 7);
if ($t152) { break 1; }
$t153 = (($l8 & 255) === ($l5 & 255));
if ($t153) { break 1; }
C7511::f7511($l2, $l1);
$t154 = $l2; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
$t155 = $l0 + 32; $t156 = unpack('P', $__astroCompiler_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
__st64($__astroCompiler_M, $t155, $t156);
$t157 = $l0; $t158 = 120259084286; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
C9377::f9377(($l2 + 136) & 0xFFFFFFFF);
break 10;
} while (false);
$t159 = $l4 + 8; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = $l2 + 312; $t161 = unpack('V', $__astroCompiler_M, $t159)[1]; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
$__astroCompiler_M[$t160] = chr($t161 & 255); $__astroCompiler_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroCompiler_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroCompiler_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l4; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
$t163 = $l2 + 304; $t164 = unpack('P', $__astroCompiler_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroCompiler_N) __oob($t163);
__st64($__astroCompiler_M, $t163, $t164);
__copy($__astroCompiler_M, ($l2 + 216) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, 44);
__copy($__astroCompiler_M, ((($l2 + 216) & 0xFFFFFFFF) + 44) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 44);
__copy($__astroCompiler_M, $l0, ($l2 + 216) & 0xFFFFFFFF, 100);
$t165 = $l0 + 101; $t166 = $l6; if ($t165 < 0 || $t165 + 1 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255);
$t167 = $l0 + 100; $t168 = $l3; if ($t167 < 0 || $t167 + 1 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255);
} while (false);
C7435::f7435(($l2 + 316) & 0xFFFFFFFF);
break 11;
} while (false);
C7511::f7511(($l2 + 24) & 0xFFFFFFFF, $l1);
$t169 = $l2 + 24; if ($t169 < 0 || $t169 + 8 > $__astroCompiler_N) __oob($t169);
$t170 = $l0 + 32; $t171 = unpack('P', $__astroCompiler_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
__st64($__astroCompiler_M, $t170, $t171);
$t172 = $l0; $t173 = 120259084286; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
C9487::f9487($l4);
break 10;
} while (false);
C9486::f9486(($l2 + 56) & 0xFFFFFFFF);
$t174 = C7580::f7580($l1);
$t175 = ($t174 === 0);
if ($t175) { continue 1; }
break;
}
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t176 = $l2 + 32; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 32; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
$t179 = $l0; $t180 = 120259084286; if ($t179 < 0 || $t179 + 8 > $__astroCompiler_N) __oob($t179);
__st64($__astroCompiler_M, $t179, $t180);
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
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t181 = $l2 + 8; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
$t182 = $l0 + 32; $t183 = unpack('P', $__astroCompiler_M, $t181)[1]; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
__st64($__astroCompiler_M, $t182, $t183);
$t184 = $l0; $t185 = 120259084286; if ($t184 < 0 || $t184 + 8 > $__astroCompiler_N) __oob($t184);
__st64($__astroCompiler_M, $t184, $t185);
} while (false);
C9377::f9377(($l2 + 92) & 0xFFFFFFFF);
C9487::f9487(($l2 + 40) & 0xFFFFFFFF);
C7435::f7435(($l2 + 316) & 0xFFFFFFFF);
break 3;
} while (false);
C9377::f9377(($l2 + 92) & 0xFFFFFFFF);
} while (false);
C9487::f9487(($l2 + 40) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 352) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
