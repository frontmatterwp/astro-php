<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11762 {
public static function f11762($l0, $l1, $l2, $l3) {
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
$l9 = unpack('q', pack('e', $l1))[1];
$l10 = $l9 & 4503599627370495;
$l5 = (((__shru64($l9, 52)) & 0xFFFFFFFF)) & 2047;
$l11 = ($l5) ? ($l10 | 4503599627370496) : (($l9 << (1 & 63)) & 9007199254740990);
$l12 = $l11 & 1;
$l6 = 2;
do {
do {
do {
do {
do {
$l7 = (int)(($l10 === 0));
$l10 = $l9 & 9218868437227405312;
$t0 = (($l10 === 9218868437227405312)) ? $l7 : ((($l10 === 0)) ? (($l7) ? 2 : 3) : 4);
if ($t0 === 0) { break 5; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 3; } elseif ($t0 === 4) { break 4; } else { break 5; }
} while (false);
$l6 = 3;
break 4;
} while (false);
$l6 = 4;
break 3;
} while (false);
$l8 = ($l5 + 4294966221) & 0xFFFFFFFF;
$l6 = (($l12 & 0xFFFFFFFF)) ^ 1;
$l13 = 1;
break 2;
} while (false);
$l8 = (int)(($l11 === 4503599627370496));
$l11 = ($l8) ? 18014398509481984 : ($l11 << (1 & 63));
$l13 = ($l8) ? 2 : 1;
$l6 = (($l12 & 0xFFFFFFFF)) ^ 1;
$l8 = ((($l8) ? 4294966219 : 4294966220) + $l5) & 0xFFFFFFFF;
} while (false);
$t1 = $l4 + 120; $t2 = $l8; if ($t1 < 0 || $t1 + 2 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l4 + 112; $t4 = $l13; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l4 + 104; $t6 = 1; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l4 + 96; $t8 = $l11; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l4 + 122; $t10 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
do {
do {
do {
do {
do {
do {
$t11 = (($l6 & 255) > 1);
if ($t11) { break 1; }
$l6 = $l3 & 65535;
C11760::f11760(($l4 + 32) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 15) & 0xFFFFFFFF, 17);
$l8 = (int)(($l9 < 0));
$l7 = ($l8) ? 1257775 : 1;
$l8 = ($l8) ? 1257775 : 1257776;
$l3 = ((__shru64($l9, 63)) & 0xFFFFFFFF);
$t12 = $l4 + 32; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 0);
if ($t13) { break 2; }
$t14 = $l4 + 40; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l4 + 88; $t16 = unpack('V', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 32; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 80; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
break 3;
} while (false);
$l7 = ($l6 + 4294967294) & 0xFFFFFFFF;
$t20 = (($l7 & 255) === 0);
if ($t20) { break 3; }
$l6 = 1;
$l8 = (int)(($l9 < 0));
$l8 = ($l2) ? (($l8) ? 1257775 : 1257776) : (($l8) ? 1257775 : 1);
$l2 = ($l2) ? 1 : (((__shru64($l9, 63)) & 0xFFFFFFFF));
$t21 = (($l7 & 255) !== 2);
if ($t21) { break 4; }
$t22 = $l4 + 32; $t23 = 2; if ($t22 < 0 || $t22 + 2 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l3 & 65535;
if ($t24) { break 5; }
$l6 = 1;
$t25 = $l4 + 40; $t26 = 1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 36; $t28 = 1257783; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l7 = ($l4 + 32) & 0xFFFFFFFF;
break 6;
} while (false);
C11761::f11761(($l4 + 80) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, ($l4 + 15) & 0xFFFFFFFF, 17);
} while (false);
$l8 = ($l2) ? $l8 : $l7;
$l2 = ($l2) ? 1 : $l3;
$t29 = $l4 + 80; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l4 + 84; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 88; if ($t31 < 0 || $t31 + 2 > $__astroCompiler_N) __oob($t31);
C11756::f11756($l4, unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1], (ord($__astroCompiler_M[$t31]) | (ord($__astroCompiler_M[$t31 + 1]) << 8)), $l6, ($l4 + 32) & 0xFFFFFFFF, 4);
$t32 = $l4 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
break 4;
} while (false);
$t34 = $l4 + 40; $t35 = 3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 36; $t37 = 1257777; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 32; $t39 = 2; if ($t38 < 0 || $t38 + 2 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255);
$l8 = 1;
$l7 = ($l4 + 32) & 0xFFFFFFFF;
$l2 = 0;
$l6 = 1;
break 3;
} while (false);
$t40 = $l4 + 40; $t41 = 3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 36; $t43 = 1257780; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 32; $t45 = 2; if ($t44 < 0 || $t44 + 2 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255);
$l7 = ($l4 + 32) & 0xFFFFFFFF;
break 2;
} while (false);
$t46 = $l4 + 48; $t47 = 1; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l4 + 44; $t49 = 0; if ($t48 < 0 || $t48 + 2 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255);
$l6 = 2;
$t50 = $l4 + 40; $t51 = 2; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l4 + 36; $t53 = 1257784; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l7 = ($l4 + 32) & 0xFFFFFFFF;
} while (false);
$t54 = $l4 + 92; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l4 + 88; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l4 + 84; $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l4 + 80; $t61 = $l8; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = C11757::f11757($l0, ($l4 + 80) & 0xFFFFFFFF);
$l6 = $t62;
$__astroCompiler_G0 = ($l4 + 128) & 0xFFFFFFFF;
return $l6;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
