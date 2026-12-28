<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6858 {
public static function f6858($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
$t2 = ($l1 + 4294967248) & 0xFFFFFFFF;
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 6; } elseif ($t2 === 2) { break 6; } else { break 5; }
} while (false);
$t3 = C6316::f6316($l3, $l2);
$l2 = $t3;
break 6;
} while (false);
$t4 = C6339::f6339($l3, $l2);
$l2 = $t4;
break 5;
} while (false);
$t5 = C6341::f6341($l3, $l2);
$l2 = $t5;
break 4;
} while (false);
$t6 = C6340::f6340($l3, $l2);
$l2 = $t6;
break 3;
} while (false);
$t7 = C6344::f6344($l3, $l2);
$l2 = $t7;
break 2;
} while (false);
$t8 = C6345::f6345($l3, $l2);
$l2 = $t8;
} while (false);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
