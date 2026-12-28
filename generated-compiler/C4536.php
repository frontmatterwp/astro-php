<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4536 {
public static function f4536($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l0 + 60; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l3 = $l2;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t2 = ($l1 >= $l3);
if ($t2) { break 1; }
$t3 = $l0 + 52; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$t4 = ($l6 === $l4);
if ($t4) { break 4; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t5 = $l6; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (ord($__astroCompiler_M[$t5])) + 1135040; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 0);
if ($t7) { continue 1; }
break;
}
$l4 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l4 === 32);
if ($t8) { break 4; }
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l6;
$t9 = $l5; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = (ord($__astroCompiler_M[$t9])) + 1135040; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l4 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 56; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$s0 = (($l4 > $l2)) ? 4294967207 : 0;
return $s0;
} while (false);
$l3 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
