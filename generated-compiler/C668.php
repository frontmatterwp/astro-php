<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C668 {
public static function f668($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 28);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) + 4294967268) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l1;
$t2 = ($l0 === 0);
if ($t2) { break 2; }
$l1 = ($l0 + 4294967268) & 0xFFFFFFFF;
$l2 = ($l2 + 28) & 0xFFFFFFFF;
$t3 = C950::f950($l2);
$t4 = ($t3 === 0);
if ($t4) { continue 1; }
break;
}
} while (false);
return (int)(($l0 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
