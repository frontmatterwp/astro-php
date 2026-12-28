<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5235 {
public static function f5235($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; $t1 = 45; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$l9 = unpack('q', pack('e', $l0))[1];
$l10 = $l9 & 4503599627370495;
$l3 = ($l1 + (((__shru64($l9, 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
$l9 = (__shru64($l9, 52)) & 2047;
$t2 = ($l9 !== 0);
if ($t2) { break 1; }
$t3 = ($l10 === 0);
if ($t3) { break 3; }
C5230::f5230(($l2 + 32) & 0xFFFFFFFF, $l10, 1, 1);
$t4 = $l2 + 45; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l2 + 44; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 32; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l9 = __add64(((__sub64(0, (ord($__astroCompiler_M[$t4])))) & (ord($__astroCompiler_M[$t5]))), (__mul64((unpack('P', $__astroCompiler_M, $t6)[1]), 10)));
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t8 = ($l9 < 1000000000000000);
if ($t8) { break 1; }
C11867::f11867($l2, $l9, 0, 1844674407370955162, 0);
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l10 = unpack('P', $__astroCompiler_M, $t9)[1];
$l9 = __add64((__mul64($l10, -10)), $l9);
$l4 = (int)(($l9 !== 0));
$l5 = ($l9 & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l9 = __mul64($l9, 10);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C5230::f5230(($l2 + 32) & 0xFFFFFFFF, $l10 | 4503599627370496, $l9, (int)(($l10 !== 0)));
$t10 = $l2 + 45; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l4 = ord($__astroCompiler_M[$t10]);
$t11 = $l2 + 44; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l5 = ord($__astroCompiler_M[$t11]);
$t12 = $l2 + 40; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 32; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l10 = unpack('P', $__astroCompiler_M, $t13)[1];
} while (false);
$l6 = (int)(($l10 > 999999999999999));
$l1 = ((($l1 + $l6) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF;
$t14 = $l2 + 28; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l9 = __divu64($l10, 100000000);
C5234::f5234(($l2 + 32) & 0xFFFFFFFF, $l9 & 4294967295);
$t16 = $l2 + 32; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$l11 = unpack('P', $__astroCompiler_M, $t16)[1];
do {
do {
$l9 = __sub64($l10, (__mul64($l9, 100000000)));
$t17 = (((int)(($l9 === 0))) === 0);
if ($t17) { break 1; }
$t18 = $l2 + 40; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l7 = unpack('V', $__astroCompiler_M, $t18)[1];
$l9 = 3472328296227680304;
break 2;
} while (false);
C5234::f5234(($l2 + 32) & 0xFFFFFFFF, $l9);
$t19 = $l2 + 40; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = ((unpack('V', $__astroCompiler_M, $t19)[1]) + 8) & 0xFFFFFFFF;
$t20 = $l2 + 32; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l9 = __add64((unpack('P', $__astroCompiler_M, $t20)[1]), 3472328296227680304);
} while (false);
$l8 = ($l3 + $l6) & 0xFFFFFFFF;
$t21 = $l8 + 16; $t22 = ($l5 + 48) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
$t23 = $l8 + 8; $t24 = $l9; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l8; $t26 = __add64($l11, 3472328296227680304); if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$l8 = ((($l4 & 1) ? 17 : $l7) + $l6) & 0xFFFFFFFF;
$l6 = ($l8 + 4294967295) & 0xFFFFFFFF;
do {
$t27 = C5233::f5233(1144556, ($l2 + 28) & 0xFFFFFFFF);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = $l3 + 1; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l8 = ord($__astroCompiler_M[$t29]);
$t30 = $l3 + 1; $t31 = 46; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
$t32 = $l3; $t33 = $l8; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$l6 = ((($l3 + $l6) & 0xFFFFFFFF) + ((int)(($l6 > 1)))) & 0xFFFFFFFF;
$l3 = (__s32($l1) >> (31 & 31)) & 0xFFFFFFFF;
$l3 = (($l1 ^ $l3) - $l3) & 0xFFFFFFFF;
$l8 = ($l6 + ((int)((__s32($l3) > __s32(9))))) & 0xFFFFFFFF;
$l4 = (__mul32($l3, 5243)) >> (19 & 31);
$t34 = $l8 + 1; $t35 = ($l4 + 48) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$l8 = ((($l8 + 1) & 0xFFFFFFFF) + ((int)((__s32($l3) > __s32(99))))) & 0xFFFFFFFF;
$t36 = (((((__mul32($l4, 4294967096)) + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 1144568) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 2 > $__astroCompiler_N) __oob($t36);
$t37 = $l8; $t38 = (ord($__astroCompiler_M[$t36]) | (ord($__astroCompiler_M[$t36 + 1]) << 8)); if ($t37 < 0 || $t37 + 2 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l6; $t40 = ((__s32($l1) > __s32(4294967295))) ? 11109 : 11621; if ($t39 < 0 || $t39 + 2 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255);
$l1 = ($l8 + 2) & 0xFFFFFFFF;
break 3;
} while (false);
do {
do {
$t41 = (__s32((($l8 + 4294967294) & 0xFFFFFFFF)) <= __s32($l1));
if ($t41) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t42 = (__s32($l1) > __s32(4294967295));
if ($t42) { break 2; }
$l1 = (1 - $l1) & 0xFFFFFFFF;
$l8 = ($l3 + $l1) & 0xFFFFFFFF;
do {
$t43 = ($l6 === 0);
if ($t43) { break 1; }
__copy($__astroCompiler_M, $l8, $l4, $l6);
} while (false);
do {
$t44 = ($l1 === 0);
if ($t44) { break 1; }
__fill($__astroCompiler_M, $l3, 48, $l1);
} while (false);
$t45 = $l3 + 1; $t46 = 46; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255);
$l1 = ($l8 + $l6) & 0xFFFFFFFF;
break 4;
} while (false);
do {
$t47 = ($l6 === 0);
if ($t47) { break 1; }
__copy($__astroCompiler_M, $l3, ($l3 + 1) & 0xFFFFFFFF, $l6);
} while (false);
do {
$l8 = ($l1 + 3) & 0xFFFFFFFF;
$l4 = ($l8 - $l6) & 0xFFFFFFFF;
$t48 = ($l4 === 0);
if ($t48) { break 1; }
__fill($__astroCompiler_M, ($l3 + $l6) & 0xFFFFFFFF, 48, $l4);
} while (false);
$t49 = (((($l3 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t50 = 46; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$l1 = ($l3 + $l8) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t51 = ($l1 === 0);
if ($t51) { break 1; }
__copy($__astroCompiler_M, $l3, $l4, $l1);
} while (false);
$t52 = (($l3 + $l1) & 0xFFFFFFFF); $t53 = 46; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$l1 = ($l3 + $l8) & 0xFFFFFFFF;
break 2;
} while (false);
$t54 = $l3 + 2; $t55 = 48; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
$t56 = $l3; $t57 = 11824; if ($t56 < 0 || $t56 + 2 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255);
$l1 = ($l3 + 3) & 0xFFFFFFFF;
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
