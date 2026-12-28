<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9154 {
public static function f9154($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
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
$l18 = 0;
$l5 = ($__astroCompiler_G0 - 1200) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
$t0 = (($l4 & 255) !== 1);
if ($t0) { break 1; }
$t1 = $l2 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l7 + 28; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l7 + 24; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l7 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l10 = unpack('V', $__astroCompiler_M, $t5)[1];
C9203::f9203(($l5 + 32) & 0xFFFFFFFF, $l2, 38);
$t6 = $l5 + 32; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l7 = unpack('V', $__astroCompiler_M, $t6)[1];
C7422::f7422(($l5 + 32) & 0xFFFFFFFF);
do {
$t7 = ($l7 === 4294967295);
if ($t7) { break 1; }
$t8 = $l5 + 32; $t9 = 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C9024::f9024($l0, $l2, ($l5 + 32) & 0xFFFFFFFF);
break 3;
} while (false);
$t10 = $l2 + 5; $t11 = $l6; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
$t12 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l7 + 28; $t14 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7 + 24; $t16 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 20; $t18 = $l10; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$t19 = $l5 + 1060; $t20 = 0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 928; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l11 = ((($l5 + 1168) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l12 = ((($l5 + 1128) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t23 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l13 = unpack('V', $__astroCompiler_M, $t23)[1];
$l14 = ($l5 + 932) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = $l5 + 1064; $t25 = 0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C9204::f9204(($l5 + 1128) & 0xFFFFFFFF, $l1, $l3, $l2, ($l5 + 32) & 0xFFFFFFFF);
$t26 = $l5 + 1132; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l7 = ord($__astroCompiler_M[$t26]);
do {
$t27 = $l5 + 1128; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l6 === 4294967294);
if ($t28) { break 1; }
$t29 = $l5 + 1156; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 28; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l5 + 1149; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 21; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l5 + 1141; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 13; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l5 + 1133; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 5; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0 + 4; $t42 = $l7; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
$t43 = $l0; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 3;
} while (false);
do {
do {
do {
$t45 = $l7 & 1;
if ($t45) { break 1; }
do {
$t46 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = (ord($__astroCompiler_M[$t46])) & 14;
if ($t47) { break 1; }
$l7 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = $l7;
$t48 = $l2 + 5; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l9 = ord($__astroCompiler_M[$t48]);
$t49 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l7 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l7 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l10 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l7 + 24; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l15 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l7 + 20; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l16 = unpack('V', $__astroCompiler_M, $t52)[1];
C11435::f11435(($l5 + 1096) & 0xFFFFFFFF, $l2);
do {
$t53 = $l5 + 1096; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ((unpack('V', $__astroCompiler_M, $t53)[1]) === 4294967295);
if ($t54) { break 1; }
C9205::f9205(($l5 + 1096) & 0xFFFFFFFF);
break 9;
} while (false);
$l7 = 1;
do {
$t55 = $l5 + 1100; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l17 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l17; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l6 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = (((($l6 > 1)) ? (($l6 + 4294967294) & 0xFFFFFFFF) : 9) + 4294967290) & 0xFFFFFFFF;
if ($t57 === 0) { break 1; } elseif ($t57 === 1) { break 3; } elseif ($t57 === 2) { break 3; } elseif ($t57 === 3) { break 3; } elseif ($t57 === 4) { continue 2; } else { break 3; }
} while (false);
break;
}
$l7 = 2;
do {
do {
$t58 = $l17 + 4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l6 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = ($l6 + 4294967253) & 0xFFFFFFFF;
if ($t59 === 0) { break 8; } elseif ($t59 === 1) { break 3; } elseif ($t59 === 2) { break 3; } elseif ($t59 === 3) { break 3; } elseif ($t59 === 4) { break 2; } else { break 1; }
} while (false);
do {
$t60 = ($l6 === 126);
if ($t60) { break 1; }
$t61 = ($l6 !== 62);
if ($t61) { break 3; }
$t62 = $l13 + 57; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$t63 = (ord($__astroCompiler_M[$t62])) & 4;
if ($t63) { break 4; }
$l7 = 0;
break 8;
} while (false);
$l7 = 3;
break 7;
} while (false);
$t64 = $l13 + 57; if ($t64 < 0 || $t64 + 1 > $__astroCompiler_N) __oob($t64);
$t65 = (ord($__astroCompiler_M[$t64])) & 4;
if ($t65) { break 3; }
} while (false);
$t66 = $l2 + 5; $t67 = $l9; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255);
$t68 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l7 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l7 + 28; $t70 = $l10; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l7 + 24; $t72 = $l15; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l7 + 20; $t74 = $l16; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$l7 = 1;
$t75 = (($l8 & 1) === 0);
if ($t75) { break 6; }
break 5;
} while (false);
$t76 = $l2 + 5; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$l6 = ord($__astroCompiler_M[$t76]);
$t77 = $l2; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l7 = unpack('V', $__astroCompiler_M, $t77)[1];
$t78 = $l7 + 28; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l8 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l7 + 24; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l9 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l7 + 20; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l10 = unpack('V', $__astroCompiler_M, $t80)[1];
C9203::f9203(($l5 + 1128) & 0xFFFFFFFF, $l2, 62);
do {
do {
do {
$t81 = $l5 + 1128; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l7 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = ($l7 === 4294967295);
if ($t82) { break 1; }
$t83 = $l12 + 24; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l11 + 24; $t85 = unpack('V', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l12 + 16; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l11 + 16; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l12 + 8; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l11 + 8; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
$t92 = $l12; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
$t93 = $l11; $t94 = unpack('P', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
__st64($__astroCompiler_M, $t93, $t94);
$t95 = $l5 + 1168; $t96 = $l7; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 2;
} while (false);
C9203::f9203(($l5 + 1168) & 0xFFFFFFFF, $l2, 62);
$t97 = $l5 + 1168; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = ((unpack('V', $__astroCompiler_M, $t97)[1]) === 4294967295);
if ($t98) { break 2; }
} while (false);
$t99 = $l2 + 5; $t100 = $l6; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255);
$t101 = $l2; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l7 = unpack('V', $__astroCompiler_M, $t101)[1];
$t102 = $l7 + 28; $t103 = $l8; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l7 + 24; $t105 = $l9; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l7 + 20; $t107 = $l10; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
} while (false);
$t108 = $l5 + 1192; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l5 + 1152; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l5 + 1184; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l5 + 1144; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l5 + 1176; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l5 + 1136; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l5 + 1168; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$l18 = unpack('P', $__astroCompiler_M, $t117)[1];
$t118 = $l5 + 1128; $t119 = $l18; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$l7 = (((($l18 & 0xFFFFFFFF)) === 4294967295)) ? 7 : 0;
C7422::f7422(($l5 + 1128) & 0xFFFFFFFF);
break 4;
} while (false);
$t120 = $l2 + 5; if ($t120 < 0 || $t120 + 1 > $__astroCompiler_N) __oob($t120);
$l6 = ord($__astroCompiler_M[$t120]);
$t121 = $l2; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l7 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l7 + 28; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l8 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = $l7 + 24; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l9 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l7 + 20; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l10 = unpack('V', $__astroCompiler_M, $t124)[1];
C9176::f9176(($l5 + 1128) & 0xFFFFFFFF, $l2, 1211188, 4);
do {
do {
do {
$t125 = $l5 + 1128; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$l7 = unpack('V', $__astroCompiler_M, $t125)[1];
$t126 = ($l7 === 4294967295);
if ($t126) { break 1; }
$t127 = $l12 + 24; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l11 + 24; $t129 = unpack('V', $__astroCompiler_M, $t127)[1]; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l12 + 16; if ($t130 < 0 || $t130 + 8 > $__astroCompiler_N) __oob($t130);
$t131 = $l11 + 16; $t132 = unpack('P', $__astroCompiler_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
__st64($__astroCompiler_M, $t131, $t132);
$t133 = $l12 + 8; if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
$t134 = $l11 + 8; $t135 = unpack('P', $__astroCompiler_M, $t133)[1]; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
__st64($__astroCompiler_M, $t134, $t135);
$t136 = $l12; if ($t136 < 0 || $t136 + 8 > $__astroCompiler_N) __oob($t136);
$t137 = $l11; $t138 = unpack('P', $__astroCompiler_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroCompiler_N) __oob($t137);
__st64($__astroCompiler_M, $t137, $t138);
$t139 = $l5 + 1168; $t140 = $l7; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$__astroCompiler_M[$t139] = chr($t140 & 255); $__astroCompiler_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroCompiler_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroCompiler_M[$t139 + 3] = chr(($t140 >> 24) & 255);
break 2;
} while (false);
C9203::f9203(($l5 + 1168) & 0xFFFFFFFF, $l2, 47);
$t141 = $l5 + 1168; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$t142 = ((unpack('V', $__astroCompiler_M, $t141)[1]) === 4294967295);
if ($t142) { break 2; }
} while (false);
$t143 = $l2 + 5; $t144 = $l6; if ($t143 < 0 || $t143 + 1 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255);
$t145 = $l2; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$l7 = unpack('V', $__astroCompiler_M, $t145)[1];
$t146 = $l7 + 28; $t147 = $l8; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l7 + 24; $t149 = $l9; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$__astroCompiler_M[$t148] = chr($t149 & 255); $__astroCompiler_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroCompiler_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroCompiler_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l7 + 20; $t151 = $l10; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
} while (false);
$t152 = $l5 + 1192; if ($t152 < 0 || $t152 + 8 > $__astroCompiler_N) __oob($t152);
$t153 = $l5 + 1152; $t154 = unpack('P', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
__st64($__astroCompiler_M, $t153, $t154);
$t155 = $l5 + 1184; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l5 + 1144; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l5 + 1176; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l5 + 1136; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l5 + 1168; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$l18 = unpack('P', $__astroCompiler_M, $t161)[1];
$t162 = $l5 + 1128; $t163 = $l18; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
C7422::f7422(($l5 + 1128) & 0xFFFFFFFF);
$t164 = ((($l18 & 0xFFFFFFFF)) !== 4294967295);
if ($t164) { break 4; }
$l7 = 8;
break 3;
} while (false);
C7511::f7511(($l5 + 24) & 0xFFFFFFFF, $l2);
$t165 = $l5 + 28; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l7 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = $l5 + 24; if ($t166 < 0 || $t166 + 4 > $__astroCompiler_N) __oob($t166);
$l6 = unpack('V', $__astroCompiler_M, $t166)[1];
C11460::f11460(($l5 + 1168) & 0xFFFFFFFF, $l2);
do {
$t167 = $l5 + 1168; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = ((unpack('V', $__astroCompiler_M, $t167)[1]) === 4294967295);
if ($t168) { break 1; }
C7422::f7422(($l5 + 1168) & 0xFFFFFFFF);
break 4;
} while (false);
$t169 = $l5 + 1172; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
C7582::f7582(($l5 + 1072) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t169)[1]);
$t170 = $l5 + 1068; $t171 = 21; if ($t170 < 0 || $t170 + 4 > $__astroCompiler_N) __oob($t170);
$__astroCompiler_M[$t170] = chr($t171 & 255); $__astroCompiler_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroCompiler_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroCompiler_M[$t170 + 3] = chr(($t171 >> 24) & 255);
C9025::f9025(($l5 + 1128) & 0xFFFFFFFF, ($l5 + 1068) & 0xFFFFFFFF);
$t172 = $l5 + 1160; $t173 = $l7; if ($t172 < 0 || $t172 + 4 > $__astroCompiler_N) __oob($t172);
$__astroCompiler_M[$t172] = chr($t173 & 255); $__astroCompiler_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroCompiler_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroCompiler_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l5 + 1156; $t175 = $l6; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l5 + 1128) & 0xFFFFFFFF, 36);
C7422::f7422(($l5 + 1168) & 0xFFFFFFFF);
break 5;
} while (false);
$t176 = $l5 + 936; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$t177 = $l5 + 1060; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l7 = unpack('V', $__astroCompiler_M, $t177)[1];
$t178 = $l5 + 1128; $t179 = ((($l7 > 16)) ? (unpack('V', $__astroCompiler_M, $t176)[1]) : $l7) ? 2 : 1; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
C9024::f9024($l0, $l2, ($l5 + 1128) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t180 = $l3; if ($t180 < 0 || $t180 + 1 > $__astroCompiler_N) __oob($t180);
$t181 = (((ord($__astroCompiler_M[$t180])) & 32) === 0);
if ($t181) { break 1; }
$t182 = $l5 + 1128; $t183 = 6; if ($t182 < 0 || $t182 + 4 > $__astroCompiler_N) __oob($t182);
$__astroCompiler_M[$t182] = chr($t183 & 255); $__astroCompiler_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroCompiler_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroCompiler_M[$t182 + 3] = chr(($t183 >> 24) & 255);
C9024::f9024($l0, $l2, ($l5 + 1128) & 0xFFFFFFFF);
break 4;
} while (false);
$t184 = $l5 + 1064; if ($t184 < 0 || $t184 + 4 > $__astroCompiler_N) __oob($t184);
C9206::f9206($l14, $l7, unpack('V', $__astroCompiler_M, $t184)[1]);
continue 2;
} while (false);
break;
}
do {
$t185 = $l3; if ($t185 < 0 || $t185 + 2 > $__astroCompiler_N) __oob($t185);
$l7 = (ord($__astroCompiler_M[$t185]) | (ord($__astroCompiler_M[$t185 + 1]) << 8));
$t186 = $l7 & 128;
if ($t186) { break 1; }
do {
do {
$t187 = $l4 & 255;
if ($t187 === 0) { break 3; } elseif ($t187 === 1) { break 1; } elseif ($t187 === 2) { break 1; } elseif ($t187 === 3) { break 2; } else { break 3; }
} while (false);
$t188 = $l5 + 1128; $t189 = 7; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
C9024::f9024($l0, $l2, ($l5 + 1128) & 0xFFFFFFFF);
break 3;
} while (false);
C9207::f9207(($l5 + 32) & 0xFFFFFFFF);
$t190 = $l3; if ($t190 < 0 || $t190 + 2 > $__astroCompiler_N) __oob($t190);
$l7 = (ord($__astroCompiler_M[$t190]) | (ord($__astroCompiler_M[$t190 + 1]) << 8));
} while (false);
C1001::f1001(($l5 + 16) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF);
$t191 = $l5 + 16; if ($t191 < 0 || $t191 + 4 > $__astroCompiler_N) __oob($t191);
$l2 = unpack('V', $__astroCompiler_M, $t191)[1];
$t192 = $l5 + 20; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = C9208::f9208($l2, ($l2 + (__mul32((unpack('V', $__astroCompiler_M, $t192)[1]), 28))) & 0xFFFFFFFF);
$l6 = $t193;
C1001::f1001(($l5 + 8) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF);
$t194 = $l5 + 928; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$t195 = (((($l5 + 32) & 0xFFFFFFFF) + ((((unpack('V', $__astroCompiler_M, $t194)[1]) > 32)) ? 4 : 896)) & 0xFFFFFFFF); $t196 = 0; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l5 + 8; if ($t197 < 0 || $t197 + 4 > $__astroCompiler_N) __oob($t197);
$t198 = $l5 + 12; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$t199 = $l5 + 1064; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
C7406::f7406(($l5 + 1128) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t197)[1], unpack('V', $__astroCompiler_M, $t198)[1], unpack('V', $__astroCompiler_M, $t199)[1]);
$t200 = $l5 + 1136; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$l2 = unpack('V', $__astroCompiler_M, $t200)[1];
$t201 = $l5 + 1140; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$l8 = unpack('V', $__astroCompiler_M, $t201)[1];
$t202 = $l5 + 1128; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
$l18 = unpack('P', $__astroCompiler_M, $t202)[1];
C9110::f9110(($l5 + 1144) & 0xFFFFFFFF, $l14);
$t203 = $l5 + 1136; $t204 = $l18; if ($t203 < 0 || $t203 + 8 > $__astroCompiler_N) __oob($t203);
__st64($__astroCompiler_M, $t203, $t204);
$t205 = $l5 + 1132; $t206 = ($l2 + (__mul32($l8, 28))) & 0xFFFFFFFF; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l5 + 1128; $t208 = $l2; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
C9209::f9209(($l5 + 1068) & 0xFFFFFFFF, ($l5 + 1128) & 0xFFFFFFFF);
$t209 = $l5 + 1076; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$l2 = unpack('V', $__astroCompiler_M, $t209)[1];
$t210 = $l5 + 1179; $t211 = $l2; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l5 + 1068; if ($t212 < 0 || $t212 + 8 > $__astroCompiler_N) __oob($t212);
$l18 = unpack('P', $__astroCompiler_M, $t212)[1];
$t213 = $l5 + 1171; $t214 = $l18; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
__st64($__astroCompiler_M, $t213, $t214);
$t215 = $l0 + 12; $t216 = $l2; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l0 + 4; $t218 = $l18; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
$t219 = $l0 + 20; $t220 = ($l7 & 6) | ((int)((($l7 & 1032) !== 0))); if ($t219 < 0 || $t219 + 1 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255);
$t221 = $l0 + 16; $t222 = $l6; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l0; $t224 = 4294967294; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$__astroCompiler_M[$t223] = chr($t224 & 255); $__astroCompiler_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroCompiler_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroCompiler_M[$t223 + 3] = chr(($t224 >> 24) & 255);
C9210::f9210(($l5 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
C9210::f9210(($l5 + 32) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l5 + 1200) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
