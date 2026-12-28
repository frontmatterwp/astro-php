<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6953 {
public static function f6953($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C6937::f6937(($l3 + 80) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l3 + 80; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l3 + 84; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t3) { break 1; }
$l4 = ((__rotl32($l4, 31)) + 4294967245) & 0xFFFFFFFF;
$t4 = ($l4 > 8);
if ($t4) { break 1; }
$t5 = (((465 >> (($l4 & 65535) & 31)) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l4 + 1173308; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l4 = ord($__astroCompiler_M[$t6]);
C6938::f6938($l1);
$t7 = $l0 + 8; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 56; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 4; $t12 = ($l4 + (unpack('V', $__astroCompiler_M, $t10)[1])) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = ($l4 + $l2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = 7;
break 2;
} while (false);
$t15 = $l1 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
$t17 = C6920::f6920($l1, 99);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
C6937::f6937(($l3 + 72) & 0xFFFFFFFF, $l1);
do {
$t19 = $l3 + 72; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 1);
if ($t20) { break 1; }
$t21 = $l3 + 76; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = (((($l4 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t22) { break 1; }
$t23 = (((($l4 & 2097119) + 4294967231) & 0xFFFFFFFF) >= 26);
if ($t23) { break 1; }
C6938::f6938($l1);
$t24 = $l0 + 8; $t25 = $l4 & 31; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 56; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l1 + 24; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l0 + 4; $t29 = ($l4 + (unpack('V', $__astroCompiler_M, $t27)[1])) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = ($l4 + $l2) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l4 = 0;
break 3;
} while (false);
$t32 = $l1 + 24; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 20; $t35 = $l6; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
C6937::f6937(($l3 + 64) & 0xFFFFFFFF, $l1);
do {
do {
$t36 = $l3 + 64; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = ((unpack('V', $__astroCompiler_M, $t36)[1]) !== 1);
if ($t37) { break 1; }
$t38 = $l3 + 68; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = ((unpack('V', $__astroCompiler_M, $t38)[1]) !== 48);
if ($t39) { break 1; }
C6966::f6966(($l3 + 56) & 0xFFFFFFFF, $l1);
$t40 = $l3 + 56; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) !== 1);
if ($t41) { break 2; }
$t42 = $l3 + 60; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l4 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ((($l4 + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t43) { break 2; }
$t44 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t44) { break 2; }
} while (false);
do {
$t45 = C6920::f6920($l1, 120);
$t46 = ($t45 === 0);
if ($t46) { break 1; }
C6984::f6984(($l3 + 48) & 0xFFFFFFFF, $l1, 2);
$l4 = 1;
do {
$t47 = $l3 + 48; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = (((unpack('V', $__astroCompiler_M, $t47)[1]) & 1) === 0);
if ($t48) { break 1; }
$t49 = $l3 + 52; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('V', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 56; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l6 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l1 + 24; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 4; $t55 = ($l6 + (unpack('V', $__astroCompiler_M, $t53)[1])) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = ($l6 + $l2) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 4;
} while (false);
$t58 = $l1 + 24; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 20; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
$t62 = $l1 + 48; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
C6969::f6969(($l3 + 88) & 0xFFFFFFFF, $l1, ord($__astroCompiler_M[$t62]));
$t63 = $l3 + 92; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l4 = unpack('V', $__astroCompiler_M, $t63)[1];
do {
do {
do {
$t64 = $l3 + 88; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = unpack('V', $__astroCompiler_M, $t64)[1];
if ($t65 === 0) { break 3; } elseif ($t65 === 1) { break 2; } elseif ($t65 === 2) { break 1; } else { break 2; }
} while (false);
$t66 = $l0; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l4 = 254;
break 4;
} while (false);
$t68 = $l0 + 8; $t69 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 56; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l4 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l1 + 24; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 4; $t73 = ($l4 + (unpack('V', $__astroCompiler_M, $t71)[1])) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0; $t75 = ($l4 + $l2) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l4 = 9;
break 3;
} while (false);
do {
do {
do {
do {
do {
$t76 = $l1 + 48; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$t77 = ord($__astroCompiler_M[$t76]);
if ($t77) { break 1; }
C6974::f6974(($l3 + 40) & 0xFFFFFFFF, $l1);
$t78 = $l3 + 40; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$t79 = ((unpack('V', $__astroCompiler_M, $t78)[1]) !== 1);
if ($t79) { break 1; }
do {
$t80 = $l3 + 44; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = $l4;
if ($t81) { break 1; }
C6937::f6937(($l3 + 32) & 0xFFFFFFFF, $l1);
$t82 = $l3 + 32; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ((unpack('V', $__astroCompiler_M, $t82)[1]) !== 1);
if ($t83) { break 1; }
$l6 = 0;
$t84 = $l3 + 36; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = (((unpack('V', $__astroCompiler_M, $t84)[1]) & 4294967294) === 56);
if ($t85) { break 4; }
} while (false);
C6974::f6974(($l3 + 24) & 0xFFFFFFFF, $l1);
do {
$t86 = $l3 + 24; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = ((unpack('V', $__astroCompiler_M, $t86)[1]) === 1);
if ($t87) { break 1; }
$l6 = $l4;
break 4;
} while (false);
$t88 = $l3 + 28; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l6 = unpack('V', $__astroCompiler_M, $t88)[1];
C6974::f6974(($l3 + 16) & 0xFFFFFFFF, $l1);
$t89 = $l3 + 16; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = ((unpack('V', $__astroCompiler_M, $t89)[1]) !== 1);
if ($t90) { break 2; }
$t91 = ($l4 > 3);
if ($t91) { break 2; }
$t92 = $l3 + 20; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l6 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + (($l4 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t92)[1])) & 0xFFFFFFFF;
break 3;
} while (false);
C6937::f6937(($l3 + 8) & 0xFFFFFFFF, $l1);
$l4 = 255;
$t93 = $l3 + 8; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$t94 = (((unpack('V', $__astroCompiler_M, $t93)[1]) & 1) === 0);
if ($t94) { break 6; }
$t95 = $l3 + 12; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$l6 = unpack('V', $__astroCompiler_M, $t95)[1];
do {
$t96 = $l1 + 48; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$t97 = ord($__astroCompiler_M[$t96]);
if ($t97) { break 1; }
$t98 = $l1 + 50; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$t99 = ord($__astroCompiler_M[$t98]);
if ($t99) { break 4; }
$t100 = ($l6 === 99);
if ($t100) { break 7; }
break 5;
} while (false);
$t101 = C6962::f6962($l6);
$l5 = $t101;
$t102 = ($l6 === 47);
if ($t102) { break 4; }
$t103 = ($l5 === 0);
if ($t103) { break 6; }
break 4;
} while (false);
$l6 = ($l6 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t104 = $l0 + 8; $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 56; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l4 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = $l1 + 24; if ($t107 < 0 || $t107 + 4 > $__astroCompiler_N) __oob($t107);
$l1 = ($l4 + (unpack('V', $__astroCompiler_M, $t107)[1])) & 0xFFFFFFFF;
$t108 = $l0 + 4; $t109 = $l1; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
$t110 = $l0; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$l1 = ($l1 + ($l4 ^ 4294967295)) & 0xFFFFFFFF;
$l4 = (($l1 === 3)) ? 6 : ((($l1 === 2)) ? 5 : 4);
break 4;
} while (false);
$t112 = (($l6 | 8) === 107);
if ($t112) { break 3; }
} while (false);
C6938::f6938($l1);
$t113 = $l0 + 8; $t114 = $l6; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 56; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l4 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = $l1 + 24; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$t117 = $l0 + 4; $t118 = ($l4 + (unpack('V', $__astroCompiler_M, $t116)[1])) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0; $t120 = ($l4 + $l2) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$l4 = 2;
break 2;
} while (false);
C6938::f6938($l1);
$t121 = $l0 + 8; $t122 = 0; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1 + 56; if ($t123 < 0 || $t123 + 4 > $__astroCompiler_N) __oob($t123);
$l4 = unpack('V', $__astroCompiler_M, $t123)[1];
$t124 = $l1 + 24; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$t125 = $l0 + 4; $t126 = ($l4 + (unpack('V', $__astroCompiler_M, $t124)[1])) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l0; $t128 = ($l4 + $l2) & 0xFFFFFFFF; if ($t127 < 0 || $t127 + 4 > $__astroCompiler_N) __oob($t127);
$__astroCompiler_M[$t127] = chr($t128 & 255); $__astroCompiler_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroCompiler_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroCompiler_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$l4 = 3;
} while (false);
$t129 = $l0 + 12; $t130 = $l4; if ($t129 < 0 || $t129 + 1 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255);
$__astroCompiler_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
