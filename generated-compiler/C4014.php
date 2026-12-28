<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4014 {
public static function f4014($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l1 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = C736::f736(($l1 + 32) & 0xFFFFFFFF, $l3);
$l7 = $t4;
$t5 = $l3 + 4; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 12; $t8 = ($l1 + 16) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l8 = __mul64(((__shru64($l7, 25)) & 127), 72340172838076673);
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$l2 = $l4 & (($l7 & 0xFFFFFFFF));
$t10 = $l3 + 8; $t11 = ($l3 + 4) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l1 = unpack('V', $__astroCompiler_M, $t12)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (($l1 + $l2) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('P', $__astroCompiler_M, $t13)[1];
$l7 = $l9 ^ $l8;
$l7 = (($l7 ^ -1) & (__add64($l7, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t14 = ($l7 === 0);
if ($t14) { break 2; }
$l6 = ((((((__ctz64($l7)) & 0xFFFFFFFF)) >> (3 & 31)) + $l2) & 0xFFFFFFFF) & $l4;
$t15 = C3688::f3688(($l3 + 8) & 0xFFFFFFFF, $l6);
$t16 = $t15;
if ($t16) { break 5; }
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = (((int)(((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t17) { break 2; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = (($l2 + $l5) & 0xFFFFFFFF) & $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11812::f11812(1136759, 22, 1116980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = (((($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
