<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11759 {
public static function f11759($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 1136) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l5 = unpack('V', pack('g', $l1))[1];
$l6 = $l5 & 8388607;
$l7 = ($l5 >> (23 & 31)) & 255;
$l8 = ($l7) ? ($l6 | 8388608) : ((($l5 << (1 & 31)) & 0xFFFFFFFF) & 16777214);
$l11 = $l8;
$l12 = $l11 & 1;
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
$l9 = (($l12 & 0xFFFFFFFF)) ^ 1;
$l13 = 1;
break 2;
} while (false);
$l10 = (int)(($l8 === 8388608));
$l11 = ($l10) ? 33554432 : ($l11 << (1 & 63));
$l13 = ($l10) ? 2 : 1;
$l9 = (($l12 & 0xFFFFFFFF)) ^ 1;
$l10 = ((($l10) ? 4294967144 : 4294967145) + $l7) & 0xFFFFFFFF;
} while (false);
$l6 = $l3 & 65535;
$t3 = $l4 + 1128; $t4 = $l10; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 1120; $t6 = $l13; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 1112; $t8 = 1; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l4 + 1104; $t10 = $l11; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 1130; $t12 = $l9; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
do {
do {
do {
$t13 = (($l9 & 255) > 1);
if ($t13) { break 1; }
$l9 = __s16_32($l10 & 65535);
$l9 = __mul32((((__s32($l9) < __s32(0))) ? 4294967284 : 5), $l9);
$t14 = ($l9 < 16064);
if ($t14) { break 2; }
C11753::f11753(1257792, 37, 1257832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l7 = (($l9 + 4294967294) & 0xFFFFFFFF) & 255;
$t15 = ($l7 === 0);
if ($t15) { break 1; }
$l9 = 1;
$l10 = (int)((__s32($l5) < __s32(0)));
$l10 = ($l2) ? (($l10) ? 1257775 : 1257776) : (($l10) ? 1257775 : 1);
$l5 = ($l2) ? 1 : ($l5 >> (31 & 31));
$t16 = ($l7 !== 2);
if ($t16) { break 2; }
$t17 = $l4 + 1040; $t18 = 2; if ($t17 < 0 || $t17 + 2 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255);
$t19 = $l3 & 65535;
if ($t19) { break 3; }
$l9 = 1;
$t20 = $l4 + 1048; $t21 = 1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 1044; $t23 = 1257783; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 5;
} while (false);
$t24 = $l4 + 1048; $t25 = 3; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 1044; $t27 = 1257777; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 1040; $t29 = 2; if ($t28 < 0 || $t28 + 2 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255);
$l10 = 1;
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
$l5 = 0;
$l9 = 1;
break 4;
} while (false);
$t30 = $l4 + 1048; $t31 = 3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 1044; $t33 = 1257780; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 1040; $t35 = 2; if ($t34 < 0 || $t34 + 2 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 3;
} while (false);
$t36 = $l4 + 1056; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 1052; $t39 = 0; if ($t38 < 0 || $t38 + 2 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255);
$l9 = 2;
$t40 = $l4 + 1048; $t41 = 2; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 1044; $t43 = 1257784; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 2;
} while (false);
$l10 = (int)((__s32($l5) < __s32(0)));
$l7 = ($l10) ? 1257775 : 1;
$l10 = ($l10) ? 1257775 : 1257776;
$l5 = $l5 >> (31 & 31);
$l8 = (($l9 >> (4 & 31)) + 21) & 0xFFFFFFFF;
$l9 = ((__s32((__s16_32($l3 & 65535))) > __s32(4294967295))) ? ((0 - $l3) & 0xFFFFFFFF) : 4294934528;
C11754::f11754(($l4 + 1040) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, $l8, $l9);
$l9 = __s16_32($l9 & 65535);
do {
do {
$t44 = $l4 + 1040; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ((unpack('V', $__astroCompiler_M, $t44)[1]) === 0);
if ($t45) { break 1; }
$t46 = $l4 + 1048; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l4 + 1096; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l4 + 1040; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
$t50 = $l4 + 1088; $t51 = unpack('P', $__astroCompiler_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
__st64($__astroCompiler_M, $t50, $t51);
break 2;
} while (false);
C11755::f11755(($l4 + 1088) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, $l8, $l9);
} while (false);
$l10 = ($l2) ? $l10 : $l7;
$l5 = ($l2) ? 1 : $l5;
do {
$t52 = $l4 + 1096; if ($t52 < 0 || $t52 + 2 > $__astroCompiler_N) __oob($t52);
$l2 = __s16_32(ord($__astroCompiler_M[$t52]) | (ord($__astroCompiler_M[$t52 + 1]) << 8));
$t53 = (__s32($l2) <= __s32($l9));
if ($t53) { break 1; }
$t54 = $l4 + 1088; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l4 + 1092; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
C11756::f11756(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1], $l2, $l6, ($l4 + 1040) & 0xFFFFFFFF, 4);
$t56 = $l4 + 12; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l9 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l4 + 8; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l3 = unpack('V', $__astroCompiler_M, $t57)[1];
break 2;
} while (false);
$l9 = 2;
$t58 = $l4 + 1040; $t59 = 2; if ($t58 < 0 || $t58 + 2 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255);
do {
$t60 = $l3 & 65535;
if ($t60) { break 1; }
$l9 = 1;
$t61 = $l4 + 1048; $t62 = 1; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4 + 1044; $t64 = 1257783; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 2;
} while (false);
$t65 = $l4 + 1056; $t66 = $l6; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 1052; $t68 = 0; if ($t67 < 0 || $t67 + 2 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255);
$t69 = $l4 + 1048; $t70 = 2; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l4 + 1044; $t72 = 1257784; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
} while (false);
$t73 = $l4 + 1100; $t74 = $l9; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l4 + 1096; $t76 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l4 + 1092; $t78 = $l5; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l4 + 1088; $t80 = $l10; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = C11757::f11757($l0, ($l4 + 1088) & 0xFFFFFFFF);
$l5 = $t81;
$__astroCompiler_G0 = ($l4 + 1136) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
