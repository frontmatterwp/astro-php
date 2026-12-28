<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2891 {
public static function f2891($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3449::f3449(($l1 + 8) & 0xFFFFFFFF, ($l0 + 340) & 0xFFFFFFFF);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l0 === $l2);
if ($t2) { break 2; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t3 = $l0; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$l3 = (ord($__astroCompiler_M[$t3]) | (ord($__astroCompiler_M[$t3 + 1]) << 8));
$t4 = C2765::f2765($l3);
$l4 = $t4;
do {
$t5 = ($l3 === 144);
if ($t5) { break 1; }
$t6 = ($l4 === 0);
if ($t6) { continue 2; }
} while (false);
break;
}
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l4 ^ 1;
return $s0;
} while (false);
C11753::f11753(1094512, 40, 1099380);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
