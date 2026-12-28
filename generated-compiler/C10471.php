<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10471 {
public static function f10471($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 1;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ((($l2 + $l3) & 0xFFFFFFFF) > 1);
if ($t2) { break 1; }
do {
do {
$t3 = ($l3 !== 1);
if ($t3) { break 1; }
$t4 = C10472::f10472(($l0 + 12) & 0xFFFFFFFF, 0, 1212632);
$l0 = $t4;
break 2;
} while (false);
$l1 = 0;
$t5 = ($l2 !== 1);
if ($t5) { break 2; }
$t6 = C10472::f10472($l0, 0, 1212648);
$l0 = $t6;
} while (false);
$t7 = $l0; if ($t7 < 0 || $t7 + 2 > $__astroCompiler_N) __oob($t7);
$l1 = (int)((((ord($__astroCompiler_M[$t7]) | (ord($__astroCompiler_M[$t7 + 1]) << 8))) !== 286));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
