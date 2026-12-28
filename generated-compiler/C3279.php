<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3279 {
public static function f3279($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 46; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l1 + 44; $t3 = 0; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255);
do {
do {
do {
$t4 = $l0 + 60; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5) { break 1; }
$t6 = $l0 + 61; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = (ord($__astroCompiler_M[$t6])) & 1;
if ($t7) { break 2; }
} while (false);
$t8 = $l1 + 41; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = C6174::f6174(ord($__astroCompiler_M[$t8]));
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = $l1 + 32; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 52; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 0);
if ($t13) { break 1; }
$t14 = $l1 + 44; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t14)[1]) + 8) & 0xFFFFFFFF);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3 + 36; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 28; $t20 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 32; $t22 = ($l0 + (__mul32($l4, 48))) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C3186::f3186(($l3 + 16) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
$t23 = $l1 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 2; }
$l1 = ($l1 + 24) & 0xFFFFFFFF;
C5931::f5931($l3, $l1);
$t25 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l3 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C2756::f2756(unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
$l0 = $t27;
C1463::f1463(($l3 + 28) & 0xFFFFFFFF, $l1, $l0, $l0, ($l3 + 16) & 0xFFFFFFFF);
C1517::f1517(($l3 + 28) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1097568);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
