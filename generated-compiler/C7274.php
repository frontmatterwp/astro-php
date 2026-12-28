<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7274 {
public static function f7274($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C7271::f7271(($l4 + 8) & 0xFFFFFFFF, $l0);
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = $l4 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 >= $l5);
if ($t2) { break 1; }
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + $l1) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (__s32((__s8_32(ord($__astroCompiler_M[$t4])))) <= __s32(4294967231));
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = ($l1 === $l5);
if ($t6) { break 2; }
} while (false);
C11753::f11753(1197812, 58, 1197872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7322::f7322($l0, $l1, $l2, $l3);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
