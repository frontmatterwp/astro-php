<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11758 {
public static function f11758($l0, $l1, $l2, $l3) {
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
$l15 = 0;
$l4 = ($__astroCompiler_G0 - 1136) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$l11 = unpack('q', pack('e', $l1))[1];
$l12 = $l11 & 4503599627370495;
$l5 = (((__shru64($l11, 52)) & 0xFFFFFFFF)) & 2047;
$l13 = ($l5) ? ($l12 | 4503599627370496) : (($l11 << (1 & 63)) & 9007199254740990);
$l14 = $l13 & 1;
$l6 = 2;
do {
do {
do {
do {
do {
$l7 = (int)(($l12 === 0));
$l12 = $l11 & 9218868437227405312;
$t0 = (($l12 === 9218868437227405312)) ? $l7 : ((($l12 === 0)) ? (($l7) ? 2 : 3) : 4);
if ($t0 === 0) { break 5; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 3; } elseif ($t0 === 4) { break 4; } else { break 5; }
} while (false);
$l6 = 3;
break 4;
} while (false);
$l6 = 4;
break 3;
} while (false);
$l8 = ($l5 + 4294966221) & 0xFFFFFFFF;
$l6 = (($l14 & 0xFFFFFFFF)) ^ 1;
$l15 = 1;
break 2;
} while (false);
$l8 = (int)(($l13 === 4503599627370496));
$l13 = ($l8) ? 18014398509481984 : ($l13 << (1 & 63));
$l15 = ($l8) ? 2 : 1;
$l6 = (($l14 & 0xFFFFFFFF)) ^ 1;
$l8 = ((($l8) ? 4294966219 : 4294966220) + $l5) & 0xFFFFFFFF;
} while (false);
$l7 = $l3 & 65535;
$t1 = $l4 + 1128; $t2 = $l8; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l4 + 1120; $t4 = $l15; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l4 + 1112; $t6 = 1; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 1104; $t8 = $l13; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l4 + 1130; $t10 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
do {
do {
$t11 = (($l6 & 255) > 1);
if ($t11) { break 1; }
$l6 = __s16_32($l8 & 65535);
$l6 = __mul32((((__s32($l6) < __s32(0))) ? 4294967284 : 5), $l6);
$t12 = ($l6 < 16064);
if ($t12) { break 2; }
C11753::f11753(1257792, 37, 1257832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l5 = ($l6 + 4294967294) & 0xFFFFFFFF;
$t13 = (($l5 & 255) === 0);
if ($t13) { break 1; }
$l6 = 1;
$l8 = (int)(($l11 < 0));
$l8 = ($l2) ? (($l8) ? 1257775 : 1257776) : (($l8) ? 1257775 : 1);
$l2 = ($l2) ? 1 : (((__shru64($l11, 63)) & 0xFFFFFFFF));
$t14 = (($l5 & 255) !== 2);
if ($t14) { break 2; }
$t15 = $l4 + 1040; $t16 = 2; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255);
$t17 = $l3 & 65535;
if ($t17) { break 3; }
$l6 = 1;
$t18 = $l4 + 1048; $t19 = 1; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 1044; $t21 = 1257783; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 5;
} while (false);
$t22 = $l4 + 1048; $t23 = 3; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 1044; $t25 = 1257777; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 1040; $t27 = 2; if ($t26 < 0 || $t26 + 2 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255);
$l8 = 1;
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
$l2 = 0;
$l6 = 1;
break 4;
} while (false);
$t28 = $l4 + 1048; $t29 = 3; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 1044; $t31 = 1257780; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 1040; $t33 = 2; if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 3;
} while (false);
$t34 = $l4 + 1056; $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 1052; $t37 = 0; if ($t36 < 0 || $t36 + 2 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255);
$l6 = 2;
$t38 = $l4 + 1048; $t39 = 2; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4 + 1044; $t41 = 1257784; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = (int)(($l11 < 0));
$l5 = ($l8) ? 1257775 : 1;
$l8 = ($l8) ? 1257775 : 1257776;
$l9 = ((__shru64($l11, 63)) & 0xFFFFFFFF);
$l10 = (($l6 >> (4 & 31)) + 21) & 0xFFFFFFFF;
$l6 = ((__s32((__s16_32($l3 & 65535))) > __s32(4294967295))) ? ((0 - $l3) & 0xFFFFFFFF) : 4294934528;
C11754::f11754(($l4 + 1040) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, $l10, $l6);
$l6 = __s16_32($l6 & 65535);
do {
do {
$t42 = $l4 + 1040; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) === 0);
if ($t43) { break 1; }
$t44 = $l4 + 1048; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l4 + 1096; $t46 = unpack('V', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 1040; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l4 + 1088; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
break 2;
} while (false);
C11755::f11755(($l4 + 1088) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, $l10, $l6);
} while (false);
$l8 = ($l2) ? $l8 : $l5;
$l2 = ($l2) ? 1 : $l9;
do {
$t50 = $l4 + 1096; if ($t50 < 0 || $t50 + 2 > $__astroCompiler_N) __oob($t50);
$l5 = __s16_32(ord($__astroCompiler_M[$t50]) | (ord($__astroCompiler_M[$t50 + 1]) << 8));
$t51 = (__s32($l5) <= __s32($l6));
if ($t51) { break 1; }
$t52 = $l4 + 1088; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l4 + 1092; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C11756::f11756(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1], $l5, $l7, ($l4 + 1040) & 0xFFFFFFFF, 4);
$t54 = $l4 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l6 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l4 + 8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l3 = unpack('V', $__astroCompiler_M, $t55)[1];
break 2;
} while (false);
$l6 = 2;
$t56 = $l4 + 1040; $t57 = 2; if ($t56 < 0 || $t56 + 2 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255);
do {
$t58 = $l3 & 65535;
if ($t58) { break 1; }
$l6 = 1;
$t59 = $l4 + 1048; $t60 = 1; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l4 + 1044; $t62 = 1257783; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
break 2;
} while (false);
$t63 = $l4 + 1056; $t64 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 1052; $t66 = 0; if ($t65 < 0 || $t65 + 2 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255);
$t67 = $l4 + 1048; $t68 = 2; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4 + 1044; $t70 = 1257784; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l3 = ($l4 + 1040) & 0xFFFFFFFF;
} while (false);
$t71 = $l4 + 1100; $t72 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4 + 1096; $t74 = $l3; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l4 + 1092; $t76 = $l2; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l4 + 1088; $t78 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = C11757::f11757($l0, ($l4 + 1088) & 0xFFFFFFFF);
$l6 = $t79;
$__astroCompiler_G0 = ($l4 + 1136) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
