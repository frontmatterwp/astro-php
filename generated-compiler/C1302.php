<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1302 {
public static function f1302($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
C1244::f1244($l1, 1, $l4, $l5);
$t0 = $l6 + 20; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 16; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = 0;
$t4 = $l6 + 28; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$l5 = $l3 & (($l2 & 0xFFFFFFFF));
$t7 = $l6 + 24; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l11 = __shru64($l2, 25);
$l12 = __mul64(($l11 & 127), 72340172838076673);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = (($l4 + $l5) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l2 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = $l6 + 32; $t12 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$l13 = $l2 ^ $l12;
$t13 = $l6 + 40; $t14 = (($l13 ^ -1) & (__add64($l13, -72340172838076673))) & -9187201950435737472; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1214::f1214(($l6 + 8) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
$t15 = $l6 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) !== 1);
if ($t16) { break 2; }
$t17 = $l6 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l9 = (((unpack('V', $__astroCompiler_M, $t17)[1]) + $l5) & 0xFFFFFFFF) & $l3;
$t18 = C1303::f1303(($l6 + 16) & 0xFFFFFFFF, $l9);
$t19 = ($t18 === 0);
if ($t19) { continue 1; }
break;
}
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l0 + 8; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 4; $t24 = ($l5 - (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 3;
} while (false);
do {
$t27 = $l7;
if ($t27) { break 1; }
C943::f943($l6, $l1, ($l6 + 32) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$t28 = $l6 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l10 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l7 = unpack('V', $__astroCompiler_M, $t29)[1];
} while (false);
do {
do {
$t30 = ($l7 !== 1);
if ($t30) { break 1; }
$t31 = ((($l2 & ($l2 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t31) { break 2; }
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t32 = $l6 + 28; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = (($l5 + $l8) & 0xFFFFFFFF) & $l3;
$t34 = $l6 + 24; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t36 = C942::f942($l1, $l10);
$l5 = $t36;
$t37 = $l0 + 8; $t38 = (($l11 & 0xFFFFFFFF)) & 127; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255);
$t39 = $l0 + 4; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
