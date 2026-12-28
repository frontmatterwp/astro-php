<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11150 {
public static function f11150($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ($l4 !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$l3 = 1;
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 2; } else { break 3; }
} while (false);
$l3 = 0;
$t4 = $l0 + 2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 2; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t4])) !== (ord($__astroCompiler_M[$t5])));
if ($t6) { break 2; }
$t7 = $l1 + 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = $l0 + 1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l3 = (int)(((ord($__astroCompiler_M[$t7])) === (ord($__astroCompiler_M[$t8]))));
break 2;
} while (false);
$t9 = $l2 + 8; $t10 = ($l0 + 4) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 12; $t12 = ($l1 + 4) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = C11016::f11016(($l2 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l3 = $t13;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
