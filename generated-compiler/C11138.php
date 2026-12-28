<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11138 {
public static function f11138($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = 0;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
$l5 = ($l0 + $l3) & 0xFFFFFFFF;
$l6 = ($l1 + $l3) & 0xFFFFFFFF;
$t1 = C11126::f11126(($l5 + 8) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$t2 = ($t1 === 0);
if ($t2) { break 2; }
$t3 = C11135::f11135($l5, $l6);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
$l7 = ($l6 + 28) & 0xFFFFFFFF;
$t5 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
$l5 = ($l5 + 28) & 0xFFFFFFFF;
$t6 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l8 === 0);
if ($t7) { break 1; }
$t8 = ($l6 === 0);
if ($t8) { break 1; }
$t9 = C7497::f7497($l5, $l7);
$t10 = $t9;
if ($t10) { break 2; }
break 4;
} while (false);
$t11 = $l8 | $l6;
if ($t11) { break 3; }
} while (false);
$l3 = ($l3 + 36) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)(($l4 >= $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
