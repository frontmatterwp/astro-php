<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7391 {
public static function f7391($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$l3 = $l2 & 15;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = $l2 & 536870896;
$l6 = ($l4 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l5 === 0);
if ($t2) { break 2; }
$l2 = 0;
$l0 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = (($l4 + $l0) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = $l2 | ((int)(((unpack('V', $__astroCompiler_M, $t3)[1]) === $l1)));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t4 = ($l0 !== 64);
if ($t4) { continue 1; }
break;
}
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l4 = ($l4 + 64) & 0xFFFFFFFF;
$l7 = 1;
$t5 = (($l2 & 1) === 0);
if ($t5) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = (int)(($l0 !== 0));
$t6 = ($l0 === 0);
if ($t6) { break 2; }
$l0 = ($l0 + 4294967292) & 0xFFFFFFFF;
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l2 = unpack('V', $__astroCompiler_M, $t7)[1];
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t8 = ($l2 !== $l1);
if ($t8) { continue 1; }
break;
}
} while (false);
return $l7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
