<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C971 {
public static function f971($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l2 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l2;
$t1 = ($l0 === 0);
if ($t1) { break 2; }
$l2 = ($l0 + 4294967292) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t3 = ($l4 !== $l3);
if ($t3) { continue 1; }
break;
}
} while (false);
return (int)(($l0 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
