<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C241 {
public static function f241($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 512) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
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
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l5 = ord($__astroCompiler_M[$t0]);
$l5 = ((($l5 > 29)) ? (($l5 + 4294967266) & 0xFFFFFFFF) : 26) & 255;
$t1 = $l5;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 18; } elseif ($t1 === 2) { break 18; } elseif ($t1 === 3) { break 18; } elseif ($t1 === 4) { break 18; } elseif ($t1 === 5) { break 18; } elseif ($t1 === 6) { break 18; } elseif ($t1 === 7) { break 5; } elseif ($t1 === 8) { break 6; } elseif ($t1 === 9) { break 18; } elseif ($t1 === 10) { break 7; } elseif ($t1 === 11) { break 18; } elseif ($t1 === 12) { break 8; } elseif ($t1 === 13) { break 18; } elseif ($t1 === 14) { break 18; } elseif ($t1 === 15) { break 18; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 2; } elseif ($t1 === 19) { break 10; } elseif ($t1 === 20) { break 18; } elseif ($t1 === 21) { break 11; } elseif ($t1 === 22) { break 8; } elseif ($t1 === 23) { break 8; } elseif ($t1 === 24) { break 8; } elseif ($t1 === 25) { break 17; } elseif ($t1 === 26) { break 3; } elseif ($t1 === 27) { break 4; } else { break 18; }
} while (false);
C239::f239($l0, ($l1 + 1) & 0xFFFFFFFF, $l2);
break 28;
} while (false);
C242::f242($l0, ($l1 + 4) & 0xFFFFFFFF, $l2, $l3);
break 27;
} while (false);
C243::f243($l0, $l1, $l2, $l3);
break 26;
} while (false);
C233::f233($l0, $l2, $l3, 0);
break 25;
} while (false);
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 35);
do {
$t2 = $l4 + 244; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 === 4294967294);
if ($t3) { break 1; }
$t4 = $l4 + 272; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l0 + 28; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 264; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 20; $t9 = unpack('P', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$t10 = $l4 + 256; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 12; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l4 + 248; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 25;
} while (false);
C244::f244(($l4 + 8) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l4 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C7459::f7459($l0, $l2, unpack('V', $__astroCompiler_M, $t18)[1], unpack('V', $__astroCompiler_M, $t19)[1], 1);
break 24;
} while (false);
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 46);
do {
$t20 = $l4 + 244; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = ($l5 === 4294967294);
if ($t21) { break 1; }
$t22 = $l4 + 272; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = $l0 + 28; $t24 = unpack('V', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 264; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 20; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 256; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 12; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l4 + 248; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 4; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l0; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 24;
} while (false);
C244::f244(($l4 + 16) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$t36 = $l4 + 16; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l4 + 20; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C7459::f7459($l0, $l2, unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1], 1);
break 23;
} while (false);
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 91);
do {
$t38 = $l4 + 244; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l5 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = ($l5 === 4294967294);
if ($t39) { break 1; }
$t40 = $l4 + 272; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 28; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4 + 264; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 20; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l4 + 256; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 12; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$t49 = $l4 + 248; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l0 + 4; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
$t52 = $l0; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 23;
} while (false);
do {
$t54 = C245::f245(($l1 + 4) & 0xFFFFFFFF, $l2);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = $l0 + 20; $t57 = 2147483648; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0; $t59 = 4294967295; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 23;
} while (false);
do {
$t60 = C246::f246(($l1 + 20) & 0xFFFFFFFF, $l2);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
$t62 = $l0 + 20; $t63 = 2147483648; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0; $t65 = 4294967295; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 23;
} while (false);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t66 = $l2 + 228; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$t67 = ord($__astroCompiler_M[$t66]);
if ($t67) { break 1; }
C10303::f10303(($l4 + 244) & 0xFFFFFFFF, $l5, $l2);
$t68 = $l4 + 244; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l5 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = ($l5 === 4294967294);
if ($t69) { break 20; }
$t70 = $l4 + 272; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0 + 28; $t72 = unpack('V', $__astroCompiler_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4 + 264; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 20; $t75 = unpack('P', $__astroCompiler_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
__st64($__astroCompiler_M, $t74, $t75);
$t76 = $l4 + 256; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 12; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l4 + 248; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l0 + 4; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l0; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 23;
} while (false);
$t84 = $l4 + 44; $t85 = 0; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l4 + 36; $t87 = 4294967296; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
C244::f244(($l4 + 24) & 0xFFFFFFFF, $l5);
$t88 = $l4 + 24; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l4 + 28; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = C9694::f9694(unpack('V', $__astroCompiler_M, $t88)[1], unpack('V', $__astroCompiler_M, $t89)[1], ($l4 + 36) & 0xFFFFFFFF);
$t91 = $t90;
if ($t91) { break 20; }
$t92 = $l4 + 188; $t93 = 0; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$__astroCompiler_M[$t92] = chr($t93 & 255); $__astroCompiler_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroCompiler_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroCompiler_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l4 + 196; $t95 = 512; if ($t94 < 0 || $t94 + 2 > $__astroCompiler_N) __oob($t94);
$__astroCompiler_M[$t94] = chr($t95 & 255); $__astroCompiler_M[$t94 + 1] = chr(($t95 >> 8) & 255);
$t96 = $l4 + 180; $t97 = 0; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
$t98 = $l4 + 108; $t99 = 2; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l4 + 64; $t101 = 0; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l4 + 240; $t103 = 0; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 232; $t105 = 4294967296; if ($t104 < 0 || $t104 + 8 > $__astroCompiler_N) __oob($t104);
__st64($__astroCompiler_M, $t104, $t105);
C10439::f10439(($l4 + 244) & 0xFFFFFFFF, ($l4 + 232) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
C10303::f10303(($l4 + 480) & 0xFFFFFFFF, $l5, ($l4 + 244) & 0xFFFFFFFF);
do {
$t106 = $l4 + 480; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$l5 = unpack('V', $__astroCompiler_M, $t106)[1];
$t107 = ($l5 === 4294967294);
if ($t107) { break 1; }
$t108 = $l4 + 508; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l4 + 224; $t110 = unpack('V', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l4 + 500; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l4 + 216; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
$t114 = $l4 + 492; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l4 + 208; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l4 + 484; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l4 + 200; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
C247::f247(($l4 + 244) & 0xFFFFFFFF);
C20::f20(($l4 + 232) & 0xFFFFFFFF);
$t120 = $l4 + 208; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$t121 = $l0 + 12; $t122 = unpack('V', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$__astroCompiler_M[$t121] = chr($t122 & 255); $__astroCompiler_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroCompiler_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroCompiler_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l4 + 200; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l0 + 4; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l0; $t127 = $l5; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l1 = ((($l4 + 200) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t128 = $l1; if ($t128 < 0 || $t128 + 8 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 16; $t130 = unpack('P', $__astroCompiler_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroCompiler_N) __oob($t129);
__st64($__astroCompiler_M, $t129, $t130);
$t131 = $l1 + 8; if ($t131 < 0 || $t131 + 8 > $__astroCompiler_N) __oob($t131);
$t132 = $l0 + 24; $t133 = unpack('P', $__astroCompiler_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroCompiler_N) __oob($t132);
__st64($__astroCompiler_M, $t132, $t133);
break 22;
} while (false);
$t134 = $l4 + 232; if ($t134 < 0 || $t134 + 8 > $__astroCompiler_N) __oob($t134);
$t135 = $l4 + 200; $t136 = unpack('P', $__astroCompiler_M, $t134)[1]; if ($t135 < 0 || $t135 + 8 > $__astroCompiler_N) __oob($t135);
__st64($__astroCompiler_M, $t135, $t136);
$t137 = $l4 + 240; if ($t137 < 0 || $t137 + 4 > $__astroCompiler_N) __oob($t137);
$t138 = $l4 + 208; $t139 = unpack('V', $__astroCompiler_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
C247::f247(($l4 + 244) & 0xFFFFFFFF);
$t140 = $l4 + 208; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$l5 = unpack('V', $__astroCompiler_M, $t140)[1];
$t141 = $l4 + 56; $t142 = $l5; if ($t141 < 0 || $t141 + 4 > $__astroCompiler_N) __oob($t141);
$__astroCompiler_M[$t141] = chr($t142 & 255); $__astroCompiler_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroCompiler_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroCompiler_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l4 + 200; if ($t143 < 0 || $t143 + 8 > $__astroCompiler_N) __oob($t143);
$t144 = $l4 + 48; $t145 = unpack('P', $__astroCompiler_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroCompiler_N) __oob($t144);
__st64($__astroCompiler_M, $t144, $t145);
do {
do {
do {
$t146 = $l4 + 44; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$l3 = unpack('V', $__astroCompiler_M, $t146)[1];
$t147 = ($l3 === 0);
if ($t147) { break 1; }
$t148 = ($l3 < $l5);
if ($t148) { break 2; }
} while (false);
$t149 = $l4 + 52; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t149)[1], $l5);
$t150 = $l4 + 244; if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$l5 = unpack('V', $__astroCompiler_M, $t150)[1];
$t151 = ($l5 === 4294967294);
if ($t151) { break 20; }
$t152 = $l4 + 272; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = $l0 + 28; $t154 = unpack('V', $__astroCompiler_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroCompiler_N) __oob($t153);
$__astroCompiler_M[$t153] = chr($t154 & 255); $__astroCompiler_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroCompiler_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroCompiler_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l4 + 264; if ($t155 < 0 || $t155 + 8 > $__astroCompiler_N) __oob($t155);
$t156 = $l0 + 20; $t157 = unpack('P', $__astroCompiler_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroCompiler_N) __oob($t156);
__st64($__astroCompiler_M, $t156, $t157);
$t158 = $l4 + 256; if ($t158 < 0 || $t158 + 8 > $__astroCompiler_N) __oob($t158);
$t159 = $l0 + 12; $t160 = unpack('P', $__astroCompiler_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroCompiler_N) __oob($t159);
__st64($__astroCompiler_M, $t159, $t160);
$t161 = $l4 + 248; if ($t161 < 0 || $t161 + 8 > $__astroCompiler_N) __oob($t161);
$t162 = $l0 + 4; $t163 = unpack('P', $__astroCompiler_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroCompiler_N) __oob($t162);
__st64($__astroCompiler_M, $t162, $t163);
break 2;
} while (false);
$t164 = $l4 + 40; if ($t164 < 0 || $t164 + 4 > $__astroCompiler_N) __oob($t164);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t164)[1], $l3);
$t165 = $l4 + 244; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$l5 = unpack('V', $__astroCompiler_M, $t165)[1];
$t166 = ($l5 === 4294967294);
if ($t166) { break 19; }
$t167 = $l4 + 272; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$t168 = $l0 + 28; $t169 = unpack('V', $__astroCompiler_M, $t167)[1]; if ($t168 < 0 || $t168 + 4 > $__astroCompiler_N) __oob($t168);
$__astroCompiler_M[$t168] = chr($t169 & 255); $__astroCompiler_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroCompiler_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroCompiler_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l4 + 264; if ($t170 < 0 || $t170 + 8 > $__astroCompiler_N) __oob($t170);
$t171 = $l0 + 20; $t172 = unpack('P', $__astroCompiler_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroCompiler_N) __oob($t171);
__st64($__astroCompiler_M, $t171, $t172);
$t173 = $l4 + 256; if ($t173 < 0 || $t173 + 8 > $__astroCompiler_N) __oob($t173);
$t174 = $l0 + 12; $t175 = unpack('P', $__astroCompiler_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroCompiler_N) __oob($t174);
__st64($__astroCompiler_M, $t174, $t175);
$t176 = $l4 + 248; if ($t176 < 0 || $t176 + 8 > $__astroCompiler_N) __oob($t176);
$t177 = $l0 + 4; $t178 = unpack('P', $__astroCompiler_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroCompiler_N) __oob($t177);
__st64($__astroCompiler_M, $t177, $t178);
} while (false);
$t179 = $l0; $t180 = $l5; if ($t179 < 0 || $t179 + 4 > $__astroCompiler_N) __oob($t179);
$__astroCompiler_M[$t179] = chr($t180 & 255); $__astroCompiler_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroCompiler_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroCompiler_M[$t179 + 3] = chr(($t180 >> 24) & 255);
C20::f20(($l4 + 48) & 0xFFFFFFFF);
break 21;
} while (false);
$t181 = ($l5 + 4294967274) & 0xFFFFFFFF;
if ($t181 === 0) { break 5; } elseif ($t181 === 1) { break 6; } elseif ($t181 === 2) { break 7; } else { break 4; }
} while (false);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
$t182 = C164::f164($l5, $l2, 1);
$t183 = $t182;
if ($t183) { break 15; }
do {
$t184 = C165::f165($l5, $l2);
$t185 = ($t184 === 0);
if ($t185) { break 1; }
$t186 = $l0 + 20; $t187 = 2147483648; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l0; $t189 = 4294967295; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
break 21;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080184, 4);
do {
$t190 = $l4 + 244; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$l5 = unpack('V', $__astroCompiler_M, $t190)[1];
$t191 = ($l5 === 4294967294);
if ($t191) { break 1; }
$t192 = $l4 + 272; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$t193 = $l0 + 28; $t194 = unpack('V', $__astroCompiler_M, $t192)[1]; if ($t193 < 0 || $t193 + 4 > $__astroCompiler_N) __oob($t193);
$__astroCompiler_M[$t193] = chr($t194 & 255); $__astroCompiler_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroCompiler_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroCompiler_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l4 + 264; if ($t195 < 0 || $t195 + 8 > $__astroCompiler_N) __oob($t195);
$t196 = $l0 + 20; $t197 = unpack('P', $__astroCompiler_M, $t195)[1]; if ($t196 < 0 || $t196 + 8 > $__astroCompiler_N) __oob($t196);
__st64($__astroCompiler_M, $t196, $t197);
$t198 = $l4 + 256; if ($t198 < 0 || $t198 + 8 > $__astroCompiler_N) __oob($t198);
$t199 = $l0 + 12; $t200 = unpack('P', $__astroCompiler_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroCompiler_N) __oob($t199);
__st64($__astroCompiler_M, $t199, $t200);
$t201 = $l4 + 248; if ($t201 < 0 || $t201 + 8 > $__astroCompiler_N) __oob($t201);
$t202 = $l0 + 4; $t203 = unpack('P', $__astroCompiler_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroCompiler_N) __oob($t202);
__st64($__astroCompiler_M, $t202, $t203);
$t204 = $l0; $t205 = $l5; if ($t204 < 0 || $t204 + 4 > $__astroCompiler_N) __oob($t204);
$__astroCompiler_M[$t204] = chr($t205 & 255); $__astroCompiler_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroCompiler_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroCompiler_M[$t204 + 3] = chr(($t205 >> 24) & 255);
break 21;
} while (false);
$t206 = $l1 + 4; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$l5 = unpack('V', $__astroCompiler_M, $t206)[1];
$t207 = $l1 + 8; if ($t207 < 0 || $t207 + 4 > $__astroCompiler_N) __oob($t207);
C237::f237(($l4 + 244) & 0xFFFFFFFF, $l5, ($l5 + (__mul32((unpack('V', $__astroCompiler_M, $t207)[1]), 20))) & 0xFFFFFFFF, $l2, $l3, 1);
do {
$t208 = $l4 + 244; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l1 = unpack('V', $__astroCompiler_M, $t208)[1];
$t209 = ($l1 === 4294967294);
if ($t209) { break 1; }
$t210 = $l4 + 272; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$t211 = $l0 + 28; $t212 = unpack('V', $__astroCompiler_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroCompiler_N) __oob($t211);
$__astroCompiler_M[$t211] = chr($t212 & 255); $__astroCompiler_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroCompiler_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroCompiler_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l4 + 264; if ($t213 < 0 || $t213 + 8 > $__astroCompiler_N) __oob($t213);
$t214 = $l0 + 20; $t215 = unpack('P', $__astroCompiler_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroCompiler_N) __oob($t214);
__st64($__astroCompiler_M, $t214, $t215);
$t216 = $l4 + 256; if ($t216 < 0 || $t216 + 8 > $__astroCompiler_N) __oob($t216);
$t217 = $l0 + 12; $t218 = unpack('P', $__astroCompiler_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroCompiler_N) __oob($t217);
__st64($__astroCompiler_M, $t217, $t218);
$t219 = $l4 + 248; if ($t219 < 0 || $t219 + 8 > $__astroCompiler_N) __oob($t219);
$t220 = $l0 + 4; $t221 = unpack('P', $__astroCompiler_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroCompiler_N) __oob($t220);
__st64($__astroCompiler_M, $t220, $t221);
$t222 = $l0; $t223 = $l1; if ($t222 < 0 || $t222 + 4 > $__astroCompiler_N) __oob($t222);
$__astroCompiler_M[$t222] = chr($t223 & 255); $__astroCompiler_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroCompiler_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroCompiler_M[$t222 + 3] = chr(($t223 >> 24) & 255);
break 21;
} while (false);
C7486::f7486($l0, $l2, 41);
break 20;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080188, 10);
do {
$t224 = $l4 + 244; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$l5 = unpack('V', $__astroCompiler_M, $t224)[1];
$t225 = ($l5 === 4294967294);
if ($t225) { break 1; }
$t226 = $l4 + 272; if ($t226 < 0 || $t226 + 4 > $__astroCompiler_N) __oob($t226);
$t227 = $l0 + 28; $t228 = unpack('V', $__astroCompiler_M, $t226)[1]; if ($t227 < 0 || $t227 + 4 > $__astroCompiler_N) __oob($t227);
$__astroCompiler_M[$t227] = chr($t228 & 255); $__astroCompiler_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroCompiler_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroCompiler_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l4 + 264; if ($t229 < 0 || $t229 + 8 > $__astroCompiler_N) __oob($t229);
$t230 = $l0 + 20; $t231 = unpack('P', $__astroCompiler_M, $t229)[1]; if ($t230 < 0 || $t230 + 8 > $__astroCompiler_N) __oob($t230);
__st64($__astroCompiler_M, $t230, $t231);
$t232 = $l4 + 256; if ($t232 < 0 || $t232 + 8 > $__astroCompiler_N) __oob($t232);
$t233 = $l0 + 12; $t234 = unpack('P', $__astroCompiler_M, $t232)[1]; if ($t233 < 0 || $t233 + 8 > $__astroCompiler_N) __oob($t233);
__st64($__astroCompiler_M, $t233, $t234);
$t235 = $l4 + 248; if ($t235 < 0 || $t235 + 8 > $__astroCompiler_N) __oob($t235);
$t236 = $l0 + 4; $t237 = unpack('P', $__astroCompiler_M, $t235)[1]; if ($t236 < 0 || $t236 + 8 > $__astroCompiler_N) __oob($t236);
__st64($__astroCompiler_M, $t236, $t237);
$t238 = $l0; $t239 = $l5; if ($t238 < 0 || $t238 + 4 > $__astroCompiler_N) __oob($t238);
$__astroCompiler_M[$t238] = chr($t239 & 255); $__astroCompiler_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroCompiler_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroCompiler_M[$t238 + 3] = chr(($t239 >> 24) & 255);
break 20;
} while (false);
C248::f248(($l4 + 244) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t240 = $l4 + 244; if ($t240 < 0 || $t240 + 4 > $__astroCompiler_N) __oob($t240);
$l1 = unpack('V', $__astroCompiler_M, $t240)[1];
$t241 = ($l1 === 4294967294);
if ($t241) { break 1; }
$t242 = $l4 + 272; if ($t242 < 0 || $t242 + 4 > $__astroCompiler_N) __oob($t242);
$t243 = $l0 + 28; $t244 = unpack('V', $__astroCompiler_M, $t242)[1]; if ($t243 < 0 || $t243 + 4 > $__astroCompiler_N) __oob($t243);
$__astroCompiler_M[$t243] = chr($t244 & 255); $__astroCompiler_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroCompiler_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroCompiler_M[$t243 + 3] = chr(($t244 >> 24) & 255);
$t245 = $l4 + 264; if ($t245 < 0 || $t245 + 8 > $__astroCompiler_N) __oob($t245);
$t246 = $l0 + 20; $t247 = unpack('P', $__astroCompiler_M, $t245)[1]; if ($t246 < 0 || $t246 + 8 > $__astroCompiler_N) __oob($t246);
__st64($__astroCompiler_M, $t246, $t247);
$t248 = $l4 + 256; if ($t248 < 0 || $t248 + 8 > $__astroCompiler_N) __oob($t248);
$t249 = $l0 + 12; $t250 = unpack('P', $__astroCompiler_M, $t248)[1]; if ($t249 < 0 || $t249 + 8 > $__astroCompiler_N) __oob($t249);
__st64($__astroCompiler_M, $t249, $t250);
$t251 = $l4 + 248; if ($t251 < 0 || $t251 + 8 > $__astroCompiler_N) __oob($t251);
$t252 = $l0 + 4; $t253 = unpack('P', $__astroCompiler_M, $t251)[1]; if ($t252 < 0 || $t252 + 8 > $__astroCompiler_N) __oob($t252);
__st64($__astroCompiler_M, $t252, $t253);
$t254 = $l0; $t255 = $l1; if ($t254 < 0 || $t254 + 4 > $__astroCompiler_N) __oob($t254);
$__astroCompiler_M[$t254] = chr($t255 & 255); $__astroCompiler_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroCompiler_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroCompiler_M[$t254 + 3] = chr(($t255 >> 24) & 255);
break 20;
} while (false);
C7486::f7486($l0, $l2, 41);
break 19;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080198, 5);
do {
$t256 = $l4 + 244; if ($t256 < 0 || $t256 + 4 > $__astroCompiler_N) __oob($t256);
$l5 = unpack('V', $__astroCompiler_M, $t256)[1];
$t257 = ($l5 === 4294967294);
if ($t257) { break 1; }
$t258 = $l4 + 272; if ($t258 < 0 || $t258 + 4 > $__astroCompiler_N) __oob($t258);
$t259 = $l0 + 28; $t260 = unpack('V', $__astroCompiler_M, $t258)[1]; if ($t259 < 0 || $t259 + 4 > $__astroCompiler_N) __oob($t259);
$__astroCompiler_M[$t259] = chr($t260 & 255); $__astroCompiler_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroCompiler_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroCompiler_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l4 + 264; if ($t261 < 0 || $t261 + 8 > $__astroCompiler_N) __oob($t261);
$t262 = $l0 + 20; $t263 = unpack('P', $__astroCompiler_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroCompiler_N) __oob($t262);
__st64($__astroCompiler_M, $t262, $t263);
$t264 = $l4 + 256; if ($t264 < 0 || $t264 + 8 > $__astroCompiler_N) __oob($t264);
$t265 = $l0 + 12; $t266 = unpack('P', $__astroCompiler_M, $t264)[1]; if ($t265 < 0 || $t265 + 8 > $__astroCompiler_N) __oob($t265);
__st64($__astroCompiler_M, $t265, $t266);
$t267 = $l4 + 248; if ($t267 < 0 || $t267 + 8 > $__astroCompiler_N) __oob($t267);
$t268 = $l0 + 4; $t269 = unpack('P', $__astroCompiler_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroCompiler_N) __oob($t268);
__st64($__astroCompiler_M, $t268, $t269);
$t270 = $l0; $t271 = $l5; if ($t270 < 0 || $t270 + 4 > $__astroCompiler_N) __oob($t270);
$__astroCompiler_M[$t270] = chr($t271 & 255); $__astroCompiler_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroCompiler_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroCompiler_M[$t270 + 3] = chr(($t271 >> 24) & 255);
break 19;
} while (false);
do {
$t272 = $l1 + 4; if ($t272 < 0 || $t272 + 4 > $__astroCompiler_N) __oob($t272);
$t273 = ((unpack('V', $__astroCompiler_M, $t272)[1]) === 4294967295);
if ($t273) { break 1; }
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 40);
do {
$t274 = $l4 + 244; if ($t274 < 0 || $t274 + 4 > $__astroCompiler_N) __oob($t274);
$l5 = unpack('V', $__astroCompiler_M, $t274)[1];
$t275 = ($l5 === 4294967294);
if ($t275) { break 1; }
$t276 = $l4 + 272; if ($t276 < 0 || $t276 + 4 > $__astroCompiler_N) __oob($t276);
$t277 = $l0 + 28; $t278 = unpack('V', $__astroCompiler_M, $t276)[1]; if ($t277 < 0 || $t277 + 4 > $__astroCompiler_N) __oob($t277);
$__astroCompiler_M[$t277] = chr($t278 & 255); $__astroCompiler_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroCompiler_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroCompiler_M[$t277 + 3] = chr(($t278 >> 24) & 255);
$t279 = $l4 + 264; if ($t279 < 0 || $t279 + 8 > $__astroCompiler_N) __oob($t279);
$t280 = $l0 + 20; $t281 = unpack('P', $__astroCompiler_M, $t279)[1]; if ($t280 < 0 || $t280 + 8 > $__astroCompiler_N) __oob($t280);
__st64($__astroCompiler_M, $t280, $t281);
$t282 = $l4 + 256; if ($t282 < 0 || $t282 + 8 > $__astroCompiler_N) __oob($t282);
$t283 = $l0 + 12; $t284 = unpack('P', $__astroCompiler_M, $t282)[1]; if ($t283 < 0 || $t283 + 8 > $__astroCompiler_N) __oob($t283);
__st64($__astroCompiler_M, $t283, $t284);
$t285 = $l4 + 248; if ($t285 < 0 || $t285 + 8 > $__astroCompiler_N) __oob($t285);
$t286 = $l0 + 4; $t287 = unpack('P', $__astroCompiler_M, $t285)[1]; if ($t286 < 0 || $t286 + 8 > $__astroCompiler_N) __oob($t286);
__st64($__astroCompiler_M, $t286, $t287);
$t288 = $l0; $t289 = $l5; if ($t288 < 0 || $t288 + 4 > $__astroCompiler_N) __oob($t288);
$__astroCompiler_M[$t288] = chr($t289 & 255); $__astroCompiler_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroCompiler_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroCompiler_M[$t288 + 3] = chr(($t289 >> 24) & 255);
break 20;
} while (false);
C248::f248(($l4 + 244) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t290 = $l4 + 244; if ($t290 < 0 || $t290 + 4 > $__astroCompiler_N) __oob($t290);
$l1 = unpack('V', $__astroCompiler_M, $t290)[1];
$t291 = ($l1 === 4294967294);
if ($t291) { break 1; }
$t292 = $l4 + 272; if ($t292 < 0 || $t292 + 4 > $__astroCompiler_N) __oob($t292);
$t293 = $l0 + 28; $t294 = unpack('V', $__astroCompiler_M, $t292)[1]; if ($t293 < 0 || $t293 + 4 > $__astroCompiler_N) __oob($t293);
$__astroCompiler_M[$t293] = chr($t294 & 255); $__astroCompiler_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroCompiler_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroCompiler_M[$t293 + 3] = chr(($t294 >> 24) & 255);
$t295 = $l4 + 264; if ($t295 < 0 || $t295 + 8 > $__astroCompiler_N) __oob($t295);
$t296 = $l0 + 20; $t297 = unpack('P', $__astroCompiler_M, $t295)[1]; if ($t296 < 0 || $t296 + 8 > $__astroCompiler_N) __oob($t296);
__st64($__astroCompiler_M, $t296, $t297);
$t298 = $l4 + 256; if ($t298 < 0 || $t298 + 8 > $__astroCompiler_N) __oob($t298);
$t299 = $l0 + 12; $t300 = unpack('P', $__astroCompiler_M, $t298)[1]; if ($t299 < 0 || $t299 + 8 > $__astroCompiler_N) __oob($t299);
__st64($__astroCompiler_M, $t299, $t300);
$t301 = $l4 + 248; if ($t301 < 0 || $t301 + 8 > $__astroCompiler_N) __oob($t301);
$t302 = $l0 + 4; $t303 = unpack('P', $__astroCompiler_M, $t301)[1]; if ($t302 < 0 || $t302 + 8 > $__astroCompiler_N) __oob($t302);
__st64($__astroCompiler_M, $t302, $t303);
$t304 = $l0; $t305 = $l1; if ($t304 < 0 || $t304 + 4 > $__astroCompiler_N) __oob($t304);
$__astroCompiler_M[$t304] = chr($t305 & 255); $__astroCompiler_M[$t304 + 1] = chr(($t305 >> 8) & 255); $__astroCompiler_M[$t304 + 2] = chr(($t305 >> 16) & 255); $__astroCompiler_M[$t304 + 3] = chr(($t305 >> 24) & 255);
break 20;
} while (false);
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 41);
$t306 = $l4 + 244; if ($t306 < 0 || $t306 + 4 > $__astroCompiler_N) __oob($t306);
$l1 = unpack('V', $__astroCompiler_M, $t306)[1];
$t307 = ($l1 === 4294967294);
if ($t307) { break 1; }
$t308 = $l4 + 272; if ($t308 < 0 || $t308 + 4 > $__astroCompiler_N) __oob($t308);
$t309 = $l0 + 28; $t310 = unpack('V', $__astroCompiler_M, $t308)[1]; if ($t309 < 0 || $t309 + 4 > $__astroCompiler_N) __oob($t309);
$__astroCompiler_M[$t309] = chr($t310 & 255); $__astroCompiler_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroCompiler_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroCompiler_M[$t309 + 3] = chr(($t310 >> 24) & 255);
$t311 = $l4 + 264; if ($t311 < 0 || $t311 + 8 > $__astroCompiler_N) __oob($t311);
$t312 = $l0 + 20; $t313 = unpack('P', $__astroCompiler_M, $t311)[1]; if ($t312 < 0 || $t312 + 8 > $__astroCompiler_N) __oob($t312);
__st64($__astroCompiler_M, $t312, $t313);
$t314 = $l4 + 256; if ($t314 < 0 || $t314 + 8 > $__astroCompiler_N) __oob($t314);
$t315 = $l0 + 12; $t316 = unpack('P', $__astroCompiler_M, $t314)[1]; if ($t315 < 0 || $t315 + 8 > $__astroCompiler_N) __oob($t315);
__st64($__astroCompiler_M, $t315, $t316);
$t317 = $l4 + 248; if ($t317 < 0 || $t317 + 8 > $__astroCompiler_N) __oob($t317);
$t318 = $l0 + 4; $t319 = unpack('P', $__astroCompiler_M, $t317)[1]; if ($t318 < 0 || $t318 + 8 > $__astroCompiler_N) __oob($t318);
__st64($__astroCompiler_M, $t318, $t319);
$t320 = $l0; $t321 = $l1; if ($t320 < 0 || $t320 + 4 > $__astroCompiler_N) __oob($t320);
$__astroCompiler_M[$t320] = chr($t321 & 255); $__astroCompiler_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroCompiler_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroCompiler_M[$t320 + 3] = chr(($t321 >> 24) & 255);
break 19;
} while (false);
$t322 = $l0; $t323 = 4294967294; if ($t322 < 0 || $t322 + 4 > $__astroCompiler_N) __oob($t322);
$__astroCompiler_M[$t322] = chr($t323 & 255); $__astroCompiler_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroCompiler_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroCompiler_M[$t322 + 3] = chr(($t323 >> 24) & 255);
break 18;
} while (false);
$t324 = ($l5 !== 12);
if ($t324) { break 7; }
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080203, 5);
$t325 = $l4 + 244; if ($t325 < 0 || $t325 + 4 > $__astroCompiler_N) __oob($t325);
$l5 = unpack('V', $__astroCompiler_M, $t325)[1];
$t326 = ($l5 === 4294967294);
if ($t326) { break 4; }
$t327 = $l4 + 272; if ($t327 < 0 || $t327 + 4 > $__astroCompiler_N) __oob($t327);
$t328 = $l0 + 28; $t329 = unpack('V', $__astroCompiler_M, $t327)[1]; if ($t328 < 0 || $t328 + 4 > $__astroCompiler_N) __oob($t328);
$__astroCompiler_M[$t328] = chr($t329 & 255); $__astroCompiler_M[$t328 + 1] = chr(($t329 >> 8) & 255); $__astroCompiler_M[$t328 + 2] = chr(($t329 >> 16) & 255); $__astroCompiler_M[$t328 + 3] = chr(($t329 >> 24) & 255);
$t330 = $l4 + 264; if ($t330 < 0 || $t330 + 8 > $__astroCompiler_N) __oob($t330);
$t331 = $l0 + 20; $t332 = unpack('P', $__astroCompiler_M, $t330)[1]; if ($t331 < 0 || $t331 + 8 > $__astroCompiler_N) __oob($t331);
__st64($__astroCompiler_M, $t331, $t332);
$t333 = $l4 + 256; if ($t333 < 0 || $t333 + 8 > $__astroCompiler_N) __oob($t333);
$t334 = $l0 + 12; $t335 = unpack('P', $__astroCompiler_M, $t333)[1]; if ($t334 < 0 || $t334 + 8 > $__astroCompiler_N) __oob($t334);
__st64($__astroCompiler_M, $t334, $t335);
$t336 = $l4 + 248; if ($t336 < 0 || $t336 + 8 > $__astroCompiler_N) __oob($t336);
$t337 = $l0 + 4; $t338 = unpack('P', $__astroCompiler_M, $t336)[1]; if ($t337 < 0 || $t337 + 8 > $__astroCompiler_N) __oob($t337);
__st64($__astroCompiler_M, $t337, $t338);
$t339 = $l0; $t340 = $l5; if ($t339 < 0 || $t339 + 4 > $__astroCompiler_N) __oob($t339);
$__astroCompiler_M[$t339] = chr($t340 & 255); $__astroCompiler_M[$t339 + 1] = chr(($t340 >> 8) & 255); $__astroCompiler_M[$t339 + 2] = chr(($t340 >> 16) & 255); $__astroCompiler_M[$t339 + 3] = chr(($t340 >> 24) & 255);
break 17;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080208, 7);
$t341 = $l4 + 244; if ($t341 < 0 || $t341 + 4 > $__astroCompiler_N) __oob($t341);
$l5 = unpack('V', $__astroCompiler_M, $t341)[1];
$t342 = ($l5 === 4294967294);
if ($t342) { break 3; }
$t343 = $l4 + 272; if ($t343 < 0 || $t343 + 4 > $__astroCompiler_N) __oob($t343);
$t344 = $l0 + 28; $t345 = unpack('V', $__astroCompiler_M, $t343)[1]; if ($t344 < 0 || $t344 + 4 > $__astroCompiler_N) __oob($t344);
$__astroCompiler_M[$t344] = chr($t345 & 255); $__astroCompiler_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroCompiler_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroCompiler_M[$t344 + 3] = chr(($t345 >> 24) & 255);
$t346 = $l4 + 264; if ($t346 < 0 || $t346 + 8 > $__astroCompiler_N) __oob($t346);
$t347 = $l0 + 20; $t348 = unpack('P', $__astroCompiler_M, $t346)[1]; if ($t347 < 0 || $t347 + 8 > $__astroCompiler_N) __oob($t347);
__st64($__astroCompiler_M, $t347, $t348);
$t349 = $l4 + 256; if ($t349 < 0 || $t349 + 8 > $__astroCompiler_N) __oob($t349);
$t350 = $l0 + 12; $t351 = unpack('P', $__astroCompiler_M, $t349)[1]; if ($t350 < 0 || $t350 + 8 > $__astroCompiler_N) __oob($t350);
__st64($__astroCompiler_M, $t350, $t351);
$t352 = $l4 + 248; if ($t352 < 0 || $t352 + 8 > $__astroCompiler_N) __oob($t352);
$t353 = $l0 + 4; $t354 = unpack('P', $__astroCompiler_M, $t352)[1]; if ($t353 < 0 || $t353 + 8 > $__astroCompiler_N) __oob($t353);
__st64($__astroCompiler_M, $t353, $t354);
$t355 = $l0; $t356 = $l5; if ($t355 < 0 || $t355 + 4 > $__astroCompiler_N) __oob($t355);
$__astroCompiler_M[$t355] = chr($t356 & 255); $__astroCompiler_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroCompiler_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroCompiler_M[$t355 + 3] = chr(($t356 >> 24) & 255);
break 16;
} while (false);
do {
do {
do {
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$t357 = C10894::f10894($l5);
$t358 = $t357;
if ($t358) { break 1; }
$t359 = $l2 + 232; if ($t359 < 0 || $t359 + 1 > $__astroCompiler_N) __oob($t359);
$l5 = ord($__astroCompiler_M[$t359]);
$t360 = $l4 + 64; $t361 = $l5; if ($t360 < 0 || $t360 + 1 > $__astroCompiler_N) __oob($t360);
$__astroCompiler_M[$t360] = chr($t361 & 255);
$t362 = $l5 & 6;
if ($t362) { break 2; }
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080120, 4);
$t363 = $l4 + 244; if ($t363 < 0 || $t363 + 4 > $__astroCompiler_N) __oob($t363);
$l5 = unpack('V', $__astroCompiler_M, $t363)[1];
$t364 = ($l5 === 4294967294);
if ($t364) { break 5; }
$t365 = $l4 + 272; if ($t365 < 0 || $t365 + 4 > $__astroCompiler_N) __oob($t365);
$t366 = $l0 + 28; $t367 = unpack('V', $__astroCompiler_M, $t365)[1]; if ($t366 < 0 || $t366 + 4 > $__astroCompiler_N) __oob($t366);
$__astroCompiler_M[$t366] = chr($t367 & 255); $__astroCompiler_M[$t366 + 1] = chr(($t367 >> 8) & 255); $__astroCompiler_M[$t366 + 2] = chr(($t367 >> 16) & 255); $__astroCompiler_M[$t366 + 3] = chr(($t367 >> 24) & 255);
$t368 = $l4 + 264; if ($t368 < 0 || $t368 + 8 > $__astroCompiler_N) __oob($t368);
$t369 = $l0 + 20; $t370 = unpack('P', $__astroCompiler_M, $t368)[1]; if ($t369 < 0 || $t369 + 8 > $__astroCompiler_N) __oob($t369);
__st64($__astroCompiler_M, $t369, $t370);
$t371 = $l4 + 256; if ($t371 < 0 || $t371 + 8 > $__astroCompiler_N) __oob($t371);
$t372 = $l0 + 12; $t373 = unpack('P', $__astroCompiler_M, $t371)[1]; if ($t372 < 0 || $t372 + 8 > $__astroCompiler_N) __oob($t372);
__st64($__astroCompiler_M, $t372, $t373);
$t374 = $l4 + 248; if ($t374 < 0 || $t374 + 8 > $__astroCompiler_N) __oob($t374);
$t375 = $l0 + 4; $t376 = unpack('P', $__astroCompiler_M, $t374)[1]; if ($t375 < 0 || $t375 + 8 > $__astroCompiler_N) __oob($t375);
__st64($__astroCompiler_M, $t375, $t376);
break 12;
} while (false);
$t377 = $l1 + 8; if ($t377 < 0 || $t377 + 4 > $__astroCompiler_N) __oob($t377);
$t378 = ((unpack('V', $__astroCompiler_M, $t377)[1]) === 0);
if ($t378) { break 8; }
$t379 = $l5; if ($t379 < 0 || $t379 + 4 > $__astroCompiler_N) __oob($t379);
C236::f236(($l4 + 244) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t379)[1], $l2, $l3, 0);
$t380 = $l4 + 244; if ($t380 < 0 || $t380 + 4 > $__astroCompiler_N) __oob($t380);
$l1 = unpack('V', $__astroCompiler_M, $t380)[1];
$t381 = ($l1 === 4294967294);
if ($t381) { break 2; }
$t382 = $l4 + 272; if ($t382 < 0 || $t382 + 4 > $__astroCompiler_N) __oob($t382);
$t383 = $l0 + 28; $t384 = unpack('V', $__astroCompiler_M, $t382)[1]; if ($t383 < 0 || $t383 + 4 > $__astroCompiler_N) __oob($t383);
$__astroCompiler_M[$t383] = chr($t384 & 255); $__astroCompiler_M[$t383 + 1] = chr(($t384 >> 8) & 255); $__astroCompiler_M[$t383 + 2] = chr(($t384 >> 16) & 255); $__astroCompiler_M[$t383 + 3] = chr(($t384 >> 24) & 255);
$t385 = $l4 + 264; if ($t385 < 0 || $t385 + 8 > $__astroCompiler_N) __oob($t385);
$t386 = $l0 + 20; $t387 = unpack('P', $__astroCompiler_M, $t385)[1]; if ($t386 < 0 || $t386 + 8 > $__astroCompiler_N) __oob($t386);
__st64($__astroCompiler_M, $t386, $t387);
$t388 = $l4 + 256; if ($t388 < 0 || $t388 + 8 > $__astroCompiler_N) __oob($t388);
$t389 = $l0 + 12; $t390 = unpack('P', $__astroCompiler_M, $t388)[1]; if ($t389 < 0 || $t389 + 8 > $__astroCompiler_N) __oob($t389);
__st64($__astroCompiler_M, $t389, $t390);
$t391 = $l4 + 248; if ($t391 < 0 || $t391 + 8 > $__astroCompiler_N) __oob($t391);
$t392 = $l0 + 4; $t393 = unpack('P', $__astroCompiler_M, $t391)[1]; if ($t392 < 0 || $t392 + 8 > $__astroCompiler_N) __oob($t392);
__st64($__astroCompiler_M, $t392, $t393);
$t394 = $l0; $t395 = $l1; if ($t394 < 0 || $t394 + 4 > $__astroCompiler_N) __oob($t394);
$__astroCompiler_M[$t394] = chr($t395 & 255); $__astroCompiler_M[$t394 + 1] = chr(($t395 >> 8) & 255); $__astroCompiler_M[$t394 + 2] = chr(($t395 >> 16) & 255); $__astroCompiler_M[$t394 + 3] = chr(($t395 >> 24) & 255);
break 17;
} while (false);
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 58);
do {
$t396 = $l4 + 244; if ($t396 < 0 || $t396 + 4 > $__astroCompiler_N) __oob($t396);
$l5 = unpack('V', $__astroCompiler_M, $t396)[1];
$t397 = ($l5 === 4294967294);
if ($t397) { break 1; }
$t398 = $l4 + 272; if ($t398 < 0 || $t398 + 4 > $__astroCompiler_N) __oob($t398);
$t399 = $l0 + 28; $t400 = unpack('V', $__astroCompiler_M, $t398)[1]; if ($t399 < 0 || $t399 + 4 > $__astroCompiler_N) __oob($t399);
$__astroCompiler_M[$t399] = chr($t400 & 255); $__astroCompiler_M[$t399 + 1] = chr(($t400 >> 8) & 255); $__astroCompiler_M[$t399 + 2] = chr(($t400 >> 16) & 255); $__astroCompiler_M[$t399 + 3] = chr(($t400 >> 24) & 255);
$t401 = $l4 + 264; if ($t401 < 0 || $t401 + 8 > $__astroCompiler_N) __oob($t401);
$t402 = $l0 + 20; $t403 = unpack('P', $__astroCompiler_M, $t401)[1]; if ($t402 < 0 || $t402 + 8 > $__astroCompiler_N) __oob($t402);
__st64($__astroCompiler_M, $t402, $t403);
$t404 = $l4 + 256; if ($t404 < 0 || $t404 + 8 > $__astroCompiler_N) __oob($t404);
$t405 = $l0 + 12; $t406 = unpack('P', $__astroCompiler_M, $t404)[1]; if ($t405 < 0 || $t405 + 8 > $__astroCompiler_N) __oob($t405);
__st64($__astroCompiler_M, $t405, $t406);
$t407 = $l4 + 248; if ($t407 < 0 || $t407 + 8 > $__astroCompiler_N) __oob($t407);
$t408 = $l0 + 4; $t409 = unpack('P', $__astroCompiler_M, $t407)[1]; if ($t408 < 0 || $t408 + 8 > $__astroCompiler_N) __oob($t408);
__st64($__astroCompiler_M, $t408, $t409);
break 11;
} while (false);
C10099::f10099(($l4 + 244) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, $l2);
do {
$t410 = $l4 + 244; if ($t410 < 0 || $t410 + 4 > $__astroCompiler_N) __oob($t410);
$l5 = unpack('V', $__astroCompiler_M, $t410)[1];
$t411 = ($l5 === 4294967294);
if ($t411) { break 1; }
$t412 = $l4 + 272; if ($t412 < 0 || $t412 + 4 > $__astroCompiler_N) __oob($t412);
$t413 = $l0 + 28; $t414 = unpack('V', $__astroCompiler_M, $t412)[1]; if ($t413 < 0 || $t413 + 4 > $__astroCompiler_N) __oob($t413);
$__astroCompiler_M[$t413] = chr($t414 & 255); $__astroCompiler_M[$t413 + 1] = chr(($t414 >> 8) & 255); $__astroCompiler_M[$t413 + 2] = chr(($t414 >> 16) & 255); $__astroCompiler_M[$t413 + 3] = chr(($t414 >> 24) & 255);
$t415 = $l4 + 264; if ($t415 < 0 || $t415 + 8 > $__astroCompiler_N) __oob($t415);
$t416 = $l0 + 20; $t417 = unpack('P', $__astroCompiler_M, $t415)[1]; if ($t416 < 0 || $t416 + 8 > $__astroCompiler_N) __oob($t416);
__st64($__astroCompiler_M, $t416, $t417);
$t418 = $l4 + 256; if ($t418 < 0 || $t418 + 8 > $__astroCompiler_N) __oob($t418);
$t419 = $l0 + 12; $t420 = unpack('P', $__astroCompiler_M, $t418)[1]; if ($t419 < 0 || $t419 + 8 > $__astroCompiler_N) __oob($t419);
__st64($__astroCompiler_M, $t419, $t420);
$t421 = $l4 + 248; if ($t421 < 0 || $t421 + 8 > $__astroCompiler_N) __oob($t421);
$t422 = $l0 + 4; $t423 = unpack('P', $__astroCompiler_M, $t421)[1]; if ($t422 < 0 || $t422 + 8 > $__astroCompiler_N) __oob($t422);
__st64($__astroCompiler_M, $t422, $t423);
break 11;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080215, 4);
$t424 = $l4 + 244; if ($t424 < 0 || $t424 + 4 > $__astroCompiler_N) __oob($t424);
$l5 = unpack('V', $__astroCompiler_M, $t424)[1];
$t425 = ($l5 === 4294967294);
if ($t425) { break 3; }
$t426 = $l4 + 272; if ($t426 < 0 || $t426 + 4 > $__astroCompiler_N) __oob($t426);
$t427 = $l0 + 28; $t428 = unpack('V', $__astroCompiler_M, $t426)[1]; if ($t427 < 0 || $t427 + 4 > $__astroCompiler_N) __oob($t427);
$__astroCompiler_M[$t427] = chr($t428 & 255); $__astroCompiler_M[$t427 + 1] = chr(($t428 >> 8) & 255); $__astroCompiler_M[$t427 + 2] = chr(($t428 >> 16) & 255); $__astroCompiler_M[$t427 + 3] = chr(($t428 >> 24) & 255);
$t429 = $l4 + 264; if ($t429 < 0 || $t429 + 8 > $__astroCompiler_N) __oob($t429);
$t430 = $l0 + 20; $t431 = unpack('P', $__astroCompiler_M, $t429)[1]; if ($t430 < 0 || $t430 + 8 > $__astroCompiler_N) __oob($t430);
__st64($__astroCompiler_M, $t430, $t431);
$t432 = $l4 + 256; if ($t432 < 0 || $t432 + 8 > $__astroCompiler_N) __oob($t432);
$t433 = $l0 + 12; $t434 = unpack('P', $__astroCompiler_M, $t432)[1]; if ($t433 < 0 || $t433 + 8 > $__astroCompiler_N) __oob($t433);
__st64($__astroCompiler_M, $t433, $t434);
$t435 = $l4 + 248; if ($t435 < 0 || $t435 + 8 > $__astroCompiler_N) __oob($t435);
$t436 = $l0 + 4; $t437 = unpack('P', $__astroCompiler_M, $t435)[1]; if ($t436 < 0 || $t436 + 8 > $__astroCompiler_N) __oob($t436);
__st64($__astroCompiler_M, $t436, $t437);
break 10;
} while (false);
$t438 = $l0; $t439 = 4294967294; if ($t438 < 0 || $t438 + 4 > $__astroCompiler_N) __oob($t438);
$__astroCompiler_M[$t438] = chr($t439 & 255); $__astroCompiler_M[$t438 + 1] = chr(($t439 >> 8) & 255); $__astroCompiler_M[$t438 + 2] = chr(($t439 >> 16) & 255); $__astroCompiler_M[$t438 + 3] = chr(($t439 >> 24) & 255);
break 15;
} while (false);
$t440 = $l2 + 232; if ($t440 < 0 || $t440 + 1 > $__astroCompiler_N) __oob($t440);
$l5 = ord($__astroCompiler_M[$t440]);
$t441 = $l1 + 12; if ($t441 < 0 || $t441 + 1 > $__astroCompiler_N) __oob($t441);
$l5 = ($l5) ? $l5 : (ord($__astroCompiler_M[$t441]));
$t442 = $l4 + 64; $t443 = $l5; if ($t442 < 0 || $t442 + 1 > $__astroCompiler_N) __oob($t442);
$__astroCompiler_M[$t442] = chr($t443 & 255);
do {
do {
$t444 = (($l5 & 6) === 0);
if ($t444) { break 1; }
C7486::f7486(($l4 + 244) & 0xFFFFFFFF, $l2, 58);
$t445 = $l4 + 244; if ($t445 < 0 || $t445 + 4 > $__astroCompiler_N) __oob($t445);
$l5 = unpack('V', $__astroCompiler_M, $t445)[1];
$t446 = ($l5 === 4294967294);
if ($t446) { break 2; }
$t447 = $l4 + 272; if ($t447 < 0 || $t447 + 4 > $__astroCompiler_N) __oob($t447);
$t448 = $l0 + 28; $t449 = unpack('V', $__astroCompiler_M, $t447)[1]; if ($t448 < 0 || $t448 + 4 > $__astroCompiler_N) __oob($t448);
$__astroCompiler_M[$t448] = chr($t449 & 255); $__astroCompiler_M[$t448 + 1] = chr(($t449 >> 8) & 255); $__astroCompiler_M[$t448 + 2] = chr(($t449 >> 16) & 255); $__astroCompiler_M[$t448 + 3] = chr(($t449 >> 24) & 255);
$t450 = $l4 + 264; if ($t450 < 0 || $t450 + 8 > $__astroCompiler_N) __oob($t450);
$t451 = $l0 + 20; $t452 = unpack('P', $__astroCompiler_M, $t450)[1]; if ($t451 < 0 || $t451 + 8 > $__astroCompiler_N) __oob($t451);
__st64($__astroCompiler_M, $t451, $t452);
$t453 = $l4 + 256; if ($t453 < 0 || $t453 + 8 > $__astroCompiler_N) __oob($t453);
$t454 = $l0 + 12; $t455 = unpack('P', $__astroCompiler_M, $t453)[1]; if ($t454 < 0 || $t454 + 8 > $__astroCompiler_N) __oob($t454);
__st64($__astroCompiler_M, $t454, $t455);
$t456 = $l4 + 248; if ($t456 < 0 || $t456 + 8 > $__astroCompiler_N) __oob($t456);
$t457 = $l0 + 4; $t458 = unpack('P', $__astroCompiler_M, $t456)[1]; if ($t457 < 0 || $t457 + 8 > $__astroCompiler_N) __oob($t457);
__st64($__astroCompiler_M, $t457, $t458);
break 9;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080120, 4);
$t459 = $l4 + 244; if ($t459 < 0 || $t459 + 4 > $__astroCompiler_N) __oob($t459);
$l5 = unpack('V', $__astroCompiler_M, $t459)[1];
$t460 = ($l5 === 4294967294);
if ($t460) { break 2; }
$t461 = $l4 + 272; if ($t461 < 0 || $t461 + 4 > $__astroCompiler_N) __oob($t461);
$t462 = $l0 + 28; $t463 = unpack('V', $__astroCompiler_M, $t461)[1]; if ($t462 < 0 || $t462 + 4 > $__astroCompiler_N) __oob($t462);
$__astroCompiler_M[$t462] = chr($t463 & 255); $__astroCompiler_M[$t462 + 1] = chr(($t463 >> 8) & 255); $__astroCompiler_M[$t462 + 2] = chr(($t463 >> 16) & 255); $__astroCompiler_M[$t462 + 3] = chr(($t463 >> 24) & 255);
$t464 = $l4 + 264; if ($t464 < 0 || $t464 + 8 > $__astroCompiler_N) __oob($t464);
$t465 = $l0 + 20; $t466 = unpack('P', $__astroCompiler_M, $t464)[1]; if ($t465 < 0 || $t465 + 8 > $__astroCompiler_N) __oob($t465);
__st64($__astroCompiler_M, $t465, $t466);
$t467 = $l4 + 256; if ($t467 < 0 || $t467 + 8 > $__astroCompiler_N) __oob($t467);
$t468 = $l0 + 12; $t469 = unpack('P', $__astroCompiler_M, $t467)[1]; if ($t468 < 0 || $t468 + 8 > $__astroCompiler_N) __oob($t468);
__st64($__astroCompiler_M, $t468, $t469);
$t470 = $l4 + 248; if ($t470 < 0 || $t470 + 8 > $__astroCompiler_N) __oob($t470);
$t471 = $l0 + 4; $t472 = unpack('P', $__astroCompiler_M, $t470)[1]; if ($t471 < 0 || $t471 + 8 > $__astroCompiler_N) __oob($t471);
__st64($__astroCompiler_M, $t471, $t472);
break 8;
} while (false);
C10099::f10099(($l4 + 244) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, $l2);
do {
$t473 = $l4 + 244; if ($t473 < 0 || $t473 + 4 > $__astroCompiler_N) __oob($t473);
$l5 = unpack('V', $__astroCompiler_M, $t473)[1];
$t474 = ($l5 === 4294967294);
if ($t474) { break 1; }
$t475 = $l4 + 272; if ($t475 < 0 || $t475 + 4 > $__astroCompiler_N) __oob($t475);
$t476 = $l0 + 28; $t477 = unpack('V', $__astroCompiler_M, $t475)[1]; if ($t476 < 0 || $t476 + 4 > $__astroCompiler_N) __oob($t476);
$__astroCompiler_M[$t476] = chr($t477 & 255); $__astroCompiler_M[$t476 + 1] = chr(($t477 >> 8) & 255); $__astroCompiler_M[$t476 + 2] = chr(($t477 >> 16) & 255); $__astroCompiler_M[$t476 + 3] = chr(($t477 >> 24) & 255);
$t478 = $l4 + 264; if ($t478 < 0 || $t478 + 8 > $__astroCompiler_N) __oob($t478);
$t479 = $l0 + 20; $t480 = unpack('P', $__astroCompiler_M, $t478)[1]; if ($t479 < 0 || $t479 + 8 > $__astroCompiler_N) __oob($t479);
__st64($__astroCompiler_M, $t479, $t480);
$t481 = $l4 + 256; if ($t481 < 0 || $t481 + 8 > $__astroCompiler_N) __oob($t481);
$t482 = $l0 + 12; $t483 = unpack('P', $__astroCompiler_M, $t481)[1]; if ($t482 < 0 || $t482 + 8 > $__astroCompiler_N) __oob($t482);
__st64($__astroCompiler_M, $t482, $t483);
$t484 = $l4 + 248; if ($t484 < 0 || $t484 + 8 > $__astroCompiler_N) __oob($t484);
$t485 = $l0 + 4; $t486 = unpack('P', $__astroCompiler_M, $t484)[1]; if ($t485 < 0 || $t485 + 8 > $__astroCompiler_N) __oob($t485);
__st64($__astroCompiler_M, $t485, $t486);
break 8;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080215, 4);
$t487 = $l4 + 244; if ($t487 < 0 || $t487 + 4 > $__astroCompiler_N) __oob($t487);
$l5 = unpack('V', $__astroCompiler_M, $t487)[1];
$t488 = ($l5 === 4294967294);
if ($t488) { break 1; }
$t489 = $l4 + 272; if ($t489 < 0 || $t489 + 4 > $__astroCompiler_N) __oob($t489);
$t490 = $l0 + 28; $t491 = unpack('V', $__astroCompiler_M, $t489)[1]; if ($t490 < 0 || $t490 + 4 > $__astroCompiler_N) __oob($t490);
$__astroCompiler_M[$t490] = chr($t491 & 255); $__astroCompiler_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroCompiler_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroCompiler_M[$t490 + 3] = chr(($t491 >> 24) & 255);
$t492 = $l4 + 264; if ($t492 < 0 || $t492 + 8 > $__astroCompiler_N) __oob($t492);
$t493 = $l0 + 20; $t494 = unpack('P', $__astroCompiler_M, $t492)[1]; if ($t493 < 0 || $t493 + 8 > $__astroCompiler_N) __oob($t493);
__st64($__astroCompiler_M, $t493, $t494);
$t495 = $l4 + 256; if ($t495 < 0 || $t495 + 8 > $__astroCompiler_N) __oob($t495);
$t496 = $l0 + 12; $t497 = unpack('P', $__astroCompiler_M, $t495)[1]; if ($t496 < 0 || $t496 + 8 > $__astroCompiler_N) __oob($t496);
__st64($__astroCompiler_M, $t496, $t497);
$t498 = $l4 + 248; if ($t498 < 0 || $t498 + 8 > $__astroCompiler_N) __oob($t498);
$t499 = $l0 + 4; $t500 = unpack('P', $__astroCompiler_M, $t498)[1]; if ($t499 < 0 || $t499 + 8 > $__astroCompiler_N) __oob($t499);
__st64($__astroCompiler_M, $t499, $t500);
break 7;
} while (false);
$t501 = $l1 + 4; if ($t501 < 0 || $t501 + 4 > $__astroCompiler_N) __oob($t501);
$l5 = unpack('V', $__astroCompiler_M, $t501)[1];
$t502 = $l1 + 8; if ($t502 < 0 || $t502 + 4 > $__astroCompiler_N) __oob($t502);
C237::f237(($l4 + 244) & 0xFFFFFFFF, $l5, ($l5 + (__mul32((unpack('V', $__astroCompiler_M, $t502)[1]), 20))) & 0xFFFFFFFF, $l2, $l3, 0);
do {
$t503 = $l4 + 244; if ($t503 < 0 || $t503 + 4 > $__astroCompiler_N) __oob($t503);
$l1 = unpack('V', $__astroCompiler_M, $t503)[1];
$t504 = ($l1 === 4294967294);
if ($t504) { break 1; }
$t505 = $l4 + 272; if ($t505 < 0 || $t505 + 4 > $__astroCompiler_N) __oob($t505);
$t506 = $l0 + 28; $t507 = unpack('V', $__astroCompiler_M, $t505)[1]; if ($t506 < 0 || $t506 + 4 > $__astroCompiler_N) __oob($t506);
$__astroCompiler_M[$t506] = chr($t507 & 255); $__astroCompiler_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroCompiler_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroCompiler_M[$t506 + 3] = chr(($t507 >> 24) & 255);
$t508 = $l4 + 264; if ($t508 < 0 || $t508 + 8 > $__astroCompiler_N) __oob($t508);
$t509 = $l0 + 20; $t510 = unpack('P', $__astroCompiler_M, $t508)[1]; if ($t509 < 0 || $t509 + 8 > $__astroCompiler_N) __oob($t509);
__st64($__astroCompiler_M, $t509, $t510);
$t511 = $l4 + 256; if ($t511 < 0 || $t511 + 8 > $__astroCompiler_N) __oob($t511);
$t512 = $l0 + 12; $t513 = unpack('P', $__astroCompiler_M, $t511)[1]; if ($t512 < 0 || $t512 + 8 > $__astroCompiler_N) __oob($t512);
__st64($__astroCompiler_M, $t512, $t513);
$t514 = $l4 + 248; if ($t514 < 0 || $t514 + 8 > $__astroCompiler_N) __oob($t514);
$t515 = $l0 + 4; $t516 = unpack('P', $__astroCompiler_M, $t514)[1]; if ($t515 < 0 || $t515 + 8 > $__astroCompiler_N) __oob($t515);
__st64($__astroCompiler_M, $t515, $t516);
$t517 = $l0; $t518 = $l1; if ($t517 < 0 || $t517 + 4 > $__astroCompiler_N) __oob($t517);
$__astroCompiler_M[$t517] = chr($t518 & 255); $__astroCompiler_M[$t517 + 1] = chr(($t518 >> 8) & 255); $__astroCompiler_M[$t517 + 2] = chr(($t518 >> 16) & 255); $__astroCompiler_M[$t517 + 3] = chr(($t518 >> 24) & 255);
break 14;
} while (false);
C8874::f8874($l0, $l2, 1080236, 1);
break 13;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080296, 5);
do {
$t519 = $l4 + 244; if ($t519 < 0 || $t519 + 4 > $__astroCompiler_N) __oob($t519);
$l5 = unpack('V', $__astroCompiler_M, $t519)[1];
$t520 = ($l5 === 4294967294);
if ($t520) { break 1; }
$t521 = $l4 + 272; if ($t521 < 0 || $t521 + 4 > $__astroCompiler_N) __oob($t521);
$t522 = $l0 + 28; $t523 = unpack('V', $__astroCompiler_M, $t521)[1]; if ($t522 < 0 || $t522 + 4 > $__astroCompiler_N) __oob($t522);
$__astroCompiler_M[$t522] = chr($t523 & 255); $__astroCompiler_M[$t522 + 1] = chr(($t523 >> 8) & 255); $__astroCompiler_M[$t522 + 2] = chr(($t523 >> 16) & 255); $__astroCompiler_M[$t522 + 3] = chr(($t523 >> 24) & 255);
$t524 = $l4 + 264; if ($t524 < 0 || $t524 + 8 > $__astroCompiler_N) __oob($t524);
$t525 = $l0 + 20; $t526 = unpack('P', $__astroCompiler_M, $t524)[1]; if ($t525 < 0 || $t525 + 8 > $__astroCompiler_N) __oob($t525);
__st64($__astroCompiler_M, $t525, $t526);
$t527 = $l4 + 256; if ($t527 < 0 || $t527 + 8 > $__astroCompiler_N) __oob($t527);
$t528 = $l0 + 12; $t529 = unpack('P', $__astroCompiler_M, $t527)[1]; if ($t528 < 0 || $t528 + 8 > $__astroCompiler_N) __oob($t528);
__st64($__astroCompiler_M, $t528, $t529);
$t530 = $l4 + 248; if ($t530 < 0 || $t530 + 8 > $__astroCompiler_N) __oob($t530);
$t531 = $l0 + 4; $t532 = unpack('P', $__astroCompiler_M, $t530)[1]; if ($t531 < 0 || $t531 + 8 > $__astroCompiler_N) __oob($t531);
__st64($__astroCompiler_M, $t531, $t532);
$t533 = $l0; $t534 = $l5; if ($t533 < 0 || $t533 + 4 > $__astroCompiler_N) __oob($t533);
$__astroCompiler_M[$t533] = chr($t534 & 255); $__astroCompiler_M[$t533 + 1] = chr(($t534 >> 8) & 255); $__astroCompiler_M[$t533 + 2] = chr(($t534 >> 16) & 255); $__astroCompiler_M[$t533 + 3] = chr(($t534 >> 24) & 255);
break 13;
} while (false);
$t535 = $l1 + 4; if ($t535 < 0 || $t535 + 4 > $__astroCompiler_N) __oob($t535);
$l5 = unpack('V', $__astroCompiler_M, $t535)[1];
$t536 = $l1 + 8; if ($t536 < 0 || $t536 + 4 > $__astroCompiler_N) __oob($t536);
C237::f237(($l4 + 244) & 0xFFFFFFFF, $l5, ($l5 + (__mul32((unpack('V', $__astroCompiler_M, $t536)[1]), 20))) & 0xFFFFFFFF, $l2, $l3, 1);
do {
$t537 = $l4 + 244; if ($t537 < 0 || $t537 + 4 > $__astroCompiler_N) __oob($t537);
$l1 = unpack('V', $__astroCompiler_M, $t537)[1];
$t538 = ($l1 === 4294967294);
if ($t538) { break 1; }
$t539 = $l4 + 272; if ($t539 < 0 || $t539 + 4 > $__astroCompiler_N) __oob($t539);
$t540 = $l0 + 28; $t541 = unpack('V', $__astroCompiler_M, $t539)[1]; if ($t540 < 0 || $t540 + 4 > $__astroCompiler_N) __oob($t540);
$__astroCompiler_M[$t540] = chr($t541 & 255); $__astroCompiler_M[$t540 + 1] = chr(($t541 >> 8) & 255); $__astroCompiler_M[$t540 + 2] = chr(($t541 >> 16) & 255); $__astroCompiler_M[$t540 + 3] = chr(($t541 >> 24) & 255);
$t542 = $l4 + 264; if ($t542 < 0 || $t542 + 8 > $__astroCompiler_N) __oob($t542);
$t543 = $l0 + 20; $t544 = unpack('P', $__astroCompiler_M, $t542)[1]; if ($t543 < 0 || $t543 + 8 > $__astroCompiler_N) __oob($t543);
__st64($__astroCompiler_M, $t543, $t544);
$t545 = $l4 + 256; if ($t545 < 0 || $t545 + 8 > $__astroCompiler_N) __oob($t545);
$t546 = $l0 + 12; $t547 = unpack('P', $__astroCompiler_M, $t545)[1]; if ($t546 < 0 || $t546 + 8 > $__astroCompiler_N) __oob($t546);
__st64($__astroCompiler_M, $t546, $t547);
$t548 = $l4 + 248; if ($t548 < 0 || $t548 + 8 > $__astroCompiler_N) __oob($t548);
$t549 = $l0 + 4; $t550 = unpack('P', $__astroCompiler_M, $t548)[1]; if ($t549 < 0 || $t549 + 8 > $__astroCompiler_N) __oob($t549);
__st64($__astroCompiler_M, $t549, $t550);
$t551 = $l0; $t552 = $l1; if ($t551 < 0 || $t551 + 4 > $__astroCompiler_N) __oob($t551);
$__astroCompiler_M[$t551] = chr($t552 & 255); $__astroCompiler_M[$t551 + 1] = chr(($t552 >> 8) & 255); $__astroCompiler_M[$t551 + 2] = chr(($t552 >> 16) & 255); $__astroCompiler_M[$t551 + 3] = chr(($t552 >> 24) & 255);
break 13;
} while (false);
C8874::f8874($l0, $l2, 1080236, 1);
break 12;
} while (false);
$t553 = C249::f249($l1, $l2);
$t554 = $t553;
if ($t554) { break 3; }
$t555 = $l0; $t556 = 4294967294; if ($t555 < 0 || $t555 + 4 > $__astroCompiler_N) __oob($t555);
$__astroCompiler_M[$t555] = chr($t556 & 255); $__astroCompiler_M[$t555 + 1] = chr(($t556 >> 8) & 255); $__astroCompiler_M[$t555 + 2] = chr(($t556 >> 16) & 255); $__astroCompiler_M[$t555 + 3] = chr(($t556 >> 24) & 255);
break 11;
} while (false);
C11753::f11753(1080237, 40, 1080280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1080220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t557 = $l0 + 20; $t558 = 2147483648; if ($t557 < 0 || $t557 + 4 > $__astroCompiler_N) __oob($t557);
$__astroCompiler_M[$t557] = chr($t558 & 255); $__astroCompiler_M[$t557 + 1] = chr(($t558 >> 8) & 255); $__astroCompiler_M[$t557 + 2] = chr(($t558 >> 16) & 255); $__astroCompiler_M[$t557 + 3] = chr(($t558 >> 24) & 255);
$t559 = $l0; $t560 = 4294967295; if ($t559 < 0 || $t559 + 4 > $__astroCompiler_N) __oob($t559);
$__astroCompiler_M[$t559] = chr($t560 & 255); $__astroCompiler_M[$t559 + 1] = chr(($t560 >> 8) & 255); $__astroCompiler_M[$t559 + 2] = chr(($t560 >> 16) & 255); $__astroCompiler_M[$t559 + 3] = chr(($t560 >> 24) & 255);
break 8;
} while (false);
$t561 = $l0; $t562 = $l5; if ($t561 < 0 || $t561 + 4 > $__astroCompiler_N) __oob($t561);
$__astroCompiler_M[$t561] = chr($t562 & 255); $__astroCompiler_M[$t561 + 1] = chr(($t562 >> 8) & 255); $__astroCompiler_M[$t561 + 2] = chr(($t562 >> 16) & 255); $__astroCompiler_M[$t561 + 3] = chr(($t562 >> 24) & 255);
break 7;
} while (false);
$t563 = $l0; $t564 = $l5; if ($t563 < 0 || $t563 + 4 > $__astroCompiler_N) __oob($t563);
$__astroCompiler_M[$t563] = chr($t564 & 255); $__astroCompiler_M[$t563 + 1] = chr(($t564 >> 8) & 255); $__astroCompiler_M[$t563 + 2] = chr(($t564 >> 16) & 255); $__astroCompiler_M[$t563 + 3] = chr(($t564 >> 24) & 255);
break 6;
} while (false);
$t565 = $l0 + 20; $t566 = 2147483648; if ($t565 < 0 || $t565 + 4 > $__astroCompiler_N) __oob($t565);
$__astroCompiler_M[$t565] = chr($t566 & 255); $__astroCompiler_M[$t565 + 1] = chr(($t566 >> 8) & 255); $__astroCompiler_M[$t565 + 2] = chr(($t566 >> 16) & 255); $__astroCompiler_M[$t565 + 3] = chr(($t566 >> 24) & 255);
$t567 = $l0; $t568 = 4294967295; if ($t567 < 0 || $t567 + 4 > $__astroCompiler_N) __oob($t567);
$__astroCompiler_M[$t567] = chr($t568 & 255); $__astroCompiler_M[$t567 + 1] = chr(($t568 >> 8) & 255); $__astroCompiler_M[$t567 + 2] = chr(($t568 >> 16) & 255); $__astroCompiler_M[$t567 + 3] = chr(($t568 >> 24) & 255);
break 5;
} while (false);
C20::f20(($l4 + 48) & 0xFFFFFFFF);
C20::f20(($l4 + 36) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t569 = $l1 + 21; if ($t569 < 0 || $t569 + 1 > $__astroCompiler_N) __oob($t569);
$t570 = ord($__astroCompiler_M[$t569]);
if ($t570 === 0) { break 1; } elseif ($t570 === 1) { break 2; } elseif ($t570 === 2) { break 3; } elseif ($t570 === 3) { break 3; } else { break 1; }
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080180, 2);
$t571 = $l4 + 244; if ($t571 < 0 || $t571 + 4 > $__astroCompiler_N) __oob($t571);
$l1 = unpack('V', $__astroCompiler_M, $t571)[1];
$t572 = ($l1 === 4294967294);
if ($t572) { break 2; }
$t573 = $l4 + 272; if ($t573 < 0 || $t573 + 4 > $__astroCompiler_N) __oob($t573);
$t574 = $l0 + 28; $t575 = unpack('V', $__astroCompiler_M, $t573)[1]; if ($t574 < 0 || $t574 + 4 > $__astroCompiler_N) __oob($t574);
$__astroCompiler_M[$t574] = chr($t575 & 255); $__astroCompiler_M[$t574 + 1] = chr(($t575 >> 8) & 255); $__astroCompiler_M[$t574 + 2] = chr(($t575 >> 16) & 255); $__astroCompiler_M[$t574 + 3] = chr(($t575 >> 24) & 255);
$t576 = $l4 + 264; if ($t576 < 0 || $t576 + 8 > $__astroCompiler_N) __oob($t576);
$t577 = $l0 + 20; $t578 = unpack('P', $__astroCompiler_M, $t576)[1]; if ($t577 < 0 || $t577 + 8 > $__astroCompiler_N) __oob($t577);
__st64($__astroCompiler_M, $t577, $t578);
$t579 = $l4 + 256; if ($t579 < 0 || $t579 + 8 > $__astroCompiler_N) __oob($t579);
$t580 = $l0 + 12; $t581 = unpack('P', $__astroCompiler_M, $t579)[1]; if ($t580 < 0 || $t580 + 8 > $__astroCompiler_N) __oob($t580);
__st64($__astroCompiler_M, $t580, $t581);
$t582 = $l4 + 248; if ($t582 < 0 || $t582 + 8 > $__astroCompiler_N) __oob($t582);
$t583 = $l0 + 4; $t584 = unpack('P', $__astroCompiler_M, $t582)[1]; if ($t583 < 0 || $t583 + 8 > $__astroCompiler_N) __oob($t583);
__st64($__astroCompiler_M, $t583, $t584);
$t585 = $l0; $t586 = $l1; if ($t585 < 0 || $t585 + 4 > $__astroCompiler_N) __oob($t585);
$__astroCompiler_M[$t585] = chr($t586 & 255); $__astroCompiler_M[$t585 + 1] = chr(($t586 >> 8) & 255); $__astroCompiler_M[$t585 + 2] = chr(($t586 >> 16) & 255); $__astroCompiler_M[$t585 + 3] = chr(($t586 >> 24) & 255);
break 5;
} while (false);
C8874::f8874(($l4 + 244) & 0xFFFFFFFF, $l2, 1080182, 2);
$t587 = $l4 + 244; if ($t587 < 0 || $t587 + 4 > $__astroCompiler_N) __oob($t587);
$l1 = unpack('V', $__astroCompiler_M, $t587)[1];
$t588 = ($l1 === 4294967294);
if ($t588) { break 1; }
$t589 = $l4 + 272; if ($t589 < 0 || $t589 + 4 > $__astroCompiler_N) __oob($t589);
$t590 = $l0 + 28; $t591 = unpack('V', $__astroCompiler_M, $t589)[1]; if ($t590 < 0 || $t590 + 4 > $__astroCompiler_N) __oob($t590);
$__astroCompiler_M[$t590] = chr($t591 & 255); $__astroCompiler_M[$t590 + 1] = chr(($t591 >> 8) & 255); $__astroCompiler_M[$t590 + 2] = chr(($t591 >> 16) & 255); $__astroCompiler_M[$t590 + 3] = chr(($t591 >> 24) & 255);
$t592 = $l4 + 264; if ($t592 < 0 || $t592 + 8 > $__astroCompiler_N) __oob($t592);
$t593 = $l0 + 20; $t594 = unpack('P', $__astroCompiler_M, $t592)[1]; if ($t593 < 0 || $t593 + 8 > $__astroCompiler_N) __oob($t593);
__st64($__astroCompiler_M, $t593, $t594);
$t595 = $l4 + 256; if ($t595 < 0 || $t595 + 8 > $__astroCompiler_N) __oob($t595);
$t596 = $l0 + 12; $t597 = unpack('P', $__astroCompiler_M, $t595)[1]; if ($t596 < 0 || $t596 + 8 > $__astroCompiler_N) __oob($t596);
__st64($__astroCompiler_M, $t596, $t597);
$t598 = $l4 + 248; if ($t598 < 0 || $t598 + 8 > $__astroCompiler_N) __oob($t598);
$t599 = $l0 + 4; $t600 = unpack('P', $__astroCompiler_M, $t598)[1]; if ($t599 < 0 || $t599 + 8 > $__astroCompiler_N) __oob($t599);
__st64($__astroCompiler_M, $t599, $t600);
$t601 = $l0; $t602 = $l1; if ($t601 < 0 || $t601 + 4 > $__astroCompiler_N) __oob($t601);
$__astroCompiler_M[$t601] = chr($t602 & 255); $__astroCompiler_M[$t601 + 1] = chr(($t602 >> 8) & 255); $__astroCompiler_M[$t601 + 2] = chr(($t602 >> 16) & 255); $__astroCompiler_M[$t601 + 3] = chr(($t602 >> 24) & 255);
break 4;
} while (false);
C7486::f7486($l0, $l2, 93);
break 3;
} while (false);
$t603 = $l0 + 20; $t604 = 2147483648; if ($t603 < 0 || $t603 + 4 > $__astroCompiler_N) __oob($t603);
$__astroCompiler_M[$t603] = chr($t604 & 255); $__astroCompiler_M[$t603 + 1] = chr(($t604 >> 8) & 255); $__astroCompiler_M[$t603 + 2] = chr(($t604 >> 16) & 255); $__astroCompiler_M[$t603 + 3] = chr(($t604 >> 24) & 255);
$t605 = $l0; $t606 = 4294967295; if ($t605 < 0 || $t605 + 4 > $__astroCompiler_N) __oob($t605);
$__astroCompiler_M[$t605] = chr($t606 & 255); $__astroCompiler_M[$t605 + 1] = chr(($t606 >> 8) & 255); $__astroCompiler_M[$t605 + 2] = chr(($t606 >> 16) & 255); $__astroCompiler_M[$t605 + 3] = chr(($t606 >> 24) & 255);
} while (false);
C20::f20(($l4 + 36) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 512) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
