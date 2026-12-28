<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4860 {
public static function f4860($l0, $l1) {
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
$l12 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l0 + 16) & 0xFFFFFFFF;
$t0 = C4733::f4733($l3, $l1);
$l9 = $t0;
$t1 = $l2 + 20; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
C4702::f4702($l0, 1, $l3);
$t3 = $l2 + 28; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 24; $t6 = ($l2 + 20) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = 0;
$t7 = $l2 + 36; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$l3 = $l5 & (($l9 & 0xFFFFFFFF));
$t10 = $l2 + 32; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l10 = __shru64($l9, 25);
$l11 = __mul64($l10, 72340172838076673);
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (($l6 + $l3) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l12 = unpack('P', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 40; $t15 = $l12; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$l9 = $l12 ^ $l11;
$l9 = (($l9 ^ -1) & (__add64($l9, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l9 === 0);
if ($t16) { break 2; }
$t17 = C4734::f4734(($l2 + 24) & 0xFFFFFFFF, ((((((__ctz64($l9)) & 0xFFFFFFFF)) >> (3 & 31)) + $l3) & 0xFFFFFFFF) & $l5);
$t18 = $t17;
if ($t18) { break 3; }
$l9 = (__add64($l9, -1)) & $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = ($l4 !== 1);
if ($t19) { break 2; }
break 3;
} while (false);
C4707::f4707($l1);
break 6;
} while (false);
C943::f943($l2, $l0, ($l2 + 40) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t20 = $l2 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 1);
if ($t22) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t23 = ((($l12 & ($l12 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t23) { break 2; }
$l4 = 1;
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t24 = $l2 + 36; $t25 = $l7; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l3 = (($l3 + $l7) & 0xFFFFFFFF) & $l5;
$t26 = $l2 + 32; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t28 = C942::f942($l0, $l8);
$l3 = $t28;
$l4 = ($l6 + $l3) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l7 = ord($__astroCompiler_M[$t29]);
$t30 = $l1 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l8 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l1; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$l12 = unpack('P', $__astroCompiler_M, $t31)[1];
$l1 = ($l10 & 0xFFFFFFFF);
$t32 = $l4; $t33 = $l1; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = (((($l6 + ((($l3 + 4294967288) & 0xFFFFFFFF) & $l5)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l1; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$t36 = $l0 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 12; $t38 = ((unpack('V', $__astroCompiler_M, $t36)[1]) + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l1 = ((($l6 + (__mul32(((0 - $l3) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t39 = $l1; $t40 = $l12; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l1 + 8; $t42 = $l8; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 8; $t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) - ($l7 & 1)) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return (int)(($l9 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
