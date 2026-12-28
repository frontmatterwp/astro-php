<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4686 {
public static function f4686($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 28; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = ($l1 + $l2) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 20; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 16; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 12; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l4 = ((($l3 + 12) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C4687::f4687($l3, $l4);
$t10 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
do {
do {
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l6 + 1) & 0xFFFFFFFF;
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 2; } elseif ($t12 === 4) { break 2; } elseif ($t12 === 5) { break 2; } elseif ($t12 === 6) { break 2; } elseif ($t12 === 7) { break 2; } elseif ($t12 === 8) { break 2; } elseif ($t12 === 9) { break 2; } elseif ($t12 === 10) { continue 3; } elseif ($t12 === 11) { continue 3; } elseif ($t12 === 12) { continue 3; } elseif ($t12 === 13) { continue 3; } elseif ($t12 === 14) { continue 3; } else { break 1; }
} while (false);
$t13 = ($l6 === 32);
if ($t13) { continue 2; }
} while (false);
$t14 = ($l6 < 133);
if ($t14) { break 3; }
do {
$l7 = $l6 >> (8 & 31);
$t15 = ($l7 === 0);
if ($t15) { break 1; }
do {
do {
$t16 = ($l7 === 48);
if ($t16) { break 1; }
$t17 = ($l7 === 32);
if ($t17) { break 2; }
$t18 = ($l7 !== 22);
if ($t18) { break 6; }
$t19 = ($l6 === 5760);
if ($t19) { continue 4; }
break 6;
} while (false);
$t20 = ($l6 === 12288);
if ($t20) { continue 3; }
break 5;
} while (false);
$t21 = ($l6 & 255) + 1253729; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = (ord($__astroCompiler_M[$t21])) & 2;
if ($t22) { continue 2; }
break 4;
} while (false);
$t23 = ($l6 & 255) + 1253729; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = (ord($__astroCompiler_M[$t23])) & 1;
if ($t24) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l2;
} while (false);
$t25 = $l0 + 4; $t26 = ($l2 - $l5) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = ($l1 + $l5) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
