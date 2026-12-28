<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2756 {
public static function f2756($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l2 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = $l1;
if ($t0) { break 1; }
$l2 = 0;
break 3;
} while (false);
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 6);
if ($t2) { break 1; }
$t3 = (($l0 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = C6185::f6185(((unpack('V', $__astroCompiler_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$t5 = $t4;
if ($t5) { break 3; }
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
