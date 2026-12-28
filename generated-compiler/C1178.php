<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1178 {
public static function f1178($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = C6915::f6915(($l0 + 16) & 0xFFFFFFFF, $l1);
$t3 = C1179::f1179($l0, $t2, $l1);
return (int)(($t3 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
