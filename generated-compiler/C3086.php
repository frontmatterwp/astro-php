<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3086 {
public static function f3086($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 84; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 92; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 88; $t5 = ($l0 + $l1) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 352; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C2752::f2752(($l5 + 72) & 0xFFFFFFFF, ($l5 + 84) & 0xFFFFFFFF);
do {
$t7 = $l5 + 76; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 === 38);
if ($t8) { break 1; }
$t9 = ($l4 !== 4294967295);
if ($t9) { continue 2; }
break 3;
} while (false);
$t10 = $l5 + 72; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('V', $__astroCompiler_M, $t10)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C2752::f2752(($l5 + 64) & 0xFFFFFFFF, ($l5 + 84) & 0xFFFFFFFF);
$t11 = $l5 + 68; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l4 === 4294967295);
if ($t12) { break 3; }
$t13 = $l5 + 64; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
$t14 = ($l4 === 38);
if ($t14) { break 1; }
$t15 = ($l4 !== 59);
if ($t15) { continue 2; }
do {
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = unpack('V', $__astroCompiler_M, $t16)[1];
if ($t17) { break 1; }
C2726::f2726(($l5 + 96) & 0xFFFFFFFF, $l3, $l6);
$t18 = $l5 + 104; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l5 + 96; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l2; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
} while (false);
C3087::f3087(($l5 + 56) & 0xFFFFFFFF, $l0, $l1, $l7, $l8, 1101836);
$t24 = $l5 + 56; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l10 = unpack('V', $__astroCompiler_M, $t24)[1];
do {
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l2 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l7 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l5 + 60; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ((((unpack('V', $__astroCompiler_M, $t25)[1]) - $l7) & 0xFFFFFFFF) >= $l4);
if ($t28) { break 1; }
C7213::f7213($l2, $l4);
$t29 = $l2 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
do {
$t30 = ($l4 === 0);
if ($t30) { break 1; }
__copy($__astroCompiler_M, $l7, $l10, $l4);
} while (false);
$t31 = $l2 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 4; $t33 = ((unpack('V', $__astroCompiler_M, $t31)[1]) + $l4) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C3087::f3087(($l5 + 48) & 0xFFFFFFFF, $l0, $l1, ($l8 + 1) & 0xFFFFFFFF, $l9, 1101852);
$t34 = $l5 + 48; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l5 + 52; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
C7209::f7209(($l5 + 40) & 0xFFFFFFFF, $l8, $l4, 35);
$l7 = ($l9 + 1) & 0xFFFFFFFF;
do {
do {
do {
$t36 = $l5 + 40; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l9 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = ($l9 === 0);
if ($t37) { break 1; }
$t38 = $l5 + 44; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l11 = unpack('V', $__astroCompiler_M, $t38)[1];
C7209::f7209(($l5 + 32) & 0xFFFFFFFF, $l9, $l11, 120);
do {
do {
do {
$t39 = $l5 + 32; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l10 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = ($l10 === 0);
if ($t40) { break 1; }
$t41 = $l5 + 36; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C3088::f3088(($l5 + 96) & 0xFFFFFFFF, $l10, unpack('V', $__astroCompiler_M, $t41)[1], 16);
$t42 = $l5 + 96; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ord($__astroCompiler_M[$t42]);
if ($t43) { break 5; }
$t44 = $l5 + 100; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l9 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = (((($l9 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t45) { break 5; }
$t46 = ($l9 === 4294967295);
if ($t46) { break 5; }
$t47 = ($l9 < 128);
if ($t47) { break 2; }
$t48 = $l5 + 96; $t49 = 0; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C2531::f2531(($l5 + 24) & 0xFFFFFFFF, $l9, ($l5 + 96) & 0xFFFFFFFF);
$t50 = $l5 + 24; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l8 = unpack('V', $__astroCompiler_M, $t50)[1];
do {
$t51 = $l2 + 8; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l2 + 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l9 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l5 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l4 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = ((((unpack('V', $__astroCompiler_M, $t51)[1]) - $l9) & 0xFFFFFFFF) >= $l4);
if ($t54) { break 1; }
C7213::f7213($l2, $l4);
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l9 = unpack('V', $__astroCompiler_M, $t55)[1];
} while (false);
do {
$t56 = ($l4 === 0);
if ($t56) { break 1; }
__copy($__astroCompiler_M, $l9, $l8, $l4);
} while (false);
$t57 = $l2 + 4; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l2 + 4; $t59 = ((unpack('V', $__astroCompiler_M, $t57)[1]) + $l4) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
continue 9;
} while (false);
C3088::f3088(($l5 + 96) & 0xFFFFFFFF, $l9, $l11, 10);
$t60 = $l5 + 96; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$t61 = ord($__astroCompiler_M[$t60]);
if ($t61) { break 4; }
$t62 = $l5 + 100; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l9 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = (((($l9 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t63) { break 4; }
$t64 = ($l9 === 4294967295);
if ($t64) { break 4; }
$t65 = ($l9 < 128);
if ($t65) { break 2; }
$t66 = $l5 + 96; $t67 = 0; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
C2531::f2531(($l5 + 16) & 0xFFFFFFFF, $l9, ($l5 + 96) & 0xFFFFFFFF);
$t68 = $l5 + 16; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l8 = unpack('V', $__astroCompiler_M, $t68)[1];
do {
$t69 = $l2 + 8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l2 + 4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l9 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l5 + 20; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l4 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = ((((unpack('V', $__astroCompiler_M, $t69)[1]) - $l9) & 0xFFFFFFFF) >= $l4);
if ($t72) { break 1; }
C7213::f7213($l2, $l4);
$t73 = $l2 + 4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l9 = unpack('V', $__astroCompiler_M, $t73)[1];
} while (false);
do {
$t74 = ($l4 === 0);
if ($t74) { break 1; }
__copy($__astroCompiler_M, $l9, $l8, $l4);
} while (false);
$t75 = $l2 + 4; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = $l2 + 4; $t77 = ((unpack('V', $__astroCompiler_M, $t75)[1]) + $l4) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
continue 8;
} while (false);
do {
$t78 = $l2 + 4; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l4 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l2 + 8; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = ($l4 !== (unpack('V', $__astroCompiler_M, $t79)[1]));
if ($t80) { break 1; }
C7217::f7217($l2);
$t81 = $l2 + 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l4 = unpack('V', $__astroCompiler_M, $t81)[1];
} while (false);
$t82 = $l4; $t83 = $l9; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255);
$t84 = $l2 + 4; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = $l2 + 4; $t86 = ((unpack('V', $__astroCompiler_M, $t84)[1]) + 1) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
continue 7;
} while (false);
do {
$t87 = $l2 + 4; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l4 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l2 + 8; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = ($l4 !== (unpack('V', $__astroCompiler_M, $t88)[1]));
if ($t89) { break 1; }
C7217::f7217($l2);
$t90 = $l2 + 4; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$l4 = unpack('V', $__astroCompiler_M, $t90)[1];
} while (false);
$t91 = $l4; $t92 = $l9; if ($t91 < 0 || $t91 + 1 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255);
$t93 = $l2 + 4; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = $l2 + 4; $t95 = ((unpack('V', $__astroCompiler_M, $t93)[1]) + 1) & 0xFFFFFFFF; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroCompiler_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroCompiler_M[$t94 + 3] = chr(($t95 >> 24) & 255);
continue 6;
} while (false);
$t96 = C1199::f1199(1106480, $l8, $l4);
$l9 = $t96;
$t97 = $l9;
if ($t97) { break 2; }
} while (false);
do {
$t98 = $l2 + 4; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l9 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l2 + 8; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = ($l9 !== (unpack('V', $__astroCompiler_M, $t99)[1]));
if ($t100) { break 1; }
C7217::f7217($l2);
$t101 = $l2 + 4; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l9 = unpack('V', $__astroCompiler_M, $t101)[1];
} while (false);
$t102 = $l9; $t103 = 38; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
$t104 = $l2 + 4; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$l9 = ((unpack('V', $__astroCompiler_M, $t104)[1]) + 1) & 0xFFFFFFFF;
$t105 = $l2 + 4; $t106 = $l9; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
do {
$t107 = $l2 + 8; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$t108 = ((((unpack('V', $__astroCompiler_M, $t107)[1]) - $l9) & 0xFFFFFFFF) >= $l4);
if ($t108) { break 1; }
C7213::f7213($l2, $l4);
$t109 = $l2 + 4; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$l9 = unpack('V', $__astroCompiler_M, $t109)[1];
} while (false);
do {
$t110 = ($l4 === 0);
if ($t110) { break 1; }
__copy($__astroCompiler_M, $l9, $l8, $l4);
} while (false);
$t111 = $l2 + 4; if ($t111 < 0 || $t111 + 4 > $__astroCompiler_N) __oob($t111);
$l4 = ((unpack('V', $__astroCompiler_M, $t111)[1]) + $l4) & 0xFFFFFFFF;
$t112 = $l2 + 4; $t113 = $l4; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255); $__astroCompiler_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroCompiler_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroCompiler_M[$t112 + 3] = chr(($t113 >> 24) & 255);
do {
$t114 = $l2 + 8; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$t115 = ($l4 !== (unpack('V', $__astroCompiler_M, $t114)[1]));
if ($t115) { break 1; }
C7217::f7217($l2);
$t116 = $l2 + 4; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$l4 = unpack('V', $__astroCompiler_M, $t116)[1];
} while (false);
$t117 = $l4; $t118 = 59; if ($t117 < 0 || $t117 + 1 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255);
$t119 = $l2 + 4; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$t120 = $l2 + 4; $t121 = ((unpack('V', $__astroCompiler_M, $t119)[1]) + 1) & 0xFFFFFFFF; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
continue 4;
} while (false);
do {
$t122 = $l9; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$l4 = unpack('V', $__astroCompiler_M, $t122)[1];
$t123 = ($l4 < 128);
if ($t123) { break 1; }
$t124 = $l5 + 96; $t125 = 0; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
C2531::f2531(($l5 + 8) & 0xFFFFFFFF, $l4, ($l5 + 96) & 0xFFFFFFFF);
$t126 = $l5 + 8; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l8 = unpack('V', $__astroCompiler_M, $t126)[1];
do {
$t127 = $l2 + 8; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$t128 = $l2 + 4; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l9 = unpack('V', $__astroCompiler_M, $t128)[1];
$t129 = $l5 + 12; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$l4 = unpack('V', $__astroCompiler_M, $t129)[1];
$t130 = ((((unpack('V', $__astroCompiler_M, $t127)[1]) - $l9) & 0xFFFFFFFF) >= $l4);
if ($t130) { break 1; }
C7213::f7213($l2, $l4);
$t131 = $l2 + 4; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$l9 = unpack('V', $__astroCompiler_M, $t131)[1];
} while (false);
do {
$t132 = ($l4 === 0);
if ($t132) { break 1; }
__copy($__astroCompiler_M, $l9, $l8, $l4);
} while (false);
$t133 = $l2 + 4; if ($t133 < 0 || $t133 + 4 > $__astroCompiler_N) __oob($t133);
$t134 = $l2 + 4; $t135 = ((unpack('V', $__astroCompiler_M, $t133)[1]) + $l4) & 0xFFFFFFFF; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
continue 4;
} while (false);
do {
$t136 = $l2 + 4; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l9 = unpack('V', $__astroCompiler_M, $t136)[1];
$t137 = $l2 + 8; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = ($l9 !== (unpack('V', $__astroCompiler_M, $t137)[1]));
if ($t138) { break 1; }
C7217::f7217($l2);
$t139 = $l2 + 4; if ($t139 < 0 || $t139 + 4 > $__astroCompiler_N) __oob($t139);
$l9 = unpack('V', $__astroCompiler_M, $t139)[1];
} while (false);
$t140 = $l9; $t141 = $l4; if ($t140 < 0 || $t140 + 1 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255);
$t142 = $l2 + 4; if ($t142 < 0 || $t142 + 4 > $__astroCompiler_N) __oob($t142);
$t143 = $l2 + 4; $t144 = ((unpack('V', $__astroCompiler_M, $t142)[1]) + 1) & 0xFFFFFFFF; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
continue 3;
} while (false);
$l8 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t145 = $l2; if ($t145 < 0 || $t145 + 4 > $__astroCompiler_N) __oob($t145);
$t146 = ((unpack('V', $__astroCompiler_M, $t145)[1]) === 0);
if ($t146) { break 1; }
C1123::f1123($l5, $l0, $l1, $l7, 1106504);
$t147 = $l5; if ($t147 < 0 || $t147 + 4 > $__astroCompiler_N) __oob($t147);
$l0 = unpack('V', $__astroCompiler_M, $t147)[1];
do {
$t148 = $l2 + 8; if ($t148 < 0 || $t148 + 4 > $__astroCompiler_N) __oob($t148);
$t149 = $l2 + 4; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l9 = unpack('V', $__astroCompiler_M, $t149)[1];
$t150 = $l5 + 4; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l4 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = ((((unpack('V', $__astroCompiler_M, $t148)[1]) - $l9) & 0xFFFFFFFF) >= $l4);
if ($t151) { break 1; }
C7213::f7213($l2, $l4);
$t152 = $l2 + 4; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l9 = unpack('V', $__astroCompiler_M, $t152)[1];
} while (false);
do {
$t153 = ($l4 === 0);
if ($t153) { break 1; }
__copy($__astroCompiler_M, $l9, $l0, $l4);
} while (false);
$t154 = $l2 + 4; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$t155 = $l2 + 4; $t156 = ((unpack('V', $__astroCompiler_M, $t154)[1]) + $l4) & 0xFFFFFFFF; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$__astroCompiler_M[$t155] = chr($t156 & 255); $__astroCompiler_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroCompiler_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroCompiler_M[$t155 + 3] = chr(($t156 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
