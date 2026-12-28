<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C114 {
public static function f114($l0, $l1, $l2) {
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
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = unpack('V', $__astroCompiler_M, $t0)[1];
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t2 = C6871::f6871(($l0 + 16) & 0xFFFFFFFF, $l1, $l2);
$l7 = $t2;
$t3 = $l3 + 4; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 12; $t8 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l8 = __mul64(((__shru64($l7, 25)) & 127), 72340172838076673);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$l1 = $l4 & (($l7 & 0xFFFFFFFF));
$t10 = $l3 + 8; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = (($l2 + $l1) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$l9 = unpack('P', $__astroCompiler_M, $t13)[1];
$l7 = $l9 ^ $l8;
$l7 = (($l7 ^ -1) & (__add64($l7, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = (int)(($l7 === 0));
$t14 = $l0;
if ($t14) { break 2; }
$l6 = ((((((__ctz64($l7)) & 0xFFFFFFFF)) >> (3 & 31)) + $l1) & 0xFFFFFFFF) & $l4;
$t15 = C115::f115(($l3 + 8) & 0xFFFFFFFF, $l6);
$t16 = $t15;
if ($t16) { break 3; }
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = ((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0);
if ($t17) { break 2; }
} while (false);
$l0 = ($l0) ? 0 : (((($l0) ? 0 : (($l2 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 40))) & 0xFFFFFFFF)) + 4294967268) & 0xFFFFFFFF);
break 3;
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l1 = (($l1 + $l5) & 0xFFFFFFFF) & $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
