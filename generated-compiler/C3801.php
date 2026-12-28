<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3801 {
public static function f3801($l0, $l1) {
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
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$l5 = (ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8));
$t4 = $l1 + 14; if ($t4 < 0 || $t4 + 2 > $__astroCompiler_N) __oob($t4);
$l6 = (ord($__astroCompiler_M[$t4]) | (ord($__astroCompiler_M[$t4 + 1]) << 8));
$l7 = $l6 & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t5 = ($l4 === $l2);
if ($t5) { break 1; }
do {
do {
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 8; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = (($l3 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l8;
if ($t10) { break 2; }
break 4;
} while (false);
$t11 = $l0; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
$t13 = (($l3 + 8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$l9 = (ord($__astroCompiler_M[$t13]) | (ord($__astroCompiler_M[$t13 + 1]) << 8));
$t14 = ((($l9 & $l6) & 65535) === 0);
if ($t14) { break 2; }
$t15 = ((($l5 & $l9) & 65535) !== ($l9 & 65535));
if ($t15) { break 2; }
$t16 = $l0 + 8; $t17 = $l9; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l0 + 4; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0; $t22 = unpack('V', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 14; $t24 = $l6 & ($l9 ^ 4294967295); if ($t23 < 0 || $t23 + 2 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255);
return;
} while (false);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
return;
} while (false);
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
