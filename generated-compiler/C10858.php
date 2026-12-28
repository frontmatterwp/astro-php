<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10858 {
public static function f10858($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 224) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C10859::f10859(($l3 + 144) & 0xFFFFFFFF, $l1);
$t0 = $l3 + 148; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = $l3 + 104; $t2 = unpack('P', $__astroCompiler_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
__st64($__astroCompiler_M, $t1, $t2);
$t3 = $l3 + 156; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 112; $t5 = unpack('V', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 160; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
do {
do {
$t7 = $l3 + 144; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l5 === 4294967294);
if ($t8) { break 1; }
$t9 = $l3 + 176; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 71; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 169; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l3 + 64; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 161; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('P', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 56; $t17 = $l9; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l3 + 112; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 16; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 104; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l0 + 21; $t25 = $l9; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 64; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 29; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l3 + 71; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 36; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 20; $t33 = $l4; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 4294967294; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
break 2;
} while (false);
$t38 = $l3 + 112; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l3 + 48; $t40 = unpack('V', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 104; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l3 + 40; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l1 + 5; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$l6 = ord($__astroCompiler_M[$t44]);
$t45 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l5 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l5 + 28; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l7 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l5 + 24; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l8 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l5 + 20; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = unpack('V', $__astroCompiler_M, $t48)[1];
C10851::f10851(($l3 + 188) & 0xFFFFFFFF, $l1, 1);
do {
$t49 = $l3 + 188; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ((unpack('V', $__astroCompiler_M, $t49)[1]) === 4294967294);
if ($t50) { break 1; }
$t51 = $l1 + 5; $t52 = $l6; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l6 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = $l6 + 28; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l6 + 24; $t57 = $l8; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l6 + 20; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
do {
$t60 = $l3 + 188; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = ((unpack('V', $__astroCompiler_M, $t60)[1]) === 4294967294);
if ($t61) { break 1; }
$t62 = $l3 + 48; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 12; $t64 = unpack('V', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l3 + 40; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 4; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l0; $t69 = 14; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
C7435::f7435(($l3 + 188) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t70 = $l3 + 192; if ($t70 < 0 || $t70 + 1 > $__astroCompiler_N) __oob($t70);
$l6 = ord($__astroCompiler_M[$t70]);
$t71 = ($l6 === 255);
if ($t71) { break 1; }
$t72 = (($l4 & 255) !== 255);
if ($t72) { break 2; }
} while (false);
$l5 = 7;
do {
$t73 = $l3 + 40; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$l7 = ord($__astroCompiler_M[$t73]);
$t74 = $l7;
if ($t74) { break 1; }
$t75 = $l3 + 41; if ($t75 < 0 || $t75 + 1 > $__astroCompiler_N) __oob($t75);
$l5 = ((__shru64(6618544603136, ((((ord($__astroCompiler_M[$t75])) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
C10853::f10853(($l3 + 144) & 0xFFFFFFFF, $l1, $l5);
$t76 = $l3 + 144; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l5 = unpack('V', $__astroCompiler_M, $t76)[1];
__copy($__astroCompiler_M, ($l3 + 104) & 0xFFFFFFFF, ((($l3 + 144) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 36);
do {
$t77 = ($l5 !== 4294967294);
if ($t77) { break 1; }
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, 36);
$t78 = $l0; $t79 = 4294967294; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 3;
} while (false);
$t80 = $l3 + 184; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l8 = unpack('V', $__astroCompiler_M, $t80)[1];
__copy($__astroCompiler_M, ((($l3 + 56) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, 36);
$t81 = $l3 + 96; $t82 = $l8; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l3 + 56; $t84 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l8 = 7;
do {
$t85 = $l7;
if ($t85) { break 1; }
$t86 = $l3 + 41; if ($t86 < 0 || $t86 + 1 > $__astroCompiler_N) __oob($t86);
$l8 = ((__shru64(6618544603136, ((((ord($__astroCompiler_M[$t86])) << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
do {
$l5 = ((__s32($l5) > __s32(5))) ? (($l5 + 4294967290) & 0xFFFFFFFF) : 7;
$t87 = ($l5 === 7);
if ($t87) { break 1; }
$t88 = $l7;
if ($t88) { break 1; }
$t89 = (($l8 & 255) === ($l5 & 255));
if ($t89) { break 1; }
do {
$t90 = $l2 + 56; if ($t90 < 0 || $t90 + 1 > $__astroCompiler_N) __oob($t90);
$t91 = ord($__astroCompiler_M[$t90]);
if ($t91) { break 1; }
C7511::f7511(($l3 + 24) & 0xFFFFFFFF, $l1);
$t92 = $l3 + 24; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 32; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l0; $t96 = 120259084286; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
C9377::f9377(($l3 + 56) & 0xFFFFFFFF);
break 4;
} while (false);
C7511::f7511(($l3 + 16) & 0xFFFFFFFF, $l1);
$t97 = $l3 + 144; $t98 = 27; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 16; if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
$t100 = $l3 + 172; $t101 = unpack('P', $__astroCompiler_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
__st64($__astroCompiler_M, $t100, $t101);
C8970::f8970($l2, ($l3 + 144) & 0xFFFFFFFF);
} while (false);
do {
$l4 = (($l6 === 255)) ? $l4 : $l6;
$t102 = (($l4 & 255) === 255);
if ($t102) { break 1; }
$t103 = $l7;
if ($t103) { break 4; }
$t104 = $l3 + 41; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$t105 = (((ord($__astroCompiler_M[$t104])) & 255) !== 5);
if ($t105) { break 4; }
C7511::f7511(($l3 + 8) & 0xFFFFFFFF, $l1);
$t106 = $l3 + 8; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
$t107 = $l0 + 32; $t108 = unpack('P', $__astroCompiler_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
$t109 = $l0; $t110 = 120259084286; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
C9377::f9377(($l3 + 56) & 0xFFFFFFFF);
C7435::f7435(($l3 + 188) & 0xFFFFFFFF);
C9487::f9487(($l3 + 40) & 0xFFFFFFFF);
break 6;
} while (false);
$t111 = $l3 + 48; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$t112 = $l0 + 56; $t113 = unpack('V', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 40; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l0 + 48; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, 44);
$t117 = $l0; $t118 = 13; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
break 4;
} while (false);
C7511::f7511(($l3 + 32) & 0xFFFFFFFF, $l1);
$t119 = $l3 + 32; if ($t119 < 0 || $t119 + 8 > $__astroCompiler_N) __oob($t119);
$t120 = $l0 + 32; $t121 = unpack('P', $__astroCompiler_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
__st64($__astroCompiler_M, $t120, $t121);
$t122 = $l0; $t123 = 120259084286; if ($t122 < 0 || $t122 + 8 > $__astroCompiler_N) __oob($t122);
__st64($__astroCompiler_M, $t122, $t123);
} while (false);
C7435::f7435(($l3 + 188) & 0xFFFFFFFF);
C9487::f9487(($l3 + 40) & 0xFFFFFFFF);
break 3;
} while (false);
$t124 = $l3 + 48; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 56; $t126 = unpack('V', $__astroCompiler_M, $t124)[1]; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 40; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
$t128 = $l0 + 48; $t129 = unpack('P', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
__st64($__astroCompiler_M, $t128, $t129);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, 44);
$t130 = $l0 + 60; $t131 = $l4; if ($t130 < 0 || $t130 + 1 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255);
$t132 = $l0; $t133 = 15; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255); $__astroCompiler_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroCompiler_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroCompiler_M[$t132 + 3] = chr(($t133 >> 24) & 255);
} while (false);
C7435::f7435(($l3 + 188) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 224) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
