<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7319 {
public static function f7319($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7271::f7271(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l1 >= $l3);
if ($t2) { break 1; }
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (((unpack('V', $__astroCompiler_M, $t3)[1]) + $l1) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (__s32((__s8_32(ord($__astroCompiler_M[$t4])))) > __s32(4294967231));
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = ($l1 !== $l3);
if ($t6) { break 2; }
} while (false);
C7323::f7323($l0, $l1);
do {
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) < 1005);
if ($t8) { break 1; }
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) > 1004);
if ($t10) { break 1; }
C7324::f7324($l0);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1197812, 58, 1197888);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
