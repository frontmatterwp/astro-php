<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9529 {
public static function f9529($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = 0;
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l0 = $l3;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
do {
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 === 4294967294);
if ($t4) { break 1; }
C8883::f8883(($l0 + 8) & 0xFFFFFFFF);
$l5 = $l0;
$t5 = ($l4 !== 4294967295);
if ($t5) { break 2; }
break 4;
} while (false);
$l5 = ((($l3 + (__mul32($l2, 20))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
} while (false);
C9366::f9366($l5);
break 2;
} while (false);
return;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
