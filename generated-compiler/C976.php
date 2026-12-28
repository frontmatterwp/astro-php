<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C976 {
public static function f976($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l4 = 4;
do {
do {
$t0 = ($l3 >= 4);
if ($t0) { break 1; }
$l5 = 0;
$l4 = 0;
break 2;
} while (false);
$t1 = (($l0 + $l2) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
} while (false);
do {
$t2 = (($l4 | 1) >= $l3);
if ($t2) { break 1; }
$t3 = (((($l0 + $l2) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$l5 = (((ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8))) << (((($l4 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l5;
$l4 = $l4 | 2;
} while (false);
do {
$t4 = ($l4 >= $l3);
if ($t4) { break 1; }
$t5 = (($l0 + (($l4 + $l2) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ((ord($__astroCompiler_M[$t5])) << (((($l4 << (3 & 31)) & 0xFFFFFFFF)) & 63)) | $l5;
} while (false);
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
