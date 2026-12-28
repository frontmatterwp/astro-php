<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11763 {
public static function f11763($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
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
$l6 = (int)(($l8 === 8388608));
$l11 = ($l6) ? 33554432 : ($l11 << (1 & 63));
$l13 = ($l6) ? 2 : 1;
$l9 = (($l12 & 0xFFFFFFFF)) ^ 1;
$l10 = ((($l6) ? 4294967144 : 4294967145) + $l7) & 0xFFFFFFFF;
} while (false);
$t3 = $l4 + 120; $t4 = $l10; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 112; $t6 = $l13; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 104; $t8 = 1; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l4 + 96; $t10 = $l11; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l4 + 122; $t12 = $l9; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
do {
do {
do {
do {
do {
do {
do {
$t13 = (($l9 & 255) > 1);
if ($t13) { break 1; }
$l9 = $l3 & 65535;
C11760::f11760(($l4 + 32) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 15) & 0xFFFFFFFF, 17);
$l6 = (int)((__s32($l5) < __s32(0)));
$l10 = ($l6) ? 1257775 : 1;
$l6 = ($l6) ? 1257775 : 1257776;
$l5 = $l5 >> (31 & 31);
$t14 = $l4 + 32; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 0);
if ($t15) { break 2; }
$t16 = $l4 + 40; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 88; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 32; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 80; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
break 3;
} while (false);
$l10 = (($l9 + 4294967294) & 0xFFFFFFFF) & 255;
$t22 = ($l10 === 0);
if ($t22) { break 3; }
$l9 = 1;
$l6 = (int)((__s32($l5) < __s32(0)));
$l6 = ($l2) ? (($l6) ? 1257775 : 1257776) : (($l6) ? 1257775 : 1);
$l5 = ($l2) ? 1 : ($l5 >> (31 & 31));
$t23 = ($l10 !== 2);
if ($t23) { break 4; }
$t24 = $l4 + 32; $t25 = 2; if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$t26 = $l3 & 65535;
if ($t26) { break 5; }
$l9 = 1;
$t27 = $l4 + 40; $t28 = 1; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 36; $t30 = 1257783; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l10 = ($l4 + 32) & 0xFFFFFFFF;
break 6;
} while (false);
C11761::f11761(($l4 + 80) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 15) & 0xFFFFFFFF, 17);
} while (false);
$l6 = ($l2) ? $l6 : $l10;
$l5 = ($l2) ? 1 : $l5;
$t31 = $l4 + 80; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l4 + 84; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l4 + 88; if ($t33 < 0 || $t33 + 2 > $__astroCompiler_N) __oob($t33);
C11756::f11756($l4, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], (ord($__astroCompiler_M[$t33]) | (ord($__astroCompiler_M[$t33 + 1]) << 8)), $l9, ($l4 + 32) & 0xFFFFFFFF, 4);
$t34 = $l4 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l10 = unpack('V', $__astroCompiler_M, $t35)[1];
break 4;
} while (false);
$t36 = $l4 + 40; $t37 = 3; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 36; $t39 = 1257777; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4 + 32; $t41 = 2; if ($t40 < 0 || $t40 + 2 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255);
$l6 = 1;
$l10 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = 0;
$l9 = 1;
break 3;
} while (false);
$t42 = $l4 + 40; $t43 = 3; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 36; $t45 = 1257780; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 32; $t47 = 2; if ($t46 < 0 || $t46 + 2 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255);
$l10 = ($l4 + 32) & 0xFFFFFFFF;
break 2;
} while (false);
$t48 = $l4 + 48; $t49 = 1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l4 + 44; $t51 = 0; if ($t50 < 0 || $t50 + 2 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255);
$l9 = 2;
$t52 = $l4 + 40; $t53 = 2; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l4 + 36; $t55 = 1257784; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l10 = ($l4 + 32) & 0xFFFFFFFF;
} while (false);
$t56 = $l4 + 92; $t57 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4 + 88; $t59 = $l10; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 84; $t61 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l4 + 80; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = C11757::f11757($l0, ($l4 + 80) & 0xFFFFFFFF);
$l5 = $t64;
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
