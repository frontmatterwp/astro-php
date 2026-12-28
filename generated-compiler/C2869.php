<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2869 {
public static function f2869($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
$l0 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l2 = ($l3 + 224) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l0 === 0);
if ($t2) { break 2; }
do {
$l3 = ($l1 + $l0) & 0xFFFFFFFF;
$t3 = (($l3 + 4294967288) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 40);
if ($t4) { break 1; }
$t5 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = C2561::f2561(($l3 + 8) & 0xFFFFFFFF);
C5705::f5705(($l4 + 4) & 0xFFFFFFFF, $l2, $t6);
$t7 = C2612::f2612(($l4 + 4) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
do {
do {
do {
$t9 = $l3 + 36; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 4; }
} while (false);
$t11 = $l3 + 40; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
break 2;
} while (false);
$t12 = $l3 + 40; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = C6138::f6138(((unpack('V', $__astroCompiler_M, $t12)[1]) + 8) & 0xFFFFFFFF);
$l3 = $t13;
$t14 = ($l3 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = C1091::f1091($l3);
$t16 = C2845::f2845($l2, $t15);
$t17 = $t16 + 12; $t18 = 4; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
} while (false);
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
