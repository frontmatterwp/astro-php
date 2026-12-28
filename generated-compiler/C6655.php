<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6655 {
public static function f6655($l0, $l1, $l2) {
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
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } else { break 1; }
} while (false);
$t2 = C6310::f6310($l3, $l2);
$l2 = $t2;
break 6;
} while (false);
$t3 = C6311::f6311($l3, $l2);
$l2 = $t3;
break 5;
} while (false);
$t4 = C6312::f6312($l3, $l2);
$l2 = $t4;
break 4;
} while (false);
$t5 = C6314::f6314($l3, $l2);
$l2 = $t5;
break 3;
} while (false);
$t6 = C6315::f6315($l3, $l2);
$l2 = $t6;
break 2;
} while (false);
$t7 = C6333::f6333($l3, $l2);
$l2 = $t7;
} while (false);
$t8 = $l0 + 4; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
