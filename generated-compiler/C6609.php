<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6609 {
public static function f6609($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + 4294967264) & 0xFFFFFFFF;
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t5 = ($l4 === 0);
if ($t5) { break 2; }
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$t6 = C6615::f6615($l5, $l3);
$l6 = $t6;
$l3 = ($l3 + 32) & 0xFFFFFFFF;
$t7 = $l6;
if ($t7) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = C6275::f6275(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l2 = $t8;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
