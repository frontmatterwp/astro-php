<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C680 {
public static function f680($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C8874::f8874($l0, $l2, 1081894, 5);
break 3;
} while (false);
C8874::f8874($l0, $l2, 1081899, 4);
break 2;
} while (false);
$t2 = $l1 + 2; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 12; $t4 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C10288::f10288($l0, ($l3 + 12) & 0xFFFFFFFF, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
