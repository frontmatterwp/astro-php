<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C814 {
public static function f814($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l4 + 24; $t3 = 10; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 20; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C635::f635(($l4 + 64) & 0xFFFFFFFF, 1048719, ($l4 + 20) & 0xFFFFFFFF);
$t6 = C815::f815(($l4 + 64) & 0xFFFFFFFF);
$l5 = $t6;
$t7 = C683::f683(28);
$l1 = $t7;
$t8 = $l1 + 8; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; $t13 = 38; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l4 + 28; $t15 = 1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 24; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l4 + 20; $t19 = 1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C682::f682(($l4 + 64) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
$t20 = C683::f683(20);
$l1 = $t20;
$t21 = $l4 + 80; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 16; $t23 = unpack('V', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 72; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l1 + 8; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l4 + 64; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l1; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l4 + 28; $t31 = 1; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 24; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 20; $t35 = 52; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
break 3;
} while (false);
$t36 = $l4 + 24; $t37 = 10; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 20; $t39 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C635::f635(($l4 + 64) & 0xFFFFFFFF, 1048719, ($l4 + 20) & 0xFFFFFFFF);
$t40 = C815::f815(($l4 + 64) & 0xFFFFFFFF);
$l1 = $t40;
$t41 = $l4 + 28; $t42 = 4294967295; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l4 + 24; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 20; $t46 = 38; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
break 2;
} while (false);
$t47 = $l4 + 24; $t48 = 10; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 20; $t50 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
C635::f635(($l4 + 64) & 0xFFFFFFFF, 1048734, ($l4 + 20) & 0xFFFFFFFF);
$t51 = C815::f815(($l4 + 64) & 0xFFFFFFFF);
$l1 = $t51;
$t52 = $l4 + 52; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l4 + 48; $t55 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C816::f816(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t56 = $l4 + 36; $t57 = 4294967295; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4 + 32; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 20; $t61 = 39; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255);
$t62 = $l4 + 8; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l4 + 24; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
} while (false);
$t65 = $l4 + 56; $t66 = 0; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 48; $t68 = 17179869184; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l4 + 63; $t70 = 0; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$l5 = __mul32($l3, 28);
$l1 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t71 = ($l5 === 0);
if ($t71) { break 1; }
$t72 = $l1; if ($t72 < 0 || $t72 + 1 > $__astroCompiler_N) __oob($t72);
$l6 = ord($__astroCompiler_M[$t72]);
$l6 = ((($l6 > 29)) ? (($l6 + 4294967266) & 0xFFFFFFFF) : 26) & 255;
$t73 = ($l6 > 26);
if ($t73) { break 1; }
$t74 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 117436416;
if ($t74) { break 2; }
} while (false);
$l7 = __mul32($l3, 28);
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
$t75 = ($l7 === $l1);
if ($t75) { break 1; }
$l3 = ($l2 + $l1) & 0xFFFFFFFF;
$t76 = $l3; if ($t76 < 0 || $t76 + 1 > $__astroCompiler_N) __oob($t76);
$l6 = ord($__astroCompiler_M[$t76]);
$t77 = ((((($l6 > 29)) ? (($l6 + 4294967266) & 0xFFFFFFFF) : 26) & 255) + 4294967291) & 0xFFFFFFFF;
if ($t77 === 0) { break 2; } elseif ($t77 === 1) { break 3; } elseif ($t77 === 2) { break 3; } elseif ($t77 === 3) { break 3; } elseif ($t77 === 4) { break 4; } elseif ($t77 === 5) { break 4; } elseif ($t77 === 6) { break 4; } elseif ($t77 === 7) { break 6; } elseif ($t77 === 8) { break 5; } elseif ($t77 === 9) { break 6; } elseif ($t77 === 10) { break 6; } elseif ($t77 === 11) { break 6; } elseif ($t77 === 12) { break 6; } elseif ($t77 === 13) { break 6; } elseif ($t77 === 14) { break 4; } elseif ($t77 === 15) { break 4; } elseif ($t77 === 16) { break 6; } elseif ($t77 === 17) { break 6; } elseif ($t77 === 18) { break 6; } elseif ($t77 === 19) { break 6; } elseif ($t77 === 20) { break 6; } elseif ($t77 === 21) { break 4; } else { break 6; }
} while (false);
do {
do {
$t78 = $l4 + 63; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$t79 = ord($__astroCompiler_M[$t78]);
if ($t79) { break 1; }
$t80 = $l4 + 44; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l4 + 88; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l4 + 36; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l4 + 80; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$t86 = $l4 + 28; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
$t87 = $l4 + 72; $t88 = unpack('P', $__astroCompiler_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
__st64($__astroCompiler_M, $t87, $t88);
$t89 = $l4 + 20; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
$t90 = $l4 + 64; $t91 = unpack('P', $__astroCompiler_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
__st64($__astroCompiler_M, $t90, $t91);
C817::f817(($l4 + 48) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t92 = $l4 + 56; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('V', $__astroCompiler_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l4 + 48; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
$t96 = $l0; $t97 = unpack('P', $__astroCompiler_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
__st64($__astroCompiler_M, $t96, $t97);
break 2;
} while (false);
$t98 = $l4 + 56; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l0 + 8; $t100 = unpack('V', $__astroCompiler_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l4 + 48; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
$t102 = $l0; $t103 = unpack('P', $__astroCompiler_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroCompiler_N) __oob($t102);
__st64($__astroCompiler_M, $t102, $t103);
C182::f182(($l4 + 20) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
C720::f720(($l4 + 64) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
C817::f817(($l4 + 48) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t104 = $l4 + 63; $t105 = 1; if ($t104 < 0 || $t104 + 1 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255);
break 5;
} while (false);
C720::f720(($l4 + 64) & 0xFFFFFFFF, $l3);
C817::f817(($l4 + 48) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
C818::f818(($l4 + 48) & 0xFFFFFFFF, ($l4 + 63) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
break 4;
} while (false);
C818::f818(($l4 + 48) & 0xFFFFFFFF, ($l4 + 63) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
C720::f720(($l4 + 64) & 0xFFFFFFFF, $l3);
C817::f817(($l4 + 48) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
C720::f720(($l4 + 64) & 0xFFFFFFFF, $l3);
C817::f817(($l4 + 48) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t106 = $l4 + 63; $t107 = 1; if ($t106 < 0 || $t106 + 1 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255);
break 2;
} while (false);
do {
$t108 = $l5 | $l1;
if ($t108) { break 1; }
C818::f818(($l4 + 48) & 0xFFFFFFFF, ($l4 + 63) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
} while (false);
C720::f720(($l4 + 64) & 0xFFFFFFFF, $l3);
C817::f817(($l4 + 48) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l5 + 4294967268) & 0xFFFFFFFF;
$l1 = ($l1 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
