<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4420 {
public static function f4420($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 1;
do {
$t0 = C4421::f4421($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l2 = ord($__astroCompiler_M[$t2]);
$t3 = C4062::f4062($l2);
$t4 = $t3;
if ($t4) { break 1; }
do {
$l3 = $l2 & 255;
$l4 = ($l3 + 4294967189) & 0xFFFFFFFF;
$t5 = ($l4 > 17);
if ($t5) { break 1; }
$t6 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 131137;
if ($t6) { break 2; }
} while (false);
do {
do {
$t7 = ($l3 + 4294967212) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 2; } elseif ($t7 === 4) { break 3; } else { break 1; }
} while (false);
$t8 = ($l3 === 5);
if ($t8) { break 2; }
$t9 = ($l3 === 168);
if ($t9) { break 2; }
} while (false);
$t10 = C4149::f4149($l2);
$t11 = $t10;
if ($t11) { break 1; }
$l1 = 0;
$t12 = $l0 + 553; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l0 = ord($__astroCompiler_M[$t12]);
$t13 = C4138::f4138($l2, ($l0 & 2) >> (1 & 31), ($l0 & 4) >> (2 & 31));
$l0 = $t13;
$t14 = (($l2 & 248) === 80);
if ($t14) { break 1; }
$t15 = ($l0 === 0);
if ($t15) { break 1; }
$l1 = (int)((((($l2 + 4294967216) & 0xFFFFFFFF) & 255) < 215));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
