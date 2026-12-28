<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9215 {
public static function f9215($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 208) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 35; $t1 = $l3; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l4 + 36; $t3 = ($l4 + 35) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 5; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l5 = ord($__astroCompiler_M[$t4]);
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 24; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l3 + 28; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
C11435::f11435(($l4 + 144) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l4 + 144; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) !== 4294967295);
if ($t10) { break 1; }
$t11 = $l4 + 148; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C7582::f7582((($l4 + 40) & 0xFFFFFFFF) | 4, unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l4 + 40; $t13 = 4294967295; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = $l4 + 168; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l4 + 64; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 160; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 56; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$t20 = $l4 + 152; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l4 + 48; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l4 + 144; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l11 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = $l4 + 40; $t25 = $l11; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = ((($l11 & 0xFFFFFFFF)) !== 4294967295);
if ($t26) { break 2; }
} while (false);
do {
$t27 = $l4 + 44; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l8 = unpack('V', $__astroCompiler_M, $t27)[1];
$l8 = (($l8 > 1)) ? (($l8 + 4294967294) & 0xFFFFFFFF) : 9;
$t28 = ($l8 === 0);
if ($t28) { break 1; }
$t29 = ($l8 !== 6);
if ($t29) { break 7; }
$t30 = $l4 + 48; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l8 === 42);
if ($t31) { break 3; }
$t32 = ($l8 !== 124);
if ($t32) { break 7; }
$t33 = $l4 + 148; $t34 = 3; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 144; $t36 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C9221::f9221($l0, ($l4 + 36) & 0xFFFFFFFF, $l2, ($l4 + 148) & 0xFFFFFFFF);
break 6;
} while (false);
$t37 = $l4 + 52; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l5 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 76; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4 + 48; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l6 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 72; $t42 = $l6; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 5; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l9 = ord($__astroCompiler_M[$t43]);
$t44 = $l2; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l3 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l3 + 20; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l7 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l3 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l8 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l3 + 28; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l3 = unpack('V', $__astroCompiler_M, $t47)[1];
C11435::f11435(($l4 + 112) & 0xFFFFFFFF, $l2);
$t48 = $l4 + 112; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = ((unpack('V', $__astroCompiler_M, $t48)[1]) !== 4294967295);
if ($t49) { break 3; }
$t50 = $l4 + 116; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l10 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l10; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = ((unpack('V', $__astroCompiler_M, $t51)[1]) !== 8);
if ($t52) { break 3; }
$t53 = $l10 + 4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = ((unpack('V', $__astroCompiler_M, $t53)[1]) !== 124);
if ($t54) { break 3; }
C7514::f7514(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t55 = $l4 + 24; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l4 + 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
C9217::f9217(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1]);
$t57 = $l4 + 20; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l9 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l4 + 184; $t59 = $l9; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 16; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l10 = unpack('V', $__astroCompiler_M, $t60)[1];
$t61 = $l4 + 180; $t62 = $l10; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C9222::f9222(($l4 + 8) & 0xFFFFFFFF, ($l4 + 180) & 0xFFFFFFFF);
$t63 = $l4 + 8; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$l11 = unpack('P', $__astroCompiler_M, $t63)[1];
$t64 = $l4 + 88; $t65 = $l5; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l4 + 84; $t67 = $l6; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l4 + 80; $t69 = 15; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
C9025::f9025(($l4 + 144) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t70 = $l4 + 176; $t71 = ((($l7 - $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l4 + 172; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C7408::f7408(($l4 + 144) & 0xFFFFFFFF);
$t74 = $l4 + 160; $t75 = $l11; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l4 + 156; $t77 = $l9; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 152; $t79 = $l10; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l4 + 148; $t81 = 5; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 144; $t83 = $l2; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C9221::f9221($l0, ($l4 + 36) & 0xFFFFFFFF, $l2, ($l4 + 148) & 0xFFFFFFFF);
break 4;
} while (false);
$t84 = $l4 + 56; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
$t85 = $l0 + 20; $t86 = unpack('P', $__astroCompiler_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
__st64($__astroCompiler_M, $t85, $t86);
$t87 = $l4 + 48; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 12; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l4 + 40; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0 + 4; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l2 + 5; $t94 = $l5; if ($t93 < 0 || $t93 + 1 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255);
$t95 = $l4 + 64; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0 + 28; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l0; $t99 = 4294967295; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$l2 = unpack('V', $__astroCompiler_M, $t100)[1];
$t101 = $l2 + 28; $t102 = $l3; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 24; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 20; $t106 = $l6; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
break 6;
} while (false);
$t107 = $l2 + 5; if ($t107 < 0 || $t107 + 1 > $__astroCompiler_N) __oob($t107);
$l7 = ord($__astroCompiler_M[$t107]);
$t108 = $l2; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l3 = unpack('V', $__astroCompiler_M, $t108)[1];
$t109 = $l3 + 28; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l5 = unpack('V', $__astroCompiler_M, $t109)[1];
$t110 = $l3 + 24; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l6 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = $l3 + 20; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l3 = unpack('V', $__astroCompiler_M, $t111)[1];
C11435::f11435(($l4 + 144) & 0xFFFFFFFF, $l2);
do {
do {
do {
$t112 = $l4 + 144; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = ((unpack('V', $__astroCompiler_M, $t112)[1]) !== 4294967295);
if ($t113) { break 1; }
$t114 = $l4 + 148; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
C7582::f7582((($l4 + 80) & 0xFFFFFFFF) | 4, unpack('V', $__astroCompiler_M, $t114)[1]);
$t115 = $l4 + 80; $t116 = 4294967295; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
break 2;
} while (false);
$t117 = $l4 + 168; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l4 + 104; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l4 + 160; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l4 + 96; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l4 + 152; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l4 + 88; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l4 + 144; if ($t126 < 0 || $t126 + 8 > $__astroCompiler_N) __oob($t126);
$l11 = unpack('P', $__astroCompiler_M, $t126)[1];
$t127 = $l4 + 80; $t128 = $l11; if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__st64($__astroCompiler_M, $t127, $t128);
$t129 = ((($l11 & 0xFFFFFFFF)) !== 4294967295);
if ($t129) { break 2; }
} while (false);
$t130 = $l4 + 84; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$t131 = ((unpack('V', $__astroCompiler_M, $t130)[1]) !== 8);
if ($t131) { break 1; }
$t132 = $l4 + 88; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$t133 = ((unpack('V', $__astroCompiler_M, $t132)[1]) !== 124);
if ($t133) { break 1; }
$t134 = $l4 + 144; $t135 = $l2; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l4 + 148; $t137 = 4; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
C9221::f9221($l0, ($l4 + 36) & 0xFFFFFFFF, $l2, ((($l4 + 144) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
C9223::f9223(($l4 + 80) & 0xFFFFFFFF);
break 4;
} while (false);
$t138 = $l2 + 5; $t139 = $l7; if ($t138 < 0 || $t138 + 1 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255);
$t140 = $l2; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l2 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = $l2 + 28; $t142 = $l5; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l2 + 24; $t144 = $l6; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l2 + 20; $t146 = $l3; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$__astroCompiler_M[$t145] = chr($t146 & 255); $__astroCompiler_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroCompiler_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroCompiler_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l4 + 104; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
$t148 = $l4 + 136; $t149 = unpack('P', $__astroCompiler_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroCompiler_N) __oob($t148);
__st64($__astroCompiler_M, $t148, $t149);
$t150 = $l4 + 96; if ($t150 < 0 || $t150 + 8 > $__astroCompiler_N) __oob($t150);
$t151 = $l4 + 128; $t152 = unpack('P', $__astroCompiler_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroCompiler_N) __oob($t151);
__st64($__astroCompiler_M, $t151, $t152);
$t153 = $l4 + 88; if ($t153 < 0 || $t153 + 8 > $__astroCompiler_N) __oob($t153);
$t154 = $l4 + 120; $t155 = unpack('P', $__astroCompiler_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroCompiler_N) __oob($t154);
__st64($__astroCompiler_M, $t154, $t155);
$t156 = $l4 + 80; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
$t157 = $l4 + 112; $t158 = unpack('P', $__astroCompiler_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroCompiler_N) __oob($t157);
__st64($__astroCompiler_M, $t157, $t158);
do {
$t159 = $l4 + 35; if ($t159 < 0 || $t159 + 1 > $__astroCompiler_N) __oob($t159);
$t160 = ord($__astroCompiler_M[$t159]);
if ($t160) { break 1; }
$t161 = $l0 + 24; $t162 = 0; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$__astroCompiler_M[$t161] = chr($t162 & 255); $__astroCompiler_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroCompiler_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroCompiler_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l0 + 8; $t164 = 0; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l0; $t166 = 8589934590; if ($t165 < 0 || $t165 + 8 > $__astroCompiler_N) __oob($t165);
__st64($__astroCompiler_M, $t165, $t166);
do {
$t167 = $l4 + 112; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = ((unpack('V', $__astroCompiler_M, $t167)[1]) === 4294967295);
if ($t168) { break 1; }
C9205::f9205(($l4 + 80) & 0xFFFFFFFF);
break 5;
} while (false);
C9006::f9006((($l4 + 112) & 0xFFFFFFFF) | 4);
break 4;
} while (false);
do {
$t169 = $l4 + 112; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$t170 = ((unpack('V', $__astroCompiler_M, $t169)[1]) === 4294967295);
if ($t170) { break 1; }
$t171 = $l4 + 96; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 20; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l4 + 88; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
$t175 = $l0 + 12; $t176 = unpack('P', $__astroCompiler_M, $t174)[1]; if ($t175 < 0 || $t175 + 8 > $__astroCompiler_N) __oob($t175);
__st64($__astroCompiler_M, $t175, $t176);
$t177 = $l4 + 80; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
$t178 = $l0 + 4; $t179 = unpack('P', $__astroCompiler_M, $t177)[1]; if ($t178 < 0 || $t178 + 8 > $__astroCompiler_N) __oob($t178);
__st64($__astroCompiler_M, $t178, $t179);
$t180 = $l4 + 136; if ($t180 < 0 || $t180 + 8 > $__astroCompiler_N) __oob($t180);
$t181 = $l0 + 28; $t182 = unpack('P', $__astroCompiler_M, $t180)[1]; if ($t181 < 0 || $t181 + 8 > $__astroCompiler_N) __oob($t181);
__st64($__astroCompiler_M, $t181, $t182);
$t183 = $l0; $t184 = 4294967295; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
break 4;
} while (false);
$t185 = $l4 + 100; if ($t185 < 0 || $t185 + 8 > $__astroCompiler_N) __oob($t185);
$t186 = $l4 + 200; $t187 = unpack('P', $__astroCompiler_M, $t185)[1]; if ($t186 < 0 || $t186 + 8 > $__astroCompiler_N) __oob($t186);
__st64($__astroCompiler_M, $t186, $t187);
$t188 = $l4 + 92; if ($t188 < 0 || $t188 + 8 > $__astroCompiler_N) __oob($t188);
$t189 = $l4 + 192; $t190 = unpack('P', $__astroCompiler_M, $t188)[1]; if ($t189 < 0 || $t189 + 8 > $__astroCompiler_N) __oob($t189);
__st64($__astroCompiler_M, $t189, $t190);
$t191 = $l4 + 84; if ($t191 < 0 || $t191 + 8 > $__astroCompiler_N) __oob($t191);
$t192 = $l4 + 184; $t193 = unpack('P', $__astroCompiler_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__st64($__astroCompiler_M, $t192, $t193);
$t194 = $l4 + 180; $t195 = 16; if ($t194 < 0 || $t194 + 4 > $__astroCompiler_N) __oob($t194);
$__astroCompiler_M[$t194] = chr($t195 & 255); $__astroCompiler_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroCompiler_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroCompiler_M[$t194 + 3] = chr(($t195 >> 24) & 255);
C9025::f9025(($l4 + 144) & 0xFFFFFFFF, ($l4 + 180) & 0xFFFFFFFF);
$t196 = $l4 + 176; $t197 = ((($l3 - $l6) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l4 + 172; $t199 = $l5; if ($t198 < 0 || $t198 + 4 > $__astroCompiler_N) __oob($t198);
$__astroCompiler_M[$t198] = chr($t199 & 255); $__astroCompiler_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroCompiler_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroCompiler_M[$t198 + 3] = chr(($t199 >> 24) & 255);
__copy($__astroCompiler_M, $l0, ($l4 + 144) & 0xFFFFFFFF, 36);
break 3;
} while (false);
$t200 = $l2 + 5; $t201 = $l9; if ($t200 < 0 || $t200 + 1 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255);
$t202 = $l2; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$l2 = unpack('V', $__astroCompiler_M, $t202)[1];
$t203 = $l2 + 28; $t204 = $l3; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l2 + 24; $t206 = $l8; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$__astroCompiler_M[$t205] = chr($t206 & 255); $__astroCompiler_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroCompiler_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroCompiler_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l2 + 20; $t208 = $l7; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
$__astroCompiler_M[$t207] = chr($t208 & 255); $__astroCompiler_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroCompiler_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroCompiler_M[$t207 + 3] = chr(($t208 >> 24) & 255);
do {
$t209 = $l4 + 35; if ($t209 < 0 || $t209 + 1 > $__astroCompiler_N) __oob($t209);
$t210 = ord($__astroCompiler_M[$t209]);
if ($t210) { break 1; }
$t211 = $l0 + 28; $t212 = $l5; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l0 + 24; $t214 = $l6; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l0 + 8; $t216 = 0; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$t217 = $l0; $t218 = 8589934590; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
break 2;
} while (false);
$t219 = $l0 + 28; $t220 = $l5; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0 + 24; $t222 = $l6; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l0; $t224 = 4294967294; if ($t223 < 0 || $t223 + 8 > $__astroCompiler_N) __oob($t223);
__st64($__astroCompiler_M, $t223, $t224);
} while (false);
C7422::f7422(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$t225 = $l4 + 44; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$t226 = ((unpack('V', $__astroCompiler_M, $t225)[1]) === 2);
if ($t226) { break 2; }
C9006::f9006((($l4 + 40) & 0xFFFFFFFF) | 4);
break 2;
} while (false);
$t227 = $l2 + 5; $t228 = $l5; if ($t227 < 0 || $t227 + 1 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255);
$t229 = $l0; $t230 = -2; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
__st64($__astroCompiler_M, $t229, $t230);
$l5 = (($l4 + 40) & 0xFFFFFFFF) | 4;
$t231 = $l5 + 16; if ($t231 < 0 || $t231 + 8 > $__astroCompiler_N) __oob($t231);
$t232 = $l0 + 24; $t233 = unpack('P', $__astroCompiler_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
__st64($__astroCompiler_M, $t232, $t233);
$t234 = $l5 + 8; if ($t234 < 0 || $t234 + 8 > $__astroCompiler_N) __oob($t234);
$t235 = $l0 + 16; $t236 = unpack('P', $__astroCompiler_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
__st64($__astroCompiler_M, $t235, $t236);
$t237 = $l5; if ($t237 < 0 || $t237 + 8 > $__astroCompiler_N) __oob($t237);
$t238 = $l0 + 8; $t239 = unpack('P', $__astroCompiler_M, $t237)[1]; if ($t238 < 0 || $t238 + 8 > $__astroCompiler_N) __oob($t238);
__st64($__astroCompiler_M, $t238, $t239);
$t240 = $l2; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$l2 = unpack('V', $__astroCompiler_M, $t240)[1];
$t241 = $l2 + 28; $t242 = $l3; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$__astroCompiler_M[$t241] = chr($t242 & 255); $__astroCompiler_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroCompiler_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroCompiler_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l2 + 24; $t244 = $l7; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = $l2 + 20; $t246 = $l6; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$__astroCompiler_M[$t245] = chr($t246 & 255); $__astroCompiler_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroCompiler_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroCompiler_M[$t245 + 3] = chr(($t246 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
