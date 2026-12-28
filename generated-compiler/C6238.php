<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6238 {
public static function f6238($l0, $l1, $l2) {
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
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = ord($__astroCompiler_M[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = C6316::f6316($l3, $l2);
$l2 = $t2;
break 4;
} while (false);
$t3 = C6606::f6606($l3, $l2);
$l2 = $t3;
break 3;
} while (false);
$t4 = C6607::f6607($l3, $l2);
$l2 = $t4;
break 2;
} while (false);
$t5 = C6608::f6608($l3, $l2);
$l2 = $t5;
} while (false);
$t6 = $l0 + 4; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
