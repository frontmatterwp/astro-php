<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6018 {
public static function f6018($l0, $l1) {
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
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = $l1 >> (1 & 31);
C6017::f6017($l2, $l0, $l3, $l3, 1154672);
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
C6017::f6017($l2, ((($l0 + $l1) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF, $l3, $l3, 1154688);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$l1 = 0;
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l8;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l3 === 4294967295);
if ($t4) { break 2; }
$t5 = ($l4 === $l1);
if ($t5) { break 3; }
do {
$t6 = ($l8 >= $l6);
if ($t6) { break 1; }
$l0 = ($l5 + $l1) & 0xFFFFFFFF;
$t7 = $l0; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l9 = ord($__astroCompiler_M[$t7]);
$l10 = ($l7 + $l3) & 0xFFFFFFFF;
$t8 = $l10; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l0; $t10 = ord($__astroCompiler_M[$t8]); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l10; $t12 = $l9; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779($l3, $l6, 1154720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11779::f11779($l4, $l4, 1154704);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
