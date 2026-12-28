<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11139 {
public static function f11139($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l3;
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
$t1 = C9829::f9829($l0, $l1);
$t2 = ($t1 === 0);
if ($t2) { break 2; }
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l1 + 12) & 0xFFFFFFFF;
$l6 = ($l0 + 12) & 0xFFFFFFFF;
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$t3 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('g', $__astroCompiler_M, $t3)[1]) == (unpack('g', $__astroCompiler_M, $t4)[1]));
if ($t5) { continue 1; }
break;
}
} while (false);
return (int)(($l4 >= $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
