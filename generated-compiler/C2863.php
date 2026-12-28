<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2863 {
public static function f2863($l0, $l1, $l2, $l3, $l4) {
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
do {
do {
do {
do {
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
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = ($l6 + 4294967272) & 0xFFFFFFFF;
if ($t1 === 0) { break 8; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 10; } else { break 1; }
} while (false);
do {
$t2 = ($l6 + 4294967291) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 5; } elseif ($t2 === 2) { break 6; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 2; } elseif ($t2 === 8) { break 2; } elseif ($t2 === 9) { break 7; } else { break 1; }
} while (false);
$t3 = ((($l6 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t3) { break 5; }
$t4 = ($l6 === 2);
if ($t4) { break 2; }
} while (false);
$t5 = $l0; $t6 = 2; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 14;
} while (false);
$t7 = $l0; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]) + 8; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('e', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__stb($__astroCompiler_M, $t11, pack('e', $t12));
break 13;
} while (false);
$t13 = $l0; $t14 = 1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (unpack('V', $__astroCompiler_M, $t15)[1]) + 8; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 4; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
break 12;
} while (false);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
C6134::f6134(($l5 + 16) & 0xFFFFFFFF, $l7);
$t20 = $l5 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l2 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l2 === 0);
if ($t21) { break 6; }
$t22 = $l5 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
break 9;
} while (false);
do {
$t23 = ((($l6 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t23) { break 1; }
do {
$t24 = ($l6 === 7);
if ($t24) { break 1; }
$t25 = $l0; $t26 = 2; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 12;
} while (false);
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$l2 = ($l6 + 8) & 0xFFFFFFFF;
$t28 = C1162::f1162($l2, 1100244);
$t29 = $t28;
if ($t29) { break 7; }
$t30 = C1162::f1162($l2, 1100252);
$t31 = $t30;
if ($t31) { break 8; }
$t32 = $l6 + 8; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l5 + 80; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
do {
$t35 = $l3 + 12; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = ((unpack('V', $__astroCompiler_M, $t35)[1]) === 0);
if ($t36) { break 1; }
$t37 = C6915::f6915(($l3 + 16) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF);
$t38 = C1179::f1179($l3, $t37, ($l5 + 80) & 0xFFFFFFFF);
$l2 = $t38;
$t39 = ($l2 === 0);
if ($t39) { break 1; }
$l2 = ($l2 + 4294967280) & 0xFFFFFFFF;
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 8; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l2; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
break 12;
} while (false);
$t46 = $l0; $t47 = 2; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 11;
} while (false);
$t48 = C1974::f1974($l2);
$l6 = $t48;
$t49 = C6157::f6157($l6);
$l2 = $t49;
$t50 = $l2; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$t51 = ((ord($__astroCompiler_M[$t50])) === 7);
if ($t51) { break 9; }
$t52 = $l0; $t53 = 2; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 10;
} while (false);
$t54 = $l2 + 4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l2 = unpack('V', $__astroCompiler_M, $t54)[1];
C2863::f2863(($l5 + 80) & 0xFFFFFFFF, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3, $l4);
do {
$t55 = $l5 + 80; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l6 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = ($l6 !== 2);
if ($t56) { break 1; }
$t57 = $l0; $t58 = 2; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 10;
} while (false);
$t59 = $l5 + 88; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$l14 = unpack('e', $__astroCompiler_M, $t59)[1];
$t60 = $l5 + 84; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$l8 = unpack('V', $__astroCompiler_M, $t60)[1];
C2863::f2863(($l5 + 80) & 0xFFFFFFFF, $l1, ($l2 + 16) & 0xFFFFFFFF, $l3, $l4);
do {
$t61 = $l5 + 80; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$l9 = unpack('V', $__astroCompiler_M, $t61)[1];
$t62 = ($l9 !== 2);
if ($t62) { break 1; }
$t63 = $l0; $t64 = 2; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
break 10;
} while (false);
$t65 = $l5 + 88; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$l15 = unpack('e', $__astroCompiler_M, $t65)[1];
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
$t66 = $l2 + 28; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$l2 = ord($__astroCompiler_M[$t66]);
$t67 = ($l2 === 8);
if ($t67) { break 1; }
$t68 = (($l6 & 1) === 0);
if ($t68) { break 2; }
$t69 = $l0; $t70 = 2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
break 25;
} while (false);
$t71 = $l5 + 84; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l2 = unpack('V', $__astroCompiler_M, $t71)[1];
do {
$t72 = ($l6 === 1);
if ($t72) { break 1; }
$t73 = ($l9 !== 1);
if ($t73) { break 3; }
} while (false);
$t74 = (($l6 & 1) === 0);
if ($t74) { break 14; }
$l10 = ((unpack('q', pack('e', $l14))[1]) & 0xFFFFFFFF);
break 15;
} while (false);
$t75 = $l5 + 56; $t76 = $l14; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__stb($__astroCompiler_M, $t75, pack('e', $t76));
do {
$t77 = ($l9 !== 1);
if ($t77) { break 1; }
$t78 = $l0; $t79 = 2; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 24;
} while (false);
$t80 = $l5 + 80; $t81 = $l15; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__stb($__astroCompiler_M, $t80, pack('e', $t81));
do {
$t82 = ($l2 + 4294967288) & 0xFFFFFFFF;
if ($t82 === 0) { break 2; } elseif ($t82 === 1) { break 3; } elseif ($t82 === 2) { break 4; } elseif ($t82 === 3) { break 5; } elseif ($t82 === 4) { break 6; } elseif ($t82 === 5) { break 7; } elseif ($t82 === 6) { break 8; } elseif ($t82 === 7) { break 9; } elseif ($t82 === 8) { break 10; } elseif ($t82 === 9) { break 11; } elseif ($t82 === 10) { break 12; } elseif ($t82 === 11) { break 13; } else { break 1; }
} while (false);
$t83 = $l0; $t84 = 2; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
break 23;
} while (false);
$t85 = $l0; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 8; $t88 = $l14 + $l15; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__stb($__astroCompiler_M, $t87, pack('e', $t88));
break 22;
} while (false);
$t89 = $l0; $t90 = 0; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 8; $t92 = $l14 - $l15; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__stb($__astroCompiler_M, $t91, pack('e', $t92));
break 21;
} while (false);
$t93 = $l0; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 8; $t96 = $l14 * $l15; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__stb($__astroCompiler_M, $t95, pack('e', $t96));
break 20;
} while (false);
$t97 = $l0; $t98 = 0; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 8; $t100 = __fdiv($l14, $l15); if ($t99 < 0 || $t99 + 8 > $__astroCompiler_N) __oob($t99);
__stb($__astroCompiler_M, $t99, pack('e', $t100));
break 19;
} while (false);
$t101 = $l0; $t102 = 0; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = C11684::f11684($l14, $l15);
$t104 = $l0 + 8; $t105 = $t103; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__stb($__astroCompiler_M, $t104, pack('e', $t105));
break 18;
} while (false);
$t106 = $l0; $t107 = 0; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = C11693::f11693($l14, $l15);
$t109 = $l0 + 8; $t110 = $t108; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__stb($__astroCompiler_M, $t109, pack('e', $t110));
break 17;
} while (false);
$t111 = C5964::f5964(($l5 + 56) & 0xFFFFFFFF);
$l2 = $t111;
$t112 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l6 = $t112;
$t113 = $l0; $t114 = 0; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 8; $t116 = (float)__s32((($l2 << ($l6 & 31)) & 0xFFFFFFFF)); if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__stb($__astroCompiler_M, $t115, pack('e', $t116));
break 16;
} while (false);
$t117 = C5964::f5964(($l5 + 56) & 0xFFFFFFFF);
$l2 = $t117;
$t118 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l6 = $t118;
$t119 = $l0; $t120 = 0; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$__astroCompiler_M[$t119] = chr($t120 & 255); $__astroCompiler_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroCompiler_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroCompiler_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0 + 8; $t122 = (float)__s32(((__s32($l2) >> ($l6 & 31)) & 0xFFFFFFFF)); if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__stb($__astroCompiler_M, $t121, pack('e', $t122));
break 15;
} while (false);
$t123 = C5964::f5964(($l5 + 56) & 0xFFFFFFFF);
$l2 = $t123;
$t124 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l6 = $t124;
$t125 = $l0; $t126 = 0; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$__astroCompiler_M[$t125] = chr($t126 & 255); $__astroCompiler_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroCompiler_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroCompiler_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l0 + 8; $t128 = (float)($l2 >> ($l6 & 31)); if ($t127 < 0 || $t127 + 8 > $__astroCompiler_N) __oob($t127);
__stb($__astroCompiler_M, $t127, pack('e', $t128));
break 14;
} while (false);
$t129 = C5964::f5964(($l5 + 56) & 0xFFFFFFFF);
$l2 = $t129;
$t130 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l6 = $t130;
$t131 = $l0; $t132 = 0; if ($t131 < 0 || $t131 + 4 > $__astroCompiler_N) __oob($t131);
$__astroCompiler_M[$t131] = chr($t132 & 255); $__astroCompiler_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroCompiler_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroCompiler_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l0 + 8; $t134 = (float)__s32(($l6 | $l2)); if ($t133 < 0 || $t133 + 8 > $__astroCompiler_N) __oob($t133);
__stb($__astroCompiler_M, $t133, pack('e', $t134));
break 13;
} while (false);
$t135 = C5964::f5964(($l5 + 56) & 0xFFFFFFFF);
$l2 = $t135;
$t136 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l6 = $t136;
$t137 = $l0; $t138 = 0; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255); $__astroCompiler_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroCompiler_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroCompiler_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l0 + 8; $t140 = (float)__s32(($l6 ^ $l2)); if ($t139 < 0 || $t139 + 8 > $__astroCompiler_N) __oob($t139);
__stb($__astroCompiler_M, $t139, pack('e', $t140));
break 12;
} while (false);
$t141 = C5964::f5964(($l5 + 56) & 0xFFFFFFFF);
$l2 = $t141;
$t142 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l6 = $t142;
$t143 = $l0; $t144 = 0; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$__astroCompiler_M[$t143] = chr($t144 & 255); $__astroCompiler_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroCompiler_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroCompiler_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0 + 8; $t146 = (float)__s32(($l6 & $l2)); if ($t145 < 0 || $t145 + 8 > $__astroCompiler_N) __oob($t145);
__stb($__astroCompiler_M, $t145, pack('e', $t146));
break 11;
} while (false);
$t147 = $l5 + 56; $t148 = $l14; if ($t147 < 0 || $t147 + 8 > $__astroCompiler_N) __oob($t147);
__stb($__astroCompiler_M, $t147, pack('e', $t148));
$t149 = $l4 + 352; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$l6 = unpack('V', $__astroCompiler_M, $t149)[1];
C7078::f7078(($l5 + 80) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t150 = $l5 + 84; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$t151 = $l5 + 88; if ($t151 < 0 || $t151 + 4 > $__astroCompiler_N) __oob($t151);
C2474::f2474(($l5 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t150)[1], unpack('V', $__astroCompiler_M, $t151)[1], $l6);
$t152 = $l5 + 52; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$l10 = unpack('V', $__astroCompiler_M, $t152)[1];
$t153 = $l5 + 48; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$l8 = unpack('V', $__astroCompiler_M, $t153)[1];
C20::f20(($l5 + 80) & 0xFFFFFFFF);
} while (false);
do {
do {
$t154 = ($l9 !== 1);
if ($t154) { break 1; }
$t155 = $l4 + 352; if ($t155 < 0 || $t155 + 4 > $__astroCompiler_N) __oob($t155);
$l6 = unpack('V', $__astroCompiler_M, $t155)[1];
$l9 = ((unpack('q', pack('e', $l15))[1]) & 0xFFFFFFFF);
break 2;
} while (false);
$t156 = $l5 + 56; $t157 = $l15; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__stb($__astroCompiler_M, $t156, pack('e', $t157));
$t158 = $l4 + 352; if ($t158 < 0 || $t158 + 4 > $__astroCompiler_N) __oob($t158);
$l6 = unpack('V', $__astroCompiler_M, $t158)[1];
C7078::f7078(($l5 + 80) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t159 = $l5 + 84; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$t160 = $l5 + 88; if ($t160 < 0 || $t160 + 4 > $__astroCompiler_N) __oob($t160);
C2474::f2474(($l5 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t159)[1], unpack('V', $__astroCompiler_M, $t160)[1], $l6);
$t161 = $l5 + 44; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l9 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = $l5 + 40; if ($t162 < 0 || $t162 + 4 > $__astroCompiler_N) __oob($t162);
$l2 = unpack('V', $__astroCompiler_M, $t162)[1];
C20::f20(($l5 + 80) & 0xFFFFFFFF);
} while (false);
$t163 = $l5 + 92; $t164 = $l9; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l5 + 88; $t166 = $l2; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l5 + 84; $t168 = $l10; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$__astroCompiler_M[$t167] = chr($t168 & 255); $__astroCompiler_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroCompiler_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroCompiler_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l5 + 80; $t170 = $l8; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
C1148::f1148(($l5 + 32) & 0xFFFFFFFF, $l6, ($l5 + 80) & 0xFFFFFFFF);
$t171 = $l5 + 32; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
$t172 = $l0 + 4; $t173 = unpack('P', $__astroCompiler_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroCompiler_N) __oob($t172);
__st64($__astroCompiler_M, $t172, $t173);
$t174 = $l0; $t175 = 1; if ($t174 < 0 || $t174 + 4 > $__astroCompiler_N) __oob($t174);
$__astroCompiler_M[$t174] = chr($t175 & 255); $__astroCompiler_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroCompiler_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroCompiler_M[$t174 + 3] = chr(($t175 >> 24) & 255);
break 9;
} while (false);
$t176 = $l2 + 4; if ($t176 < 0 || $t176 + 4 > $__astroCompiler_N) __oob($t176);
$l2 = ((unpack('V', $__astroCompiler_M, $t176)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t177 = $l2 + 4; if ($t177 < 0 || $t177 + 4 > $__astroCompiler_N) __oob($t177);
$l2 = unpack('V', $__astroCompiler_M, $t177)[1];
C2863::f2863(($l5 + 80) & 0xFFFFFFFF, $l1, ($l2 + 8) & 0xFFFFFFFF, $l3, $l4);
do {
$t178 = $l5 + 80; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$l6 = unpack('V', $__astroCompiler_M, $t178)[1];
$t179 = ($l6 !== 2);
if ($t179) { break 1; }
$t180 = $l0; $t181 = 2; if ($t180 < 0 || $t180 + 4 > $__astroCompiler_N) __oob($t180);
$__astroCompiler_M[$t180] = chr($t181 & 255); $__astroCompiler_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroCompiler_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroCompiler_M[$t180 + 3] = chr(($t181 >> 24) & 255);
break 7;
} while (false);
$t182 = $l5 + 88; if ($t182 < 0 || $t182 + 8 > $__astroCompiler_N) __oob($t182);
$l14 = unpack('e', $__astroCompiler_M, $t182)[1];
$t183 = $l5 + 84; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$l9 = unpack('V', $__astroCompiler_M, $t183)[1];
do {
$t184 = ($l6 !== 1);
if ($t184) { break 1; }
$t185 = $l0 + 4; $t186 = $l9; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$__astroCompiler_M[$t185] = chr($t186 & 255); $__astroCompiler_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroCompiler_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroCompiler_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l2 + 20; if ($t187 < 0 || $t187 + 1 > $__astroCompiler_N) __oob($t187);
$l2 = ord($__astroCompiler_M[$t187]);
$l6 = (int)(($l2 !== 1));
$l2 = (int)(($l2 !== 3));
$t188 = $l0; $t189 = $l6 & $l2; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l0 + 8; $t191 = ($l6) ? (($l2) ? $l14 : (-1.0)) : (NAN); if ($t190 < 0 || $t190 + 8 > $__astroCompiler_N) __oob($t190);
__stb($__astroCompiler_M, $t190, pack('e', $t191));
break 7;
} while (false);
$t192 = $l5 + 80; $t193 = $l14; if ($t192 < 0 || $t192 + 8 > $__astroCompiler_N) __oob($t192);
__stb($__astroCompiler_M, $t192, pack('e', $t193));
do {
do {
do {
do {
$t194 = $l2 + 20; if ($t194 < 0 || $t194 + 1 > $__astroCompiler_N) __oob($t194);
$t195 = ord($__astroCompiler_M[$t194]);
if ($t195 === 0) { break 2; } elseif ($t195 === 1) { break 3; } elseif ($t195 === 2) { break 1; } elseif ($t195 === 3) { break 4; } else { break 1; }
} while (false);
$t196 = $l0; $t197 = 2; if ($t196 < 0 || $t196 + 4 > $__astroCompiler_N) __oob($t196);
$__astroCompiler_M[$t196] = chr($t197 & 255); $__astroCompiler_M[$t196 + 1] = chr(($t197 >> 8) & 255); $__astroCompiler_M[$t196 + 2] = chr(($t197 >> 16) & 255); $__astroCompiler_M[$t196 + 3] = chr(($t197 >> 24) & 255);
break 9;
} while (false);
$t198 = $l0 + 8; $t199 = $l14; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
__stb($__astroCompiler_M, $t198, pack('e', $t199));
$t200 = $l0 + 4; $t201 = $l9; if ($t200 < 0 || $t200 + 4 > $__astroCompiler_N) __oob($t200);
$__astroCompiler_M[$t200] = chr($t201 & 255); $__astroCompiler_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroCompiler_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroCompiler_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l0; $t203 = 0; if ($t202 < 0 || $t202 + 4 > $__astroCompiler_N) __oob($t202);
$__astroCompiler_M[$t202] = chr($t203 & 255); $__astroCompiler_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroCompiler_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroCompiler_M[$t202 + 3] = chr(($t203 >> 24) & 255);
break 8;
} while (false);
$t204 = $l0; $t205 = 0; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l0 + 8; $t207 = -$l14; if ($t206 < 0 || $t206 + 8 > $__astroCompiler_N) __oob($t206);
__stb($__astroCompiler_M, $t206, pack('e', $t207));
break 7;
} while (false);
$t208 = C5964::f5964(($l5 + 80) & 0xFFFFFFFF);
$l2 = $t208;
$t209 = $l0; $t210 = 0; if ($t209 < 0 || $t209 + 4 > $__astroCompiler_N) __oob($t209);
$__astroCompiler_M[$t209] = chr($t210 & 255); $__astroCompiler_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroCompiler_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroCompiler_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l0 + 8; $t212 = (float)__s32(($l2 ^ 4294967295)); if ($t211 < 0 || $t211 + 8 > $__astroCompiler_N) __oob($t211);
__stb($__astroCompiler_M, $t211, pack('e', $t212));
break 6;
} while (false);
$t213 = $l5 + 64; $t214 = 1; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l5 + 56; $t216 = 4294967297; if ($t215 < 0 || $t215 + 8 > $__astroCompiler_N) __oob($t215);
__st64($__astroCompiler_M, $t215, $t216);
$t217 = $l4 + 352; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$t218 = $l5 + 68; $t219 = unpack('V', $__astroCompiler_M, $t217)[1]; if ($t218 < 0 || $t218 + 4 > $__astroCompiler_N) __oob($t218);
$__astroCompiler_M[$t218] = chr($t219 & 255); $__astroCompiler_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroCompiler_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroCompiler_M[$t218 + 3] = chr(($t219 >> 24) & 255);
C5931::f5931(($l5 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$l11 = ($l7 + 24) & 0xFFFFFFFF;
$t220 = $l5 + 12; if ($t220 < 0 || $t220 + 4 > $__astroCompiler_N) __oob($t220);
$l8 = ((unpack('V', $__astroCompiler_M, $t220)[1]) << (5 & 31)) & 0xFFFFFFFF;
$l6 = 0;
$t221 = $l5 + 8; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$l2 = unpack('V', $__astroCompiler_M, $t221)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t222 = ($l8 === 0);
if ($t222) { break 1; }
$t223 = $l2 + 8; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$l12 = unpack('V', $__astroCompiler_M, $t223)[1];
do {
$t224 = $l5 + 64; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$t225 = $l5 + 60; if ($t225 < 0 || $t225 + 4 > $__astroCompiler_N) __oob($t225);
$l13 = unpack('V', $__astroCompiler_M, $t225)[1];
$t226 = $l2 + 16; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$l10 = unpack('V', $__astroCompiler_M, $t226)[1];
$t227 = (($l2 + (($l10) ? 20 : 12)) & 0xFFFFFFFF); if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$l9 = unpack('V', $__astroCompiler_M, $t227)[1];
$t228 = ((((unpack('V', $__astroCompiler_M, $t224)[1]) - $l13) & 0xFFFFFFFF) >= $l9);
if ($t228) { break 1; }
C7213::f7213(($l5 + 56) & 0xFFFFFFFF, $l9);
$t229 = $l5 + 60; if ($t229 < 0 || $t229 + 4 > $__astroCompiler_N) __oob($t229);
$l13 = unpack('V', $__astroCompiler_M, $t229)[1];
} while (false);
do {
$t230 = ($l9 === 0);
if ($t230) { break 1; }
__copy($__astroCompiler_M, $l13, ($l10) ? $l10 : $l12, $l9);
} while (false);
$t231 = $l5 + 60; if ($t231 < 0 || $t231 + 4 > $__astroCompiler_N) __oob($t231);
$t232 = $l5 + 60; $t233 = ((unpack('V', $__astroCompiler_M, $t231)[1]) + $l9) & 0xFFFFFFFF; if ($t232 < 0 || $t232 + 4 > $__astroCompiler_N) __oob($t232);
$__astroCompiler_M[$t232] = chr($t233 & 255); $__astroCompiler_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroCompiler_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroCompiler_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l7 + 28; if ($t234 < 0 || $t234 + 4 > $__astroCompiler_N) __oob($t234);
$t235 = ($l6 >= (unpack('V', $__astroCompiler_M, $t234)[1]));
if ($t235) { break 3; }
$t236 = C2494::f2494($l11, $l6, 1100260);
C2863::f2863(($l5 + 80) & 0xFFFFFFFF, $l1, $t236, $l3, $l4);
$t237 = $l5 + 80; if ($t237 < 0 || $t237 + 4 > $__astroCompiler_N) __oob($t237);
$l9 = unpack('V', $__astroCompiler_M, $t237)[1];
$t238 = ($l9 !== 2);
if ($t238) { break 2; }
$t239 = $l0; $t240 = 2; if ($t239 < 0 || $t239 + 4 > $__astroCompiler_N) __oob($t239);
$__astroCompiler_M[$t239] = chr($t240 & 255); $__astroCompiler_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroCompiler_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroCompiler_M[$t239 + 3] = chr(($t240 >> 24) & 255);
break 9;
} while (false);
$t241 = $l5 + 60; if ($t241 < 0 || $t241 + 4 > $__astroCompiler_N) __oob($t241);
$t242 = $l5 + 56; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$l2 = unpack('V', $__astroCompiler_M, $t242)[1];
$l6 = ((unpack('V', $__astroCompiler_M, $t241)[1]) - $l2) & 0xFFFFFFFF;
break 6;
} while (false);
$t243 = $l5 + 88; if ($t243 < 0 || $t243 + 8 > $__astroCompiler_N) __oob($t243);
$l14 = unpack('e', $__astroCompiler_M, $t243)[1];
do {
$t244 = ($l9 !== 1);
if ($t244) { break 1; }
$t245 = $l5 + 84; if ($t245 < 0 || $t245 + 4 > $__astroCompiler_N) __oob($t245);
$l13 = unpack('V', $__astroCompiler_M, $t245)[1];
do {
$t246 = $l5 + 64; if ($t246 < 0 || $t246 + 4 > $__astroCompiler_N) __oob($t246);
$t247 = $l5 + 60; if ($t247 < 0 || $t247 + 4 > $__astroCompiler_N) __oob($t247);
$l10 = unpack('V', $__astroCompiler_M, $t247)[1];
$l9 = ((unpack('q', pack('e', $l14))[1]) & 0xFFFFFFFF);
$t248 = ((((unpack('V', $__astroCompiler_M, $t246)[1]) - $l10) & 0xFFFFFFFF) >= $l9);
if ($t248) { break 1; }
C7213::f7213(($l5 + 56) & 0xFFFFFFFF, $l9);
$t249 = $l5 + 60; if ($t249 < 0 || $t249 + 4 > $__astroCompiler_N) __oob($t249);
$l10 = unpack('V', $__astroCompiler_M, $t249)[1];
} while (false);
do {
$t250 = ($l9 === 0);
if ($t250) { break 1; }
__copy($__astroCompiler_M, $l10, $l13, $l9);
} while (false);
$t251 = $l5 + 60; if ($t251 < 0 || $t251 + 4 > $__astroCompiler_N) __oob($t251);
$t252 = $l5 + 60; $t253 = ((unpack('V', $__astroCompiler_M, $t251)[1]) + $l9) & 0xFFFFFFFF; if ($t252 < 0 || $t252 + 4 > $__astroCompiler_N) __oob($t252);
$__astroCompiler_M[$t252] = chr($t253 & 255); $__astroCompiler_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroCompiler_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroCompiler_M[$t252 + 3] = chr(($t253 >> 24) & 255);
break 2;
} while (false);
$t254 = $l5 + 72; $t255 = $l14; if ($t254 < 0 || $t254 + 8 > $__astroCompiler_N) __oob($t254);
__stb($__astroCompiler_M, $t254, pack('e', $t255));
C7078::f7078(($l5 + 80) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t256 = $l5 + 84; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$l13 = unpack('V', $__astroCompiler_M, $t256)[1];
do {
$t257 = $l5 + 64; if ($t257 < 0 || $t257 + 4 > $__astroCompiler_N) __oob($t257);
$t258 = $l5 + 60; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$l10 = unpack('V', $__astroCompiler_M, $t258)[1];
$t259 = $l5 + 88; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$l9 = unpack('V', $__astroCompiler_M, $t259)[1];
$t260 = ((((unpack('V', $__astroCompiler_M, $t257)[1]) - $l10) & 0xFFFFFFFF) >= $l9);
if ($t260) { break 1; }
C7213::f7213(($l5 + 56) & 0xFFFFFFFF, $l9);
$t261 = $l5 + 60; if ($t261 < 0 || $t261 + 4 > $__astroCompiler_N) __oob($t261);
$l10 = unpack('V', $__astroCompiler_M, $t261)[1];
} while (false);
do {
$t262 = ($l9 === 0);
if ($t262) { break 1; }
__copy($__astroCompiler_M, $l10, $l13, $l9);
} while (false);
$t263 = $l5 + 60; if ($t263 < 0 || $t263 + 4 > $__astroCompiler_N) __oob($t263);
$t264 = $l5 + 60; $t265 = ((unpack('V', $__astroCompiler_M, $t263)[1]) + $l9) & 0xFFFFFFFF; if ($t264 < 0 || $t264 + 4 > $__astroCompiler_N) __oob($t264);
$__astroCompiler_M[$t264] = chr($t265 & 255); $__astroCompiler_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroCompiler_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroCompiler_M[$t264 + 3] = chr(($t265 >> 24) & 255);
C20::f20(($l5 + 80) & 0xFFFFFFFF);
} while (false);
$l2 = ($l2 + 32) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t266 = $l0 + 8; $t267 = 9218868437227405312; if ($t266 < 0 || $t266 + 8 > $__astroCompiler_N) __oob($t266);
__st64($__astroCompiler_M, $t266, $t267);
$t268 = $l0; $t269 = 0; if ($t268 < 0 || $t268 + 4 > $__astroCompiler_N) __oob($t268);
$__astroCompiler_M[$t268] = chr($t269 & 255); $__astroCompiler_M[$t268 + 1] = chr(($t269 >> 8) & 255); $__astroCompiler_M[$t268 + 2] = chr(($t269 >> 16) & 255); $__astroCompiler_M[$t268 + 3] = chr(($t269 >> 24) & 255);
break 4;
} while (false);
$t270 = $l0 + 8; $t271 = 9221120237041090560; if ($t270 < 0 || $t270 + 8 > $__astroCompiler_N) __oob($t270);
__st64($__astroCompiler_M, $t270, $t271);
$t272 = $l0; $t273 = 0; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$__astroCompiler_M[$t272] = chr($t273 & 255); $__astroCompiler_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroCompiler_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroCompiler_M[$t272 + 3] = chr(($t273 >> 24) & 255);
break 3;
} while (false);
$t274 = $l0 + 4; $t275 = $l2; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$__astroCompiler_M[$t274] = chr($t275 & 255); $__astroCompiler_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroCompiler_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroCompiler_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l0; $t277 = 1; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$__astroCompiler_M[$t276] = chr($t277 & 255); $__astroCompiler_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroCompiler_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroCompiler_M[$t276 + 3] = chr(($t277 >> 24) & 255);
$t278 = $l0 + 8; $t279 = $l6; if ($t278 < 0 || $t278 + 4 > $__astroCompiler_N) __oob($t278);
$__astroCompiler_M[$t278] = chr($t279 & 255); $__astroCompiler_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroCompiler_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroCompiler_M[$t278 + 3] = chr(($t279 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t280 = $l1 + 12; if ($t280 < 0 || $t280 + 4 > $__astroCompiler_N) __oob($t280);
$t281 = ((unpack('V', $__astroCompiler_M, $t280)[1]) === 0);
if ($t281) { break 1; }
$t282 = $l2 + 4; if ($t282 < 0 || $t282 + 4 > $__astroCompiler_N) __oob($t282);
$l2 = unpack('V', $__astroCompiler_M, $t282)[1];
$t283 = $l2 + 16; if ($t283 < 0 || $t283 + 4 > $__astroCompiler_N) __oob($t283);
$l9 = unpack('V', $__astroCompiler_M, $t283)[1];
$t284 = $l2 + 12; if ($t284 < 0 || $t284 + 4 > $__astroCompiler_N) __oob($t284);
$t285 = C1219::f1219($l1, ($l9 << (32 & 63)) | (($l9 ^ (__rotl32((unpack('V', $__astroCompiler_M, $t284)[1]), 16)))), ($l2 + 8) & 0xFFFFFFFF);
$l2 = $t285;
$t286 = $l2;
if ($t286) { break 2; }
} while (false);
$t287 = $l0; $t288 = 2; if ($t287 < 0 || $t287 + 4 > $__astroCompiler_N) __oob($t287);
$__astroCompiler_M[$t287] = chr($t288 & 255); $__astroCompiler_M[$t287 + 1] = chr(($t288 >> 8) & 255); $__astroCompiler_M[$t287 + 2] = chr(($t288 >> 16) & 255); $__astroCompiler_M[$t287 + 3] = chr(($t288 >> 24) & 255);
break 2;
} while (false);
C6112::f6112(($l5 + 24) & 0xFFFFFFFF, $l6);
do {
$t289 = $l5 + 24; if ($t289 < 0 || $t289 + 4 > $__astroCompiler_N) __oob($t289);
$l6 = unpack('V', $__astroCompiler_M, $t289)[1];
$t290 = $l6;
if ($t290) { break 1; }
$t291 = $l0; $t292 = 2; if ($t291 < 0 || $t291 + 4 > $__astroCompiler_N) __oob($t291);
$__astroCompiler_M[$t291] = chr($t292 & 255); $__astroCompiler_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroCompiler_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroCompiler_M[$t291 + 3] = chr(($t292 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t293 = (($l2 + 4294967292) & 0xFFFFFFFF); if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$t294 = ((unpack('V', $__astroCompiler_M, $t293)[1]) === 0);
if ($t294) { break 1; }
$t295 = $l5 + 28; if ($t295 < 0 || $t295 + 4 > $__astroCompiler_N) __oob($t295);
$l9 = unpack('V', $__astroCompiler_M, $t295)[1];
$t296 = C6871::f6871($l2, $l6, $l9);
$l16 = $t296;
$t297 = $l5 + 60; $t298 = $l9; if ($t297 < 0 || $t297 + 4 > $__astroCompiler_N) __oob($t297);
$__astroCompiler_M[$t297] = chr($t298 & 255); $__astroCompiler_M[$t297 + 1] = chr(($t298 >> 8) & 255); $__astroCompiler_M[$t297 + 2] = chr(($t298 >> 16) & 255); $__astroCompiler_M[$t297 + 3] = chr(($t298 >> 24) & 255);
$t299 = $l5 + 56; $t300 = $l6; if ($t299 < 0 || $t299 + 4 > $__astroCompiler_N) __oob($t299);
$__astroCompiler_M[$t299] = chr($t300 & 255); $__astroCompiler_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroCompiler_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroCompiler_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$l17 = __mul64(((__shru64($l16, 25)) & 127), 72340172838076673);
$t301 = (($l2 + 4294967284) & 0xFFFFFFFF); if ($t301 < 0 || $t301 + 4 > $__astroCompiler_N) __oob($t301);
$l9 = unpack('V', $__astroCompiler_M, $t301)[1];
$l6 = $l9 & (($l16 & 0xFFFFFFFF));
$t302 = $l5 + 80; $t303 = ($l5 + 56) & 0xFFFFFFFF; if ($t302 < 0 || $t302 + 4 > $__astroCompiler_N) __oob($t302);
$__astroCompiler_M[$t302] = chr($t303 & 255); $__astroCompiler_M[$t302 + 1] = chr(($t303 >> 8) & 255); $__astroCompiler_M[$t302 + 2] = chr(($t303 >> 16) & 255); $__astroCompiler_M[$t302 + 3] = chr(($t303 >> 24) & 255);
$l2 = ((($l2) ? (($l2 + 4294967268) & 0xFFFFFFFF) : 0) + 12) & 0xFFFFFFFF;
$t304 = $l5 + 84; $t305 = $l2; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
$__astroCompiler_M[$t304] = chr($t305 & 255); $__astroCompiler_M[$t304 + 1] = chr(($t305 >> 8) & 255); $__astroCompiler_M[$t304 + 2] = chr(($t305 >> 16) & 255); $__astroCompiler_M[$t304 + 3] = chr(($t305 >> 24) & 255);
$t306 = $l2; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$l2 = unpack('V', $__astroCompiler_M, $t306)[1];
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t307 = (($l2 + $l6) & 0xFFFFFFFF); if ($t307 < 0 || $t307 + 8 > $__astroCompiler_N) __oob($t307);
$l18 = unpack('P', $__astroCompiler_M, $t307)[1];
$l16 = $l18 ^ $l17;
$l16 = (($l16 ^ -1) & (__add64($l16, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t308 = ($l16 === 0);
if ($t308) { break 2; }
$l8 = ((((((__ctz64($l16)) & 0xFFFFFFFF)) >> (3 & 31)) + $l6) & 0xFFFFFFFF) & $l9;
$t309 = C2636::f2636(($l5 + 80) & 0xFFFFFFFF, $l8);
$t310 = $t309;
if ($t310) { break 5; }
$l16 = (__add64($l16, -1)) & $l16;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t311 = (((int)(((($l18 & ($l18 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t311) { break 2; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l6 = (($l6 + $l10) & 0xFFFFFFFF) & $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t312 = $l0; $t313 = 2; if ($t312 < 0 || $t312 + 4 > $__astroCompiler_N) __oob($t312);
$__astroCompiler_M[$t312] = chr($t313 & 255); $__astroCompiler_M[$t312 + 1] = chr(($t313 >> 8) & 255); $__astroCompiler_M[$t312 + 2] = chr(($t313 >> 16) & 255); $__astroCompiler_M[$t312 + 3] = chr(($t313 >> 24) & 255);
break 2;
} while (false);
$l2 = ((($l2 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t314 = $l2 + 8; if ($t314 < 0 || $t314 + 8 > $__astroCompiler_N) __oob($t314);
$t315 = $l0 + 8; $t316 = unpack('P', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
__st64($__astroCompiler_M, $t315, $t316);
$t317 = $l2; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l0; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
} while (false);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
