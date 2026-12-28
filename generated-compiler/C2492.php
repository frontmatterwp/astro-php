<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2492 {
public static function f2492($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = 0;
$l4 = (0 - $l1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t0 = ((($l4 + $l3) & 0xFFFFFFFF) !== 4294967295);
if ($t0) { break 1; }
do {
$t1 = ($l1 <= $l6);
if ($t1) { break 1; }
$l3 = ($l1 - $l6) & 0xFFFFFFFF;
C2499::f2499($l2, ($l0 + $l6) & 0xFFFFFFFF, $l3);
$l5 = __rotl32((($l3 + $l5) & 0xFFFFFFFF), 30);
} while (false);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l2; $t4 = __mul32((((unpack('V', $__astroCompiler_M, $t2)[1]) + $l5) & 0xFFFFFFFF), 2480367069); if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
$l7 = ($l0 + $l3) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l8;
$t5 = (($l7 + 1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 47);
if ($t6) { continue 1; }
break;
}
do {
$t7 = ($l8 <= $l6);
if ($t7) { break 1; }
C2499::f2499($l2, ($l0 + $l6) & 0xFFFFFFFF, ($l8 - $l6) & 0xFFFFFFFF);
$l5 = __rotl32((((($l5 - $l6) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF), 30);
} while (false);
$l3 = ($l0 + $l8) & 0xFFFFFFFF;
do {
do {
do {
$l7 = ($l4 + $l8) & 0xFFFFFFFF;
$t8 = ($l7 !== 4294967294);
if ($t8) { break 1; }
$l7 = 1;
$t9 = (($l3 + 1) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 46);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = ($l7 === 4294967295);
if ($t11) { break 1; }
$t12 = (($l3 + 1) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 46);
if ($t13) { break 1; }
$l7 = 1;
$t14 = (($l3 + 2) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 47);
if ($t15) { break 2; }
} while (false);
$l7 = 0;
} while (false);
$l3 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ((($l7 + $l8) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
