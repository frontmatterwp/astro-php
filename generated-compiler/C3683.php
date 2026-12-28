<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3683 {
public static function f3683($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4 + 52; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 60; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l9 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$l3 = $l5 & (($l2 & 0xFFFFFFFF));
$t5 = $l4 + 56; $t6 = ($l4 + 52) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = (($l6 + $l3) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l10 = unpack('P', $__astroCompiler_M, $t8)[1];
$l2 = $l10 ^ $l9;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t9 = ($l2 === 0);
if ($t9) { break 2; }
do {
$l8 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l3) & 0xFFFFFFFF) & $l5;
$t10 = C3728::f3728(($l4 + 56) & 0xFFFFFFFF, $l8);
$t11 = $t10;
if ($t11) { break 1; }
$l2 = (__add64($l2, -1)) & $l2;
continue 2;
} while (false);
break;
}
C3729::f3729(($l4 + 12) & 0xFFFFFFFF, $l1, ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF);
__copy($__astroCompiler_M, $l0, ($l4 + 12) & 0xFFFFFFFF, 36);
break 2;
} while (false);
$t12 = ((($l10 & ($l10 << (1 & 63))) & -9187201950435737472) === 0);
if ($t12) { break 2; }
$t13 = $l0 + 32; $t14 = 255; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = (($l3 + $l7) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
