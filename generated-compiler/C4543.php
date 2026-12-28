<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4543 {
public static function f4543($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 308; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroCompiler_M, $t0)[1])) > __s32(4294967295));
if ($t1) { break 1; }
$t2 = C4544::f4544();
$l1 = $t2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
