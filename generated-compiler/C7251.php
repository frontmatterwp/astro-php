<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7251 {
public static function f7251($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C7252::f7252(($l2 + 8) & 0xFFFFFFFF, $l1);
$l4 = 0;
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = 0;
$l6 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l3;
if ($t2) { break 1; }
$t3 = $l0 + 24; $t4 = $l7; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l0 + 16; $t6 = $l6; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0 + 8; $t8 = $l5; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l0; $t10 = $l4; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l4 = __add64((unpack('P', $__astroCompiler_M, $t11)[1]), $l4);
$t12 = (($l1 + 24) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l7 = __add64((unpack('P', $__astroCompiler_M, $t12)[1]), $l7);
$t13 = (($l1 + 16) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l6 = __add64((unpack('P', $__astroCompiler_M, $t13)[1]), $l6);
$t14 = (($l1 + 8) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l5 = __add64((unpack('P', $__astroCompiler_M, $t14)[1]), $l5);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
