<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5653 {
public static function f5653($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = ($l0 + 12) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = C5654::f5654($l0);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 2; }
C5655::f5655(($l2 + 8) & 0xFFFFFFFF, $l3, $l4);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1;
if ($t2) { continue 1; }
break;
}
$l1 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
