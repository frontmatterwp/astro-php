<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1539 {
public static function f1539($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 > $l3);
if ($t1) { break 1; }
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = ($l1 >= $l3);
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = (((unpack('V', $__astroCompiler_M, $t4)[1]) + $l1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (__s32((__s8_32(ord($__astroCompiler_M[$t5])))) > __s32(4294967231));
if ($t6) { break 1; }
C11753::f11753(1097336, 48, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3389::f3389($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
