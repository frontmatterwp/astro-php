<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3827 {
public static function f3827($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = (($l0 + 73) & 0xFFFFFFFF); $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
C4476::f4476(($l0 + 176) & 0xFFFFFFFF);
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t4 = ($l1 >= $l2);
if ($t4) { break 1; }
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$l4 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$t6 = ($l5 === $l3);
if ($t6) { break 4; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t7 = $l5; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (ord($__astroCompiler_M[$t7])) + 1130496; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l2 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t10 = ($l3 === 32);
if ($t10) { break 4; }
$l4 = ($l2 + $l3) & 0xFFFFFFFF;
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = (ord($__astroCompiler_M[$t11])) + 1130496; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l3 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l3 = ($l2 + $l3) & 0xFFFFFFFF;
} while (false);
$t14 = $l0 + 56; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$s0 = 2;
return $s0;
} while (false);
$l2 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
