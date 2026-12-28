<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C761 {
public static function f761($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ((int)(($l1 === 0))) | ((int)(($l3 === 0)));
$t0 = $l4;
if ($t0) { break 2; }
$t1 = $l2; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = $l0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l6 = ord($__astroCompiler_M[$t2]);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t3 = ((($l6 | (((((($l6 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0)) & 255) === (($l5 | (((((($l5 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0)) & 255));
if ($t3) { continue 1; }
break;
}
} while (false);
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
