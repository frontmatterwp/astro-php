<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11791 {
public static function f11791($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$l2 = (($l0 + 3) & 0xFFFFFFFF) & 4294967292;
$l3 = ($l2 - $l0) & 0xFFFFFFFF;
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$l4 = ($l1 - $l3) & 0xFFFFFFFF;
$l5 = $l4 >> (2 & 31);
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l6 = $l4 & 3;
$l7 = 0;
$l1 = 0;
do {
$t2 = ($l2 === $l0);
if ($t2) { break 1; }
$l8 = 0;
$l1 = 0;
do {
$l9 = ($l0 - $l2) & 0xFFFFFFFF;
$t3 = ($l9 > 4294967292);
if ($t3) { break 1; }
$l8 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (($l2 + 1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (($l2 + 2) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (($l2 + 3) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l1 = ((((((($l1 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t4])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t5])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t6])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t7])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t8 = $l8;
if ($t8) { continue 1; }
break;
}
} while (false);
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t10 = $l9;
if ($t10) { continue 1; }
break;
}
} while (false);
$l9 = ($l0 + $l3) & 0xFFFFFFFF;
do {
$t11 = ($l6 === 0);
if ($t11) { break 1; }
$l2 = ($l9 + ($l4 & 2147483644)) & 0xFFFFFFFF;
$t12 = $l2; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l7 = (int)((__s32((__s8_32(ord($__astroCompiler_M[$t12])))) > __s32(4294967231)));
$t13 = ($l6 === 1);
if ($t13) { break 1; }
$t14 = $l2 + 1; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l7 = ($l7 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t14])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$t15 = ($l6 === 2);
if ($t15) { break 1; }
$t16 = $l2 + 2; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l7 = ($l7 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t16])))) > __s32(4294967231))))) & 0xFFFFFFFF;
} while (false);
$l8 = ($l7 + $l1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = $l9;
$t17 = ($l5 === 0);
if ($t17) { break 3; }
$l7 = (($l5 < 192)) ? $l5 : 192;
$l6 = $l7 & 3;
do {
do {
$l4 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l1 = $l4 & 1008;
$t18 = $l1;
if ($t18) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l0 = ($l3 + $l1) & 0xFFFFFFFF;
$l2 = 0;
$l1 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = (($l1 + 12) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l9 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = (($l1 + 8) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
$t22 = (($l1 + 4) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__astroCompiler_M, $t22)[1];
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__astroCompiler_M, $t24)[1];
$l2 = ($t21 + (($t23 + (($t25 + (((((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009) + $l2) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$t26 = ($l1 !== $l0);
if ($t26) { continue 1; }
break;
}
} while (false);
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$l9 = ($l3 + $l4) & 0xFFFFFFFF;
$l8 = (((__mul32((((($l2 >> (8 & 31)) & 16711935) + ($l2 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l8) & 0xFFFFFFFF;
$t27 = ($l6 === 0);
if ($t27) { continue 1; }
break;
}
$l2 = ($l3 + ((($l7 & 252) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
$l1 = ((($l1 ^ 4294967295) >> (7 & 31)) | ($l1 >> (6 & 31))) & 16843009;
do {
$t29 = ($l6 === 1);
if ($t29) { break 1; }
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
$l1 = ((((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009) + $l1) & 0xFFFFFFFF;
$t31 = ($l6 === 2);
if ($t31) { break 1; }
$t32 = $l2 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l2 = unpack('V', $__astroCompiler_M, $t32)[1];
$l1 = ((((($l2 ^ 4294967295) >> (7 & 31)) | ($l2 >> (6 & 31))) & 16843009) + $l1) & 0xFFFFFFFF;
} while (false);
$l8 = (((__mul32((((($l1 >> (8 & 31)) & 459007) + ($l1 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l8) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t33 = $l1;
if ($t33) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = $l1 & 3;
$l9 = 0;
$l8 = 0;
do {
$t34 = ($l1 < 4);
if ($t34) { break 1; }
$l5 = $l1 & 4294967292;
$l8 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = ($l0 + $l9) & 0xFFFFFFFF;
$t35 = $l1; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = (($l1 + 1) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = (($l1 + 2) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = (($l1 + 3) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l8 = ((((((($l8 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t35])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t36])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t37])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t38])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t39 = ($l5 !== $l9);
if ($t39) { continue 1; }
break;
}
$t40 = ($l2 === 0);
if ($t40) { break 2; }
} while (false);
$l1 = ($l0 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t41 = $l1; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$l8 = ($l8 + ((int)((__s32((__s8_32(ord($__astroCompiler_M[$t41])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t42 = $l2;
if ($t42) { continue 1; }
break;
}
} while (false);
return $l8;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
