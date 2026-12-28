<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11764 {
public static function f11764($l0, $l1, $l2, $l3) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = unpack('V', pack('g', $l1))[1];
$l6 = $l5 & 8388607;
$l7 = ($l5 >> (23 & 31)) & 255;
$l8 = ($l7) ? ($l6 | 8388608) : ((($l5 << (1 & 31)) & 0xFFFFFFFF) & 16777214);
$l12 = $l8;
$l13 = $l12 & 1;
$l9 = 2;
do {
do {
do {
do {
do {
$t0 = (int)(($l6 === 0));
$t1 = ($l6) ? 3 : 2;
$l6 = $l5 & 2139095040;
$t2 = (($l6 === 2139095040)) ? $t0 : (($l6) ? 4 : $t1);
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 4; } else { break 5; }
} while (false);
$l9 = 3;
break 4;
} while (false);
$l9 = 4;
break 3;
} while (false);
$l10 = ($l7 + 4294967146) & 0xFFFFFFFF;
$l9 = (($l13 & 0xFFFFFFFF)) ^ 1;
$l14 = 1;
break 2;
} while (false);
$l6 = (int)(($l8 === 8388608));
$l12 = ($l6) ? 33554432 : ($l12 << (1 & 63));
$l14 = ($l6) ? 2 : 1;
$l9 = (($l13 & 0xFFFFFFFF)) ^ 1;
$l10 = ((($l6) ? 4294967144 : 4294967145) + $l7) & 0xFFFFFFFF;
} while (false);
$t3 = $l4 + 136; $t4 = $l10; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 128; $t6 = $l14; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 120; $t8 = 1; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l4 + 112; $t10 = $l12; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 138; $t12 = $l9; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t13 = (($l9 & 255) > 1);
if ($t13) { break 1; }
C11760::f11760(($l4 + 96) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 7) & 0xFFFFFFFF, 17);
$t14 = $l4 + 96; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 0);
if ($t15) { break 2; }
$t16 = $l4 + 104; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 152; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 96; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 144; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
break 3;
} while (false);
$l7 = (($l9 + 4294967294) & 0xFFFFFFFF) & 255;
$t22 = ($l7 === 0);
if ($t22) { break 3; }
$l9 = 1;
$l6 = (int)((__s32($l5) < __s32(0)));
$l6 = ($l2) ? (($l6) ? 1257775 : 1257776) : (($l6) ? 1257775 : 1);
$l10 = ($l2) ? 1 : ($l5 >> (31 & 31));
$t23 = ($l7 === 2);
if ($t23) { break 4; }
$t24 = $l4 + 32; $t25 = 3; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 28; $t27 = 1257780; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 24; $t29 = 2; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255);
break 8;
} while (false);
C11761::f11761(($l4 + 144) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 7) & 0xFFFFFFFF, 17);
} while (false);
$t30 = $l4 + 148; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l6 === 0);
if ($t31) { break 3; }
$t32 = $l4 + 144; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l9; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = ((ord($__astroCompiler_M[$t33])) <= 48);
if ($t34) { break 4; }
$l10 = (int)((__s32($l5) < __s32(0)));
$l8 = ($l10) ? 1257775 : 1;
$l10 = ($l10) ? 1257775 : 1257776;
$l11 = $l5 >> (31 & 31);
$t35 = $l4 + 152; if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$l7 = __s16_32(ord($__astroCompiler_M[$t35]) | (ord($__astroCompiler_M[$t35 + 1]) << 8));
$t36 = $l4 + 32; $t37 = 1; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 28; $t39 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4 + 24; $t41 = 2; if ($t40 < 0 || $t40 + 2 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255);
do {
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t42 = $l6;
if ($t42) { break 1; }
$l5 = ($l4 + 36) & 0xFFFFFFFF;
$l9 = 3;
break 6;
} while (false);
$l5 = ($l4 + 60) & 0xFFFFFFFF;
$t43 = $l4 + 56; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 48; $t46 = 2; if ($t45 < 0 || $t45 + 2 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255);
$t47 = $l4 + 40; $t48 = 1259298; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 36; $t50 = 2; if ($t49 < 0 || $t49 + 2 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255);
$t51 = $l4 + 44; $t52 = 1; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l4 + 52; $t54 = ($l9 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l9 = 5;
break 5;
} while (false);
$t55 = $l4 + 32; $t56 = 3; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 28; $t58 = 1257777; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l4 + 24; $t60 = 2; if ($t59 < 0 || $t59 + 2 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255);
$l6 = 1;
$l10 = 0;
$l9 = 1;
break 5;
} while (false);
$t61 = $l4 + 32; $t62 = 3; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4 + 24; $t64 = 2; if ($t63 < 0 || $t63 + 2 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255);
$t65 = $l4 + 28; $t66 = ($l3) ? 1257789 : 1257786; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
break 4;
} while (false);
C11753::f11753(1259684, 33, 1259800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1259736, 31, 1259816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l2) ? $l10 : $l8;
$l10 = ($l2) ? 1 : $l11;
$t67 = $l5 + 12; $t68 = 1; if ($t67 < 0 || $t67 + 2 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255);
$t69 = $l5; $t70 = 2; if ($t69 < 0 || $t69 + 2 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255);
$l2 = (int)((__s32($l7) < __s32(1)));
$t71 = $l5 + 8; $t72 = ($l2) ? 2 : 1; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l5 + 4; $t74 = ($l2) ? (($l3) ? 1259836 : 1259834) : (($l3) ? 1259833 : 1259832); if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$l2 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t75 = $l2;
$l2 = (__s32($l2) >> (31 & 31)) & 0xFFFFFFFF;
$t76 = $l5 + 14; $t77 = (($t75 ^ $l2) - $l2) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 2 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255);
} while (false);
$t78 = $l4 + 108; $t79 = $l9; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l4 + 100; $t81 = $l10; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 96; $t83 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 104; $t85 = ($l4 + 24) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = C11757::f11757($l0, ($l4 + 96) & 0xFFFFFFFF);
$l5 = $t86;
$__astroCompiler_G0 = ($l4 + 160) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
