<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11130 {
public static function f11130($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (((int)(($l5 !== 4294967295))) === ((int)(((unpack('V', $__astroCompiler_M, $t2)[1]) === 4294967295))));
if ($t3) { break 2; }
do {
do {
$t4 = ($l5 === 4294967295);
if ($t4) { break 1; }
$t5 = C11126::f11126($l0, $l1);
$t6 = $t5;
if ($t6) { break 2; }
break 4;
} while (false);
$t7 = $l3 + 8; $t8 = ($l0 + 4) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 12; $t10 = ($l1 + 4) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = C11016::f11016(($l3 + 8) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 3; }
} while (false);
$l1 = ($l1 + 20) & 0xFFFFFFFF;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l4 >= $l2));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
