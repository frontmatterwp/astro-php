<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4780 {
public static function f4780($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
C4763::f4763($l0, $l1, 1, 0);
return;
} while (false);
do {
$t2 = (($l3 & 62) !== 8);
if ($t2) { break 1; }
C4989::f4989($l0, $l1, $l2);
return;
} while (false);
C11809::f11809(1140540);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
