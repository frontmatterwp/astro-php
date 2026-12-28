<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11475 {
public static function f11475($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C11460::f11460(($l2 + 176) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 180; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
$t1 = $l2 + 176; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 === 4294967295);
if ($t2) { break 1; }
$t3 = $l2 + 200; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l0 + 24; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = $l2 + 192; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 16; $t8 = unpack('P', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l2 + 184; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l0 + 4; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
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
do {
do {
do {
do {
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = (($l4 > 1)) ? (($l4 + 4294967294) & 0xFFFFFFFF) : 9;
if ($t17 === 0) { break 2; } elseif ($t17 === 1) { break 16; } elseif ($t17 === 2) { break 16; } elseif ($t17 === 3) { break 16; } elseif ($t17 === 4) { break 16; } elseif ($t17 === 5) { break 16; } elseif ($t17 === 6) { break 3; } elseif ($t17 === 7) { break 4; } elseif ($t17 === 8) { break 16; } elseif ($t17 === 9) { break 1; } else { break 16; }
} while (false);
$t18 = $l4 & 1;
if ($t18) { break 4; }
break 15;
} while (false);
$l5 = ($l3 + 4) & 0xFFFFFFFF;
C244::f244(($l2 + 64) & 0xFFFFFFFF, $l5);
$t19 = $l2 + 64; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 68; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C7513::f7513(($l2 + 56) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, 4, unpack('V', $__astroCompiler_M, $t19)[1], unpack('V', $__astroCompiler_M, $t20)[1]);
$t21 = $l2 + 56; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
$l4 = ($l3) ? $l3 : 1228265;
$t22 = $l2 + 60; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t22)[1]) : 1;
$t23 = C716::f716($l4, $l3, 1228696, 4);
$t24 = $t23;
if ($t24) { break 4; }
$t25 = C716::f716($l4, $l3, 1228700, 3);
$t26 = $t25;
if ($t26) { break 5; }
$t27 = C716::f716($l4, $l3, 1228703, 1);
$t28 = $t27;
if ($t28) { break 6; }
$t29 = C716::f716($l4, $l3, 1228704, 2);
$t30 = $t29;
if ($t30) { break 7; }
$t31 = C716::f716($l4, $l3, 1228643, 2);
$t32 = $t31;
if ($t32) { break 8; }
do {
do {
do {
$t33 = C716::f716($l4, $l3, 1228706, 3);
$t34 = $t33;
if ($t34) { break 1; }
C244::f244(($l2 + 48) & 0xFFFFFFFF, $l5);
$t35 = $l2 + 48; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l2 + 52; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C11421::f11421(($l2 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1], 45);
$t37 = $l2 + 40; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l3 === 0);
if ($t38) { break 2; }
$l6 = 4294967295;
$t39 = $l2 + 44; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l4 = unpack('V', $__astroCompiler_M, $t39)[1];
break 3;
} while (false);
C11471::f11471($l0, $l1, 4294967295, 4294967295);
break 17;
} while (false);
C244::f244(($l2 + 32) & 0xFFFFFFFF, $l5);
$l6 = 1;
$t40 = $l2 + 36; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l2 + 32; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l3 = unpack('V', $__astroCompiler_M, $t41)[1];
} while (false);
C11472::f11472(($l2 + 24) & 0xFFFFFFFF, $l3, $l4);
do {
$t42 = $l2 + 24; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) !== 1);
if ($t43) { break 1; }
C11441::f11441(($l2 + 16) & 0xFFFFFFFF, $l5);
$t44 = $l2 + 16; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('P', $__astroCompiler_M, $t44)[1];
C7511::f7511(($l2 + 8) & 0xFFFFFFFF, $l1);
$t45 = $l2 + 8; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 24; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0 + 4; $t49 = $l7; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0; $t51 = 2; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 16;
} while (false);
$t52 = $l2 + 28; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l3 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l0 + 4; $t54 = $l6; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l0; $t56 = 4294967295; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0 + 8; $t58 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 15;
} while (false);
$t59 = $l3 + 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = ((unpack('V', $__astroCompiler_M, $t59)[1]) !== 43);
if ($t60) { break 13; }
C11435::f11435(($l2 + 176) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 180; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l3 = unpack('V', $__astroCompiler_M, $t61)[1];
do {
$t62 = $l2 + 176; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l4 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l4 === 4294967295);
if ($t63) { break 1; }
$t64 = $l2 + 200; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 24; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l2 + 192; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 16; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l2 + 184; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 8; $t72 = unpack('P', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
__st64($__astroCompiler_M, $t71, $t72);
$t73 = $l0 + 4; $t74 = $l3; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 15;
} while (false);
$t77 = $l3; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = ((unpack('V', $__astroCompiler_M, $t77)[1]) !== 2);
if ($t78) { break 8; }
$l5 = ($l3 + 4) & 0xFFFFFFFF;
C244::f244(($l2 + 112) & 0xFFFFFFFF, $l5);
$t79 = $l2 + 112; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l2 + 116; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
C7513::f7513(($l2 + 104) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, 2, unpack('V', $__astroCompiler_M, $t79)[1], unpack('V', $__astroCompiler_M, $t80)[1]);
$t81 = $l2 + 104; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l3 = unpack('V', $__astroCompiler_M, $t81)[1];
$l4 = ($l3) ? $l3 : 1228265;
$t82 = $l2 + 108; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t82)[1]) : 1;
$t83 = C716::f716($l4, $l3, 1228703, 1);
$t84 = $t83;
if ($t84) { break 9; }
$t85 = C716::f716($l4, $l3, 1228643, 2);
$t86 = $t85;
if ($t86) { break 10; }
C244::f244(($l2 + 96) & 0xFFFFFFFF, $l5);
$t87 = $l2 + 96; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$t88 = $l2 + 100; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
C11472::f11472(($l2 + 88) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t87)[1], unpack('V', $__astroCompiler_M, $t88)[1]);
do {
$t89 = $l2 + 88; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = (((unpack('V', $__astroCompiler_M, $t89)[1]) & 1) === 0);
if ($t90) { break 1; }
C11441::f11441(($l2 + 80) & 0xFFFFFFFF, $l5);
$t91 = $l2 + 80; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$l7 = unpack('P', $__astroCompiler_M, $t91)[1];
C7511::f7511(($l2 + 72) & 0xFFFFFFFF, $l1);
$t92 = $l2 + 72; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 24; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l0 + 4; $t96 = $l7; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0; $t98 = 2; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
break 15;
} while (false);
$t99 = $l2 + 92; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$l3 = unpack('V', $__astroCompiler_M, $t99)[1];
$t100 = $l0; $t101 = 8589934591; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
$t102 = $l0 + 8; $t103 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
break 14;
} while (false);
$t104 = $l3 + 4; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$t105 = ((unpack('V', $__astroCompiler_M, $t104)[1]) === 0);
if ($t105) { break 12; }
$t106 = $l0; $t107 = 4294967295; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 8; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 8; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
break 13;
} while (false);
$t111 = $l3 + 4; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l4 = unpack('V', $__astroCompiler_M, $t111)[1];
$l6 = ($l3 + 8) & 0xFFFFFFFF;
C244::f244(($l2 + 168) & 0xFFFFFFFF, $l6);
$t112 = $l2 + 168; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = $l2 + 172; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
C7513::f7513(($l2 + 160) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, 2, unpack('V', $__astroCompiler_M, $t112)[1], unpack('V', $__astroCompiler_M, $t113)[1]);
$t114 = $l2 + 160; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$l3 = unpack('V', $__astroCompiler_M, $t114)[1];
$l5 = ($l3) ? $l3 : 1228265;
$t115 = $l2 + 164; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l3 = ($l3) ? (unpack('V', $__astroCompiler_M, $t115)[1]) : 1;
$t116 = C716::f716($l5, $l3, 1228703, 1);
$t117 = $t116;
if ($t117) { break 9; }
$t118 = C716::f716($l5, $l3, 1228643, 2);
$t119 = $t118;
if ($t119) { break 10; }
C244::f244(($l2 + 152) & 0xFFFFFFFF, $l6);
$t120 = $l2 + 152; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l2 + 156; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
C11472::f11472(($l2 + 144) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t120)[1], unpack('V', $__astroCompiler_M, $t121)[1]);
do {
$t122 = $l2 + 144; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$t123 = (((unpack('V', $__astroCompiler_M, $t122)[1]) & 1) === 0);
if ($t123) { break 1; }
C11441::f11441(($l2 + 136) & 0xFFFFFFFF, $l6);
$t124 = $l2 + 136; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
$l7 = unpack('P', $__astroCompiler_M, $t124)[1];
C7511::f7511(($l2 + 128) & 0xFFFFFFFF, $l1);
$t125 = $l2 + 128; if ($t125 < 0 || $t125 + 8 > $__astroCompiler_N) __oob($t125);
$t126 = $l0 + 24; $t127 = unpack('P', $__astroCompiler_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
__st64($__astroCompiler_M, $t126, $t127);
$t128 = $l0 + 4; $t129 = $l7; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
$t130 = $l0; $t131 = 2; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
break 13;
} while (false);
$t132 = $l2 + 148; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l3 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l0 + 4; $t134 = $l4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$__astroCompiler_M[$t133] = chr($t134 & 255); $__astroCompiler_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroCompiler_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroCompiler_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l0; $t136 = 4294967295; if ($t135 < 0 || $t135 + 4 > $__astroCompiler_N) __oob($t135);
$__astroCompiler_M[$t135] = chr($t136 & 255); $__astroCompiler_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroCompiler_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroCompiler_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0 + 8; $t138 = $l3; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 12;
} while (false);
$t139 = $l0 + 8; $t140 = 0; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0; $t142 = 12884901887; if ($t141 < 0 || $t141 + 8 > $__astroCompiler_N) __oob($t141);
__st64($__astroCompiler_M, $t141, $t142);
break 11;
} while (false);
$t143 = $l0 + 8; $t144 = 1; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0; $t146 = 12884901887; if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__st64($__astroCompiler_M, $t145, $t146);
break 10;
} while (false);
C11474::f11474($l0, $l1, 1);
break 9;
} while (false);
C11474::f11474($l0, $l1, 4294967295);
break 8;
} while (false);
C11471::f11471($l0, $l1, 1, 4294967295);
break 7;
} while (false);
C11436::f11436($l0, $l3);
C7511::f7511(($l2 + 120) & 0xFFFFFFFF, $l1);
$t147 = $l2 + 120; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l0 + 24; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
break 6;
} while (false);
C11474::f11474($l0, $l1, 1);
break 5;
} while (false);
C11471::f11471($l0, $l1, 1, 4294967295);
break 4;
} while (false);
C11474::f11474($l0, $l1, $l4);
break 3;
} while (false);
C11471::f11471($l0, $l1, $l4, 4294967295);
break 2;
} while (false);
C11436::f11436($l0, $l3);
C7511::f7511($l2, $l1);
$t150 = $l2; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l0 + 24; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
} while (false);
$__astroCompiler_G0 = ($l2 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
