<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11105 {
public static function f11105($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === $l3);
if ($t0) { break 2; }
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = ($l4 === 4294967295);
if ($t4) { break 1; }
$t5 = C992::f992($l0, $l1);
$t6 = $t5;
if ($t6) { break 2; }
break 4;
} while (false);
$t7 = (($l4 & $l5) !== 4294967295);
if ($t7) { break 3; }
} while (false);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l0 = ($l0 + 12) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)(($l3 >= $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
