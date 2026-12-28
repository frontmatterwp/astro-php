<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10285 {
public static function f10285($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 56; $t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + $l2) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$t3 = $l0 + 60; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3;
if ($t4) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = (8 - $l3) & 0xFFFFFFFF;
$l5 = (int)(($l2 < $l4));
$t5 = C976::f976($l1, $l2, 0, ($l5) ? $l2 : $l4);
$l6 = $t5;
$t6 = $l0 + 48; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
$l6 = (unpack('P', $__astroCompiler_M, $t6)[1]) | ($l6 << (((($l3 << (3 & 31)) & 0xFFFFFFFF)) & 63));
$t7 = $l0 + 48; $t8 = $l6; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
do {
$t9 = $l5;
if ($t9) { break 1; }
$t10 = $l0 + 24; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 24; $t12 = (unpack('P', $__astroCompiler_M, $t10)[1]) ^ $l6; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
C994::f994($l0);
$t13 = $l0 + 60; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 48; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0; $t18 = (unpack('P', $__astroCompiler_M, $t15)[1]) ^ (unpack('P', $__astroCompiler_M, $t16)[1]); if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
break 2;
} while (false);
$l3 = ($l3 + $l2) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l2 - $l4) & 0xFFFFFFFF;
$l3 = $l5 & 4294967288;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l4 >= $l3);
if ($t19) { break 2; }
$t20 = $l0 + 24; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = (($l1 + $l4) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('P', $__astroCompiler_M, $t21)[1];
$t22 = $l0 + 24; $t23 = (unpack('P', $__astroCompiler_M, $t20)[1]) ^ $l6; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
C994::f994($l0);
$t24 = $l0; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l0; $t26 = $l6 ^ (unpack('P', $__astroCompiler_M, $t24)[1]); if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l5 & 7;
$t27 = C976::f976($l1, $l2, $l4, $l3);
$t28 = $l0 + 48; $t29 = $t27; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
} while (false);
$t30 = $l0 + 60; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
