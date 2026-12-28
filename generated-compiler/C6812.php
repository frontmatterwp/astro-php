<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6812 {
public static function f6812($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = ($l1 + 4294967248) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
do {
do {
$t2 = $l1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
$t3 = C6322::f6322($l3, $l2);
$l2 = $t3;
break 4;
} while (false);
$t4 = C6341::f6341($l3, $l2);
$l2 = $t4;
break 3;
} while (false);
$t5 = C6344::f6344($l3, $l2);
$l2 = $t5;
break 2;
} while (false);
$t6 = C6345::f6345($l3, $l2);
$l2 = $t6;
} while (false);
$t7 = $l0 + 4; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
