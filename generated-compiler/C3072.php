<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3072 {
public static function f3072($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = C1091::f1091($l1);
$t2 = C1092::f1092(($l2 + 224) & 0xFFFFFFFF, $t1);
$t3 = $t2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
return (int)(((unpack('V', $__astroCompiler_M, $t3)[1]) === $l0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
