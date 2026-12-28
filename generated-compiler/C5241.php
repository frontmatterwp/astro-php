<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5241 {
public static function f5241($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
$l2 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = (($l0 + $l2) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l1 = (((ord($__astroCompiler_M[$t0])) << (($l2 & 15) & 31)) & 0xFFFFFFFF) | $l1;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = ($l2 !== 16);
if ($t1) { continue 1; }
break;
}
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
