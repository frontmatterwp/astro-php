<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3071 {
public static function f3071($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = (($l0 + ((($l2 & 255) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C1091::f1091($l1);
$t3 = C1092::f1092(($l3 + 224) & 0xFFFFFFFF, $t2);
$t4 = $t3 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
return (int)(((unpack('V', $__astroCompiler_M, $t4)[1]) === $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
