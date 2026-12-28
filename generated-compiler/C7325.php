<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7325 {
public static function f7325($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l3 = 1;
do {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$t1 = ($l0 === $l2);
if ($t1) { break 1; }
$t2 = ($l0 >= $l2);
if ($t2) { break 2; }
$l3 = 0;
$l0 = ($l1 + $l0) & 0xFFFFFFFF;
$t3 = $l0; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l2 = __s8_32(ord($__astroCompiler_M[$t3]));
$t4 = (__s32($l2) < __s32(4294967232));
if ($t4) { break 1; }
$t5 = (($l0 + 4294967295) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l3 = ((int)(($l2 !== 10))) | ((int)(((ord($__astroCompiler_M[$t5])) !== 13)));
} while (false);
$s0 = $l3;
return $s0;
} while (false);
C11779::f11779($l0, $l2, 1198004);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
